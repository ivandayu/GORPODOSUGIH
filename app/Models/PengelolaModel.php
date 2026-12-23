<?php

namespace App\Models;

use CodeIgniter\Model;

class PengelolaModel extends Model
{
    protected $table            = 'pengelola';
    protected $primaryKey       = 'id_pengelola';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id_pengelola',
        'nama_lengkap',
        'email',
        'no_telepon',
        'username',
        'password',
    ];
    protected $useTimestamps    = false;

    public function generateId(): string
    {
        $last = $this->db->query(
            "SELECT id_pengelola FROM {$this->table} WHERE id_pengelola REGEXP '^PGL[0-9]+$' ORDER BY LENGTH(id_pengelola) DESC, id_pengelola DESC LIMIT 1"
        )->getRowArray();

        $next = $last ? ((int) substr($last['id_pengelola'], 3)) + 1 : 1;

        return 'PGL' . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }

    public function findByUsername(string $username): ?array
    {
        return $this->where('username', $username)->first();
    }
}