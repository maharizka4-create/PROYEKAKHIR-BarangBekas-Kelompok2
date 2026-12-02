s<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ads', function (Blueprint $table) {
            $table->timestamp('transfer_reported_at')->nullable();
            $table->string('transfer_sender_name', 150)->nullable();
            $table->string('transfer_method', 30)->nullable();
            $table->string('transfer_reference', 150)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('ads', function (Blueprint $table) {
            $table->dropColumn([
                'transfer_reported_at',
                'transfer_sender_name',
                'transfer_method',
                'transfer_reference',
            ]);
        });
    }
};