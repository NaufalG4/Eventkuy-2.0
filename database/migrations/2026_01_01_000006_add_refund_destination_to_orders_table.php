<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'refund_method')) {
                $table->string('refund_method')->nullable()->after('status_pembayaran');
            }
            if (! Schema::hasColumn('orders', 'refund_account')) {
                $table->string('refund_account')->nullable()->after('refund_method');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $cols = array_filter(['refund_method', 'refund_account'], fn ($c) => Schema::hasColumn('orders', $c));
            if (! empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
