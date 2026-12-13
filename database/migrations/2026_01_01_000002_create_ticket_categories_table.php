<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->string('nama_kategori');
            $table->unsignedBigInteger('harga');
            $table->text('deskripsi_benefit')->nullable();
            $table->unsignedInteger('kuota');
            $table->unsignedInteger('terjual')->default(0);
            $table->enum('status_kategori', ['Tersedia', 'Habis', 'Ditutup'])->default('Tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_categories');
    }
};
