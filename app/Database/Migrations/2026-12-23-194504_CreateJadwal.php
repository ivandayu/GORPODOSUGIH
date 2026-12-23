<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateJadwal extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_jadwal' => [
                'type'       => 'VARCHAR',
                'constraint' => 36,
            ],
            'id_lapangan' => [
                'type'       => 'VARCHAR',
                'constraint' => 36,
            ],
            'tanggal' => [
                'type' => 'DATE',
            ],
            'jam_mulai' => [
                'type' => 'TIME',
            ],
            'jam_selesai' => [
                'type' => 'TIME',
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'Tersedia',
            ],
        ]);

        $this->forge->addKey('id_jadwal', true);
        $this->forge->addForeignKey('id_lapangan', 'lapangan', 'id_lapangan', 'CASCADE', 'RESTRICT', 'fk_jadwal_lapangan');
        $this->forge->createTable('jadwal', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('jadwal', true);
    }
}