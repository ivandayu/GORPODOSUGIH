<?php

namespace App\Models;

use CodeIgniter\Model;

class LapanganModel extends Model
{
    protected $table            = 'lapangan';
    protected $primaryKey       = 'id_lapangan';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id_lapangan',
        'nama_lapangan',
        'harga_per_sesi',
    ];
    protected $useTimestamps    = false;
}