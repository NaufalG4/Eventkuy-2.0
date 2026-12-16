<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'payment_note')) {
                $table->string('payment_note')->nullable()->after('metode_pembayaran');
            }
            if (! Schema::hasColumn('orders', 'payment_submitted_at')) {
                $table->timestamp('payment_submitted_at')->nullable()->after('payment_note');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $cols = array_filter(['payment_note', 'payment_submitted_at'], fn ($c) => Schema::hasColumn('orders', $c));
            if (! empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
