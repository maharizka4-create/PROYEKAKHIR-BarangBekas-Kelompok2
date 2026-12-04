<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],

            // Harus diawali 08, total 12-13 digit
            'phone' => ['required', 'regex:/^08[0-9]{10,11}$/', 'unique:users,phone'],

            // Harus @gmail.com
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'regex:/^[a-z0-9._%+\-]+@gmail\.com$/',
                'unique:' . User::class,
            ],

            // Minimal 6 karakter
            'password' => ['required', 'string', 'min:6'],
        ], [
            'name.required'     => 'Nama wajib diisi.',
            'name.max'          => 'Nama maksimal 255 karakter.',

            'phone.required'    => 'Nomor HP wajib diisi.',
            'phone.regex'       => 'Nomor HP harus diawali 08 dan terdiri dari 12-13 digit angka.',
            'phone.unique'      => 'Nomor HP sudah terdaftar.',

            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'email.regex'       => 'Email harus menggunakan @gmail.com.',
            'email.unique'      => 'Email sudah terdaftar.',

            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
        ]);

        $user = DB::transaction(function () use ($request) {
            // Semua pendaftar publik otomatis jadi pembeli
            Role::firstOrCreate([
                'name' => User::ROLE_USER,
                'guard_name' => 'web',
            ]);

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'is_active' => true,
            ]);

            $user->assignRole(User::ROLE_USER);

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route($user->dashboardRoute());
    }
}