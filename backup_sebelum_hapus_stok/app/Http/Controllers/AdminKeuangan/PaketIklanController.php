<?php

namespace App\Http\Controllers\AdminKeuangan;

use App\Http\Controllers\Controller;
use App\Models\AdPackage;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaketIklanController extends Controller
{
    /**
     * Daftar semua paket iklan.
     */
    public function index(): View
    {
        $packages = AdPackage::latest()
            ->paginate(10);

        return view('admin-keuangan.paket-iklan.index', compact('packages'));
    }

    /**
     * Form tambah paket.
     */
    public function create(): View
    {
        $package = new AdPackage();

        return view('admin-keuangan.paket-iklan.create', compact('package'));
    }

    /**
     * Simpan paket baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'duration_days' => 'required|integer|min:1|max:365',
            'price' => 'required|integer|min:0',
            'description' => 'nullable|string|max:1000',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        AdPackage::create($validated);

        return redirect()
            ->route('admin-keuangan.paket-iklan.index')
            ->with('success', 'Paket iklan berhasil ditambahkan.');
    }

    /**
     * Form edit paket.
     */
    public function edit(AdPackage $paket_iklan): View
    {
        return view('admin-keuangan.paket-iklan.edit', [
            'package' => $paket_iklan,
        ]);
    }

    /**
     * Perbarui paket.
     */
    public function update(
        Request $request,
        AdPackage $paket_iklan
    ): RedirectResponse {

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'duration_days' => 'required|integer|min:1|max:365',
            'price' => 'required|integer|min:0',
            'description' => 'nullable|string|max:1000',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $paket_iklan->update($validated);

        return redirect()
            ->route('admin-keuangan.paket-iklan.index')
            ->with('success', 'Paket iklan berhasil diperbarui.');
    }

    /**
     * Hapus paket.
     */
    public function destroy(AdPackage $paket_iklan): RedirectResponse
    {
        $paket_iklan->delete();

        return redirect()
            ->route('admin-keuangan.paket-iklan.index')
            ->with('success', 'Paket iklan berhasil dihapus.');
    }
}