<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePembayaran extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_pembayaran' => [
                'type'       => 'VARCHAR',
                'constraint' => 36,
            ],
            'id_pemesanan' => [
                'type'       => 'VARCHAR',
                'constraint' => 36,
            ],
            'id_pengelola' => [
                'type'       => 'VARCHAR',
                'constraint' => 36,
                'null'       => true,
            ],
            'bukti_pembayaran' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'nominal_transfer' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
            ],
            'waktu_unggah' => [
                'type' => 'DATETIME',
            ],
            'status_pembayaran' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => 'menunggu_validasi',
            ],
            'alasan_penolakan' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'waktu_validasi' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id_pembayaran', true);
        $this->forge->addForeignKey('id_pemesanan', 'pemesanan', 'id_pemesanan', 'CASCADE', 'RESTRICT', 'fk_pembayaran_pemesanan');
        $this->forge->addForeignKey('id_pengelola', 'pengelola', 'id_pengelola', 'CASCADE', 'SET NULL', 'fk_pembayaran_pengelola');
        $this->forge->createTable('pembayaran', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('pembayaran', true);
    }
}