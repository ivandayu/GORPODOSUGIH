<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLapangan extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_lapangan' => [
                'type'       => 'VARCHAR',
                'constraint' => 36,
            ],
            'nama_lapangan' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'harga_per_sesi' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
        ]);

        $this->forge->addKey('id_lapangan', true);
        $this->forge->createTable('lapangan', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('lapangan', true);
    }
}