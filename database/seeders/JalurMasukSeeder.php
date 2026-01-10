<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class JalurMasukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      DB::table('jalur_masuk')->insert([
            [
                'nama_jalur' => 'Jalur Prestasi',
                'keterangan' => 'Seleksi berdasarkan nilai rapor dan sertifikat kejuaraan.',
                'created_at' => now(),
            ],
            [
                'nama_jalur' => 'Jalur Mandiri',
                'keterangan' => 'Seleksi melalui ujian tulis berbasis komputer (CBT).',
                'created_at' => now(),
            ],
            [
                'nama_jalur' => 'Jalur Beasiswa KIP-K',
                'keterangan' => 'Khusus bagi pendaftar pemegang kartu KIP-Kuliah.',
                'created_at' => now(),
            ],
        ]);
    }
    }
