<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('products')) {
            return;
        }

        if (! Schema::hasColumn('products', 'category')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('category')->nullable();
            });
        }

        if (Schema::hasColumn('products', 'category_id') && Schema::hasTable('categories')) {
            $categories = DB::table('categories')->pluck('name', 'id');

            foreach ($categories as $id => $name) {
                DB::table('products')
                    ->where('category_id', $id)
                    ->whereNull('category')
                    ->update(['category' => $name]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('products') && Schema::hasColumn('products', 'category')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('category');
            });
        }
    }
};
