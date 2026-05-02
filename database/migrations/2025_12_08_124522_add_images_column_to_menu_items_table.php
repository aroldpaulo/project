<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add images column if it doesn't exist
        if (!Schema::hasColumn('menu_items', 'images')) {
            Schema::table('menu_items', function (Blueprint $table) {
                $table->json('images')->nullable()->after('description');
            });
        }
    }

    public function down(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            if (Schema::hasColumn('menu_items', 'images')) {
                $table->dropColumn('images');
            }
        });
    }
};