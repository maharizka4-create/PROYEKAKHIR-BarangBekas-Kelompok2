<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdPackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Promosi 3 Hari',
                'duration_days' => 3,
                'price' => 10000,
                'description' => 'Promosikan produk selama 3 hari.',
            ],
            [
                'name' => 'Promosi 5 Hari',
                'duration_days' => 5,
                'price' => 15000,
                'description' => 'Promosikan produk selama 5 hari.',
            ],
            [
                'name' => 'Promosi 7 Hari',
                'duration_days' => 7,
                'price' => 20000,
                'description' => 'Promosikan produk selama 7 hari.',
            ],
        ];

        foreach ($packages as $package) {
            $existing = DB::table('ad_packages')
                ->where('duration_days', $package['duration_days'])
                ->first();

            if ($existing) {
                // Perbarui paket dengan durasi yang sama.
                // Jangan hapus record agar relasi iklan tetap aman.
                DB::table('ad_packages')
                    ->where('id', $existing->id)
                    ->update([
                        'name' => $package['name'],
                        'price' => $package['price'],
                        'description' => $package['description'],
                        'is_active' => true,
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table('ad_packages')->insert([
                    ...$package,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}