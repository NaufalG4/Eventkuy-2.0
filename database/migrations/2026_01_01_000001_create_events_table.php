<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizer_id')->constrained('users')->cascadeOnDelete();
            $table->string('judul');
            $table->string('kategori_event')->default('Konser Musik');
            $table->text('deskripsi');
            $table->string('venue');
            $table->date('tanggal_event');
            $table->string('waktu_mulai')->nullable();
            $table->string('banner')->nullable();
            $table->enum('status_event', ['Draft', 'Menunggu Moderasi', 'Disetujui', 'Ditolak'])->default('Menunggu Moderasi');
            $table->text('catatan_moderasi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
