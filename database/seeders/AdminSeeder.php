<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Admin Utama
        User::create([
            'nama' => 'Administrator',
            'nip' => '199001012020121001',
            'email' => 'admin@puprd-tomohon.go.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'bidang' => 'UMUM',
            'jabatan' => 'Administrator Sistem',
            'status' => 'aktif'
        ]);

        // Kepala Bidang PTR
        User::create([
            'nama' => 'Drs. John Doe, M.Si',
            'nip' => '197505152005011002',
            'email' => 'kabid.ptr@puprd-tomohon.go.id',
            'password' => Hash::make('ptr123'),
            'role' => 'kabid',
            'bidang' => 'PTR',
            'jabatan' => 'Kepala Bidang Penataan Ruang dan Pertanahan',
            'status' => 'aktif'
        ]);

        // Kepala Bidang BM
        User::create([
            'nama' => 'Ir. Jane Smith, MT',
            'nip' => '198003202008012003',
            'email' => 'kabid.bm@puprd-tomohon.go.id',
            'password' => Hash::make('bm123'),
            'role' => 'kabid',
            'bidang' => 'BM',
            'jabatan' => 'Kepala Bidang Bina Marga',
            'status' => 'aktif'
        ]);

        // Staff PTR
        User::create([
            'nama' => 'Ahmad Pratama, ST',
            'nip' => '199207082019031004',
            'email' => 'ahmad.ptr@puprd-tomohon.go.id',
            'password' => Hash::make('staff123'),
            'role' => 'staff',
            'bidang' => 'PTR',
            'jabatan' => 'Staf Penataan Ruang',
            'status' => 'aktif'
        ]);
    }
}
