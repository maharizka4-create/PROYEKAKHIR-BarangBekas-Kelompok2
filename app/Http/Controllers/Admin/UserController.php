<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Email akun utama yang dilindungi.
    private const AKUN_UTAMA = [
        'admin@example.com',
        'keuangan@example.com',
    ];

    private function akunUtama(User $user): bool
    {
        return in_array(
            strtolower($user->email),
            self::AKUN_UTAMA,
            true
        );
    }

    public function index(Request $request)
    {
        $users = User::with('roles')
            ->when($request->q, function ($query, $kata) {
                $query->where(function ($w) use ($kata) {
                    $w->where('name', 'like', "%{$kata}%")
                        ->orWhere('email', 'like', "%{$kata}%");
                });
            })
            ->when($request->role, fn ($query, $role) => $query->role($role))
            ->orderByRaw("
                CASE
                    WHEN LOWER(email) = 'admin@example.com' THEN 1
                    WHEN LOWER(email) = 'keuangan@example.com' THEN 2
                    ELSE 3
                END
            ")
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function toggle(User $user)
    {
        if ($this->akunUtama($user)) {
            return back()->with('error', 'Akun utama tidak boleh dinonaktifkan.');
        }

        if ($user->hasRole('admin')) {
            return back()->with('error', 'Akun dengan role Admin tidak boleh dinonaktifkan.');
        }

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menonaktifkan akun sendiri.');
        }

        $user->update([
            'is_active' => ! $user->is_active
        ]);

        return back()->with('status', 'Status akun berhasil diperbarui.');
    }

    public function updateRole(Request $request, User $user)
    {
        if ($this->akunUtama($user)) {
            return back()->with('error', 'Role akun utama tidak boleh diubah.');
        }

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa mengubah role akun sendiri.');
        }

        $data = $request->validate([
            'role' => ['required', Rule::in(User::ROLES)],
        ]);

        $user->syncRoles($data['role']);

        return back()->with('status', 'Role pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($this->akunUtama($user)) {
            return back()->with('error', 'Akun utama tidak boleh dihapus.');
        }

        if ($user->hasRole('admin')) {
            return back()->with('error', 'Akun dengan role Admin tidak boleh dihapus.');
        }

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }

        $punyaTransaksi = Order::where('user_id', $user->id)->exists()
            || OrderItem::where('penjual_id', $user->id)->exists();

        if ($punyaTransaksi) {
            return back()->with(
                'error',
                "Akun {$user->name} punya riwayat transaksi, jadi tidak bisa dihapus. Nonaktifkan saja."
            );
        }

        $nama = $user->name;
        $user->delete();

        return back()->with('status', "Akun {$nama} berhasil dihapus.");
    }
}