<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class QrisController extends Controller
{
    public function index()
    {
        $qris = null;

        if (Storage::disk('supabase')->exists('pengaturan/qris.png')) {
            $qris = Storage::disk('supabase')
                ->url('pengaturan/qris.png');
        }

        return view('admin-keuangan.qris.index', compact('qris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'gambar_qris' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $disk = Storage::disk('supabase');
        $path = 'pengaturan/qris.png';

        $berhasil = $disk->put(
            $path,
            file_get_contents(
                $request->file('gambar_qris')->getRealPath()
            ),
            'public'
        );

        if (!$berhasil) {
            return back()->withErrors([
                'gambar_qris' => 'Gambar QRIS gagal disimpan. Silakan coba kembali.',
            ]);
        }

        return redirect()
            ->route('admin-keuangan.qris.index')
            ->with('success', 'Gambar QRIS berhasil diperbarui.');
    }
}