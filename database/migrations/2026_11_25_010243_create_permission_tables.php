<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Semua tabel permission sudah tersedia
        // di database Supabase.
        // Tidak perlu membuat ulang tabel.
    }

    public function down(): void
    {
        // Mempertahankan seluruh tabel permission.
    }
};