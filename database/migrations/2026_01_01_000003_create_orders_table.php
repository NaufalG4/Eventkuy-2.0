<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('ticket_category_id')->constrained('ticket_categories')->cascadeOnDelete();
            $table->string('nama_pemesan');
            $table->string('email_pemesan');
            $table->string('no_hp_pemesan');
            $table->string('nomor_identitas');
            $table->date('tanggal_lahir')->nullable();
            $table->string('jenis_kelamin')->nullable();
            $table->unsignedInteger('quantity');
            $table->string('kode_promo')->nullable();
            $table->unsignedBigInteger('diskon')->default(0);
            $table->unsignedBigInteger('total_harga');
            $table->string('metode_pembayaran')->default('Transfer Bank');
            $table->enum('status_pembayaran', ['Belum Bayar', 'Sudah Bayar', 'Menunggu Refund', 'Direfund', 'Dibatalkan'])->default('Belum Bayar');
            $table->string('refund_method')->nullable();
            $table->string('refund_account')->nullable();
            $table->text('refund_reason')->nullable();
            $table->timestamp('refund_requested_at')->nullable();
            $table->timestamp('refund_processed_at')->nullable();
            $table->string('payment_note')->nullable();
            $table->timestamp('payment_submitted_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
