
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('kurir')->nullable();
            $table->string('nomor_resi')->nullable();
            $table->timestamp('dikirim_pada')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'kurir',
                'nomor_resi',
                'dikirim_pada',
            ]);
        });
    }
};
