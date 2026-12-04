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

        if (Storage::disk('public')->exists('pengaturan/qris.png')) {
            $qris = asset('storage/pengaturan/qris.png'). '?v=' . Storage::disk('public')->lastModified('pengaturan/qris.png');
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

        Storage::disk('public')->put(
            'pengaturan/qris.png',
            file_get_contents($request->file('gambar_qris')->getRealPath())
        );

        return redirect()
            ->route('admin-keuangan.qris.index')
            ->with('success', 'Gambar QRIS berhasil diperbarui.');
    }
}
