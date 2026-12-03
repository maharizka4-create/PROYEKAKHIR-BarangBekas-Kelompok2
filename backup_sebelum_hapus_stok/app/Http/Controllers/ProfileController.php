<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')
            ->with('status', 'profile-updated');
    }

    // UPLOAD FOTO PROFIL
    public function updatePhoto(Request $request): RedirectResponse
    {
        $request->validate([
            'photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'photo.required' => 'Silakan pilih foto profil terlebih dahulu.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $user = $request->user();
        $fotoLama = $user->profile_photo;

        // Simpan foto baru ke Supabase Storage.
        $pathFotoBaru = Storage::disk('supabase')->putFile(
            'profile-photos/' . $user->id,
            $request->file('photo')
        );

        if (!$pathFotoBaru) {
            return back()->withErrors([
                'photo' => 'Foto profil gagal diunggah. Silakan coba kembali.',
            ]);
        }

        // Simpan lokasi foto ke kolom profile_photo.
        $user->profile_photo = $pathFotoBaru;
        $user->save();

        // Hapus foto lama hanya jika berasal dari folder foto profil
        // milik pengguna yang sedang login.
        if (
            $fotoLama &&
            !filter_var($fotoLama, FILTER_VALIDATE_URL) &&
            str_starts_with(
                $fotoLama,
                'profile-photos/' . $user->id . '/'
            )
        ) {
            Storage::disk('supabase')->delete($fotoLama);
        }

        return redirect()
            ->route('profile.edit')
            ->with('status', 'profile-photo-updated');
    }

    public function destroy(Request $request): RedirectResponse
    {
        if ($request->user()->hasRole('admin')) {
            abort(403, 'Akun admin tidak boleh dihapus.');
        }

        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
