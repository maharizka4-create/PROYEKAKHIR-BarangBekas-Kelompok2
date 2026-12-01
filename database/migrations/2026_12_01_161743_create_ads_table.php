<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ads', function (Blueprint $table) {
            $table->id();

            // PEMILIK IKLAN
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // PRODUK YANG DIPROMOSIKAN
            $table->foreignId('product_id')
                ->nullable()
                ->constrained('products')
                ->nullOnDelete();

            // PAKET IKLAN
            $table->foreignId('ad_package_id')
                ->nullable()
                ->constrained('ad_packages')
                ->nullOnDelete();

            // SALINAN DATA SAAT PEMBELIAN
            $table->string('product_name');
            $table->string('package_name');
            $table->unsignedBigInteger('price');
            $table->unsignedInteger('duration_days');

            // PERIODE IKLAN
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();

            // STATUS IKLAN
            $table->string('status')
                ->default('menunggu_pembayaran');

            // STATUS PEMBAYARAN IKLAN
            $table->string('payment_status')
                ->default('menunggu_pembayaran');

            $table->timestamp('paid_at')->nullable();

            $table->timestamps();

            // INDEX
            $table->index('status');
            $table->index('payment_status');
            $table->index('starts_at');
            $table->index('ends_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ads');
    }
};