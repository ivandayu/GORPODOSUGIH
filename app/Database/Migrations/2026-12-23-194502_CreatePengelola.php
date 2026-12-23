<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePengelola extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_pengelola' => [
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

        $this->forge->addKey('id_pengelola', true);
        $this->forge->addUniqueKey('email');
        $this->forge->addUniqueKey('username');
        $this->forge->createTable('pengelola', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('pengelola', true);
    }
}