<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run()
    {
        // Akun Pengelola awal (silakan ganti password & email sebelum deploy)
        $this->db->table('pengelola')->ignore(true)->insert([
            'id_pengelola' => 'PGL001',
            'nama_lengkap' => 'Pengelola GOR Podosugih',
            'email'        => 'admin@gorpodosugih.local',
            'no_telepon'   => '081234567890',
            'username'     => 'admin',
            'password'     => password_hash('admin123', PASSWORD_DEFAULT),
        ]);

        // 3 Data Lapangan tetap
        $this->db->table('lapangan')->ignore(true)->insertBatch([
            [
                'id_lapangan'    => 'LAP001',
                'nama_lapangan'  => 'Lapangan 1',
                'harga_per_sesi' => 90000,
            ],
            [
                'id_lapangan'    => 'LAP002',
                'nama_lapangan'  => 'Lapangan 2',
                'harga_per_sesi' => 90000,
            ],
            [
                'id_lapangan'    => 'LAP003',
                'nama_lapangan'  => 'Lapangan 3',
                'harga_per_sesi' => 90000,
            ],
        ]);
    }
}