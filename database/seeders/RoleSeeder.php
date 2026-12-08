<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $roles = [
            // Yayasan & Pimpinan
            'yayasan',
            'kepala_sekolah',
            'waka_kurikulum',

            // Guru
            'guru_mapel',
            'guru_kelas',
            'guru_paud',
            'wali_kelas',
            'guru_bk',

            // Pegawai
            'tu',
            'bendahara',
            'kepegawaian',
            'perpustakaan',
            'sarpras',
            'petugas_kiosk',

            // Siswa & Orang Tua
            'siswa',
            'orang_tua',

            // Pendukung
            'superadmin',
            'pendaftar_spmb',
            'alumni',
            'komite_sekolah',
        ];

        foreach ($roles as $roleName) {
            Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);
        }
    }
}
