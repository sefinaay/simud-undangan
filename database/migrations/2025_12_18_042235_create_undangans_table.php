<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('undangans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('template_id')->constrained()->onDelete('cascade');
            $table->string('judul_acara');
            $table->text('deskripsi_acara')->nullable();
            $table->date('tanggal_acara');
            $table->time('waktu_mulai');
            $table->time('waktu_selesai')->nullable();
            $table->string('tempat');
            $table->text('agenda')->nullable();
            $table->text('konten_undangan'); // Final HTML yang dikirim
            $table->enum('status', ['draft', 'terkirim', 'gagal'])->default('draft');
            $table->timestamp('tanggal_kirim')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('undangans');
    }
};