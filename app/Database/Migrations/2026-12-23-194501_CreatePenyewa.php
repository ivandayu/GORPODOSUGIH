<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePenyewa extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_penyewa' => [
                'type'       => 'VARCHAR',
                'constraint' => 36,
            ],
            'nama_lengkap' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'no_telepon' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'username' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'password' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
        ]);

        $this->forge->addKey('id_penyewa', true);
        $this->forge->addUniqueKey('email');
        $this->forge->addUniqueKey('username');
        $this->forge->createTable('penyewa', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('penyewa', true);
    }
}