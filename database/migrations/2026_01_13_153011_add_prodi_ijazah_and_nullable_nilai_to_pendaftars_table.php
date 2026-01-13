<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pendaftars', function (Blueprint $table) {
            // kolom baru
            if (!Schema::hasColumn('pendaftars', 'prodi')) {
                $table->string('prodi')->after('asal_sekolah');
            }
            if (!Schema::hasColumn('pendaftars', 'ijazah')) {
                $table->string('ijazah')->after('foto');
            }

            // nilai_rata_un jadikan nullable (opsional)
            if (Schema::hasColumn('pendaftars', 'nilai_rata_un')) {
                $table->decimal('nilai_rata_un', 5, 2)->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('pendaftars', function (Blueprint $table) {
            if (Schema::hasColumn('pendaftars', 'prodi')) {
                $table->dropColumn('prodi');
            }
            if (Schema::hasColumn('pendaftars', 'ijazah')) {
                $table->dropColumn('ijazah');
            }
        });
    }
};
