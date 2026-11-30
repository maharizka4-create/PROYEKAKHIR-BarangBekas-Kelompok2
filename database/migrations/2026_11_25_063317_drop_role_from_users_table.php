<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom role tetap dipertahankan.
        // SEKENOVA masih menggunakan role untuk
        // membedakan admin, penjual, dan user.
    }

    public function down(): void
    {
        // Tidak ada perubahan yang perlu dibatalkan.
    }
};