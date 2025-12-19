<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('undangans', function (Blueprint $table) {
            $table->string('nama_penanggungjawab')->nullable()->after('agenda');
            $table->string('nim_penanggungjawab')->nullable()->after('nama_penanggungjawab');
            $table->string('jenis_kegiatan')->nullable()->after('nim_penanggungjawab');
        });
    }

    public function down(): void
    {
        Schema::table('undangans', function (Blueprint $table) {
            $table->dropColumn(['nama_penanggungjawab', 'nim_penanggungjawab', 'jenis_kegiatan']);
        });
    }
};