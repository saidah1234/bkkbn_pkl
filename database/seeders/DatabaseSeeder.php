<?php

namespace Database\Seeders;

use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin BKKBN',
                'email' => 'admin@bkkbn.local',
                'role' => 'admin',
                'password' => Hash::make('admin123'),
            ]
        );

        $user = User::updateOrCreate(
            ['username' => 'user'],
            [
                'name' => 'User Peserta PK',
                'email' => 'user@bkkbn.local',
                'role' => 'user',
                'password' => Hash::make('user123'),
            ]
        );

        Pendaftaran::firstOrCreate(
            ['nik' => '3175012345670001'],
            [
                'user_id' => $user->id,
                'nama_kepala_keluarga' => 'Budi Santoso',
                'jenis_layanan' => 'Pendataan Keluarga (PK)',
                'alamat' => 'Jl. Kebon Pala II No. 12, Jakarta Timur',
                'status' => 'Menunggu',
            ]
        );

        Pendaftaran::firstOrCreate(
            ['nik' => '3175012345670002'],
            [
                'user_id' => $user->id,
                'nama_kepala_keluarga' => 'Siti Aminah',
                'jenis_layanan' => 'Layanan KB',
                'alamat' => 'Jl. Raya Pondok Gede No. 45, Jakarta Timur',
                'status' => 'Disetujui',
            ]
        );
        Pendaftaran::firstOrCreate(
            ['nik' => '3175012345670003'],
            [
                'user_id' => $user->id,
                'nama_kepala_keluarga' => 'Siti Bardiah',
                'jenis_layanan' => 'Pendataan Keluarga (PK)',
                'alamat' => 'Jl. Raya Depok No. 40, Jakarta Timur',
                'status' => 'Menunggu',
            ]
        );
        Pendaftaran::firstOrCreate(
            ['nik' => '3175012345670004'],
            [
                'user_id' => $user->id,
                'nama_kepala_keluarga' => 'Pak Bambang',
                'jenis_layanan' => 'Layanan KB',
                'alamat' => 'Jl. Kebon Pala III No. 17, Jakarta Timur',
                'status' => 'Menunggu',
            ]
        );
        Pendaftaran::firstOrCreate(
            ['nik' => '3175012345670005'],
            [
                'user_id' => $user->id,
                'nama_kepala_keluarga' => 'Pak Awi',
                'jenis_layanan' => 'Layanan KB',
                'alamat' => 'Jl. Kebon Pala Makassar No. 90, Jakarta Timur',
                'status' => 'Disetujui',
            ]
        );
    }
}