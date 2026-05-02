<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('menu_items', function (Blueprint $table) {
            // Remove low_stock_threshold column
            $table->dropColumn('low_stock_threshold'); 
        });
    }

    public function down()
    {
        Schema::table('menu_items', function (Blueprint $table) {
            // If you need to rollback, add it back
            $table->integer('low_stock_threshold')->nullable()->after('quantity');
        });
    }
};