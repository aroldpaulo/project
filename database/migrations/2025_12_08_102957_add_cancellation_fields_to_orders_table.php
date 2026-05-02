<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('cancellation_reason')->nullable()->after('status');
            $table->decimal('refund_amount', 10, 2)->default(0)->after('change_due');
            $table->timestamp('cancelled_at')->nullable()->after('updated_at');
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['cancellation_reason', 'refund_amount', 'cancelled_at']);
        });
    }
};