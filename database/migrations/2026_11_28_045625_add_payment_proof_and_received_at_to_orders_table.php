<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('orders')) {
            return;
        }

        $addBukti = !Schema::hasColumn(
            'orders',
            'bukti_pembayaran'
        );

        $addDiterima = !Schema::hasColumn(
            'orders',
            'diterima_pada'
        );

        if ($addBukti || $addDiterima) {
            Schema::table('orders', function (Blueprint $table) use (
                $addBukti,
                $addDiterima
            ) {
                if ($addBukti) {
                    $table->string('bukti_pembayaran')->nullable();
                }

                if ($addDiterima) {
                    $table->timestamp('diterima_pada')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        // Tidak menghapus data transaksi.
    }
};