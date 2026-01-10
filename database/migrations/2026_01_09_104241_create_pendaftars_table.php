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
     Schema::create('pendaftars', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        
        // PASTIKAN BAGIAN INI PAKAI 'S' DI BELAKANGNYA
        $table->foreignId('jalur_id')->constrained('jalur_masuks')->onDelete('cascade');
        
        // Atau kalau Amang pakai cara lama (manual), ubah jadi gini:
        // $table->unsignedBigInteger('jalur_id');
        // $table->foreign('jalur_id')->references('id')->on('jalur_masuks');

        $table->string('no_pendaftaran')->unique();
        $table->string('nik', 16);
        $table->string('asal_sekolah');
        $table->decimal('nilai_rata_un', 5, 2);
        $table->string('foto')->nullable();
        $table->enum('status_verifikasi', ['Pending', 'Lulus', 'Tidak Lulus'])->default('Pending');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
      Schema::dropIfExists('pendaftar');
    }
};
