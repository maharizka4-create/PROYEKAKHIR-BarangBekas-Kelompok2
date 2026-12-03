<?php

namespace App\Http\Controllers;

use App\Models\AdPackage;

class PromosiController extends Controller
{
    public function index()
    {
        $packages = AdPackage::where('is_active', true)
            ->orderBy('price')
            ->get();

        return view('promosi.index', compact('packages'));
    }
}