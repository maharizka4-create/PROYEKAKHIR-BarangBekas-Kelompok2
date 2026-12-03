
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();

            // Barang yang sedang dibicarakan
            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            // Akun pembeli
            $table->foreignId('buyer_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Akun penjual
            $table->foreignId('seller_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamps();

            // Satu pembeli dan penjual hanya punya
            // satu percakapan untuk barang yang sama
            $table->unique(
                ['product_id', 'buyer_id', 'seller_id'],
                'conversation_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
