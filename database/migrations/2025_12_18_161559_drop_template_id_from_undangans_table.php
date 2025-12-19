<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('undangans', function (Blueprint $table) {
            // Drop foreign key constraint jika ada
            // Uncomment jika ada foreign key ke tabel templates
            // $table->dropForeign(['template_id']);
            
            // Drop kolom template_id
            $table->dropColumn('template_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('undangans', function (Blueprint $table) {
            // Restore kolom jika di-rollback
            $table->unsignedBigInteger('template_id')->nullable()->after('konten_undangan');
            
            // Restore foreign key jika ada
            // $table->foreign('template_id')->references('id')->on('templates')->onDelete('cascade');
        });
    }
};