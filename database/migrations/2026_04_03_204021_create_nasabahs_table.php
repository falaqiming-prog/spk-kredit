<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('nasabahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('nama');
            $table->string('phone')->nullable();
            $table->integer('penghasilan');
            $table->integer('umur');
            $table->integer('pekerjaan'); // 1 to 5 (Skor)
            $table->integer('riwayat_kredit'); // 0 to 100 (Skor BI Checking)
            $table->float('skor')->nullable(); // Total SAW Score
            $table->string('status')->default('Review'); // Review, Disetujui, Ditolak
            $table->string('risiko')->nullable(); // Rendah, Sedang, Tinggi
            $table->string('ktp_path')->nullable();
            $table->string('slip_gaji_path')->nullable();
            $table->string('selfie_path')->nullable();
            $table->json('kriteria_detail')->nullable(); // Stores detailed normalization and bobot calculation matrices
            $table->bigInteger('plafon_rekomendasi')->nullable(); // Credit limit recommendation
            $table->text('alasan_keputusan')->nullable(); // Reasons list
            $table->text('rekomendasi_finansial')->nullable(); // Recommendations list
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nasabahs');
    }
};

