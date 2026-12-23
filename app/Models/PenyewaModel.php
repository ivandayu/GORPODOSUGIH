<?php

namespace App\Models;

use CodeIgniter\Model;

class PenyewaModel extends Model
{
    protected $table            = 'penyewa';
    protected $primaryKey       = 'id_penyewa';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id_penyewa',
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
            "SELECT id_penyewa FROM {$this->table} WHERE id_penyewa REGEXP '^PYW[0-9]+$' ORDER BY LENGTH(id_penyewa) DESC, id_penyewa DESC LIMIT 1"
        )->getRowArray();

        $next = $last ? ((int) substr($last['id_penyewa'], 3)) + 1 : 1;

        return 'PYW' . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }

    public function findByUsername(string $username): ?array
    {
        return $this->where('username', $username)->first();
    }
}