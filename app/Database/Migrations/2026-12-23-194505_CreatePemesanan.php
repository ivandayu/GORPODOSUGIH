<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePemesanan extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_pemesanan' => [
                'type'       => 'VARCHAR',
                'constraint' => 36,
            ],
            'id_penyewa' => [
                'type'       => 'VARCHAR',
                'constraint' => 36,
            ],
            'id_jadwal' => [
                'type'       => 'VARCHAR',
                'constraint' => 36,
            ],
            'waktu_pesan' => [
                'type' => 'DATETIME',
            ],
            'total_harga' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
            ],
            'status_pemesanan' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => 'menunggu_pembayaran',
            ],
            'alasan_pembatalan' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
        ]);

        $this->forge->addKey('id_pemesanan', true);
        $this->forge->addForeignKey('id_penyewa', 'penyewa', 'id_penyewa', 'CASCADE', 'RESTRICT', 'fk_pemesanan_penyewa');
        $this->forge->addForeignKey('id_jadwal', 'jadwal', 'id_jadwal', 'CASCADE', 'RESTRICT', 'fk_pemesanan_jadwal');
        $this->forge->createTable('pemesanan', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('pemesanan', true);
    }
}