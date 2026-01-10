<?php

namespace Database\Seeders;

use App\Models\User;

use App\Models\JalurMasuk;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;






class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Role (Jika pakai Spatie)
        // Kalau Amang gak pakai Spatie, bagian ini bisa dihapus
        $roleAdmin = Role::updateOrCreate(['name' => 'admin']);
        $roleUser = Role::updateOrCreate(['name' => 'user']);

        // 2. Buat Akun Admin
        $admin = User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Administrator PMB',
                'password' => Hash::make('password'), // Passwordnya: password
            ]
        );
        
        // Tempelkan role admin ke user ini
        $admin->assignRole($roleAdmin);

        // 3. Buat Data Master Jalur (Biar form pendaftaran gak kosong)
        $jalur = [
            ['nama_jalur' => 'JALUR RAPORT'],
            ['nama_jalur' => 'JALUR PRESTASI'],
            ['nama_jalur' => 'JALUR TAHFIDZ'],
            ['nama_jalur' => 'JALUR UJIAN MANDIRI'],
        ];

        foreach ($jalur as $j) {
            JalurMasuk::updateOrCreate(['nama_jalur' => $j['nama_jalur']], $j);
        }
    }
}
