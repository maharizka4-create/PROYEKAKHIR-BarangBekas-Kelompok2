<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AdQueueService
{
    public function sync(): void
    {
        // Cegah dua proses mengisi slot bersamaan.
        Cache::lock('sekenova-ad-slots', 30)->block(10, function () {
            DB::transaction(function () {
                $now = now();

                // Akhiri iklan yang sudah melewati durasi.
                DB::table('ads')
                    ->where('status', 'aktif')
                    ->whereNotNull('ends_at')
                    ->where('ends_at', '<=', $now)
                    ->update([
                        'status' => 'selesai',
                        'updated_at' => $now,
                    ]);

                // Jangan tampilkan produk yang sudah tidak layak.
                DB::table('ads')
                    ->where('status', 'aktif')
                    ->whereNotIn('product_id', function ($query) {
                        $query->select('id')
                            ->from('products')
                            ->where('status', Product::DISETUJUI)
                            ->where('stock', '>', 0);
                    })
                    ->update([
                        'status' => 'selesai',
                        'updated_at' => $now,
                    ]);

                $activeCount = DB::table('ads')
                    ->where('status', 'aktif')
                    ->count();

                $availableSlots = max(0, 3 - $activeCount);

                if ($availableSlots === 0) {
                    return;
                }

                // FIFO: pembayaran paling awal dilayani dahulu.
                $waitingAds = DB::table('ads')
                    ->join('products', 'ads.product_id', '=', 'products.id')
                    ->where('ads.status', 'menunggu_verifikasi')
                    ->whereNotNull('ads.paid_at')
                    ->where('products.status', Product::DISETUJUI)
                    ->where('products.stock', '>', 0)
                    ->orderBy('ads.paid_at')
                    ->orderBy('ads.id')
                    ->limit($availableSlots)
                    ->select('ads.id', 'ads.duration_days')
                    ->get();

                foreach ($waitingAds as $ad) {
                    $startsAt = now();
                    $endsAt = $startsAt->copy()
                        ->addDays($ad->duration_days);

                    DB::table('ads')
                        ->where('id', $ad->id)
                        ->where('status', 'menunggu_verifikasi')
                        ->update([
                            'status' => 'aktif',
                            'starts_at' => $startsAt,
                            'ends_at' => $endsAt,
                            'updated_at' => $startsAt,
                        ]);
                }
            });
        });
    }
}