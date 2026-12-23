<?php

namespace App\Models;

use CodeIgniter\Model;

class JadwalModel extends Model
{
    protected $table            = 'jadwal';
    protected $primaryKey       = 'id_jadwal';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id_jadwal',
        'id_lapangan',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'status',
    ];
    protected $useTimestamps    = false;

    public function generateId(): string
    {
        $last = $this->db->query(
            "SELECT id_jadwal FROM {$this->table} WHERE id_jadwal REGEXP '^JDW[0-9]+$' ORDER BY LENGTH(id_jadwal) DESC, id_jadwal DESC LIMIT 1"
        )->getRowArray();

        $next = $last ? ((int) substr($last['id_jadwal'], 3)) + 1 : 1;

        return 'JDW' . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }

    public function getJadwalWithLapangan(?string $idLapangan = null, ?string $tanggal = null): array
    {
        $builder = $this->select('jadwal.*, lapangan.nama_lapangan, lapangan.harga_per_sesi')
            ->join('lapangan', 'lapangan.id_lapangan = jadwal.id_lapangan');

        if (! empty($idLapangan)) {
            $builder->where('jadwal.id_lapangan', $idLapangan);
        }

        if (! empty($tanggal)) {
            $builder->where('jadwal.tanggal', $tanggal);
        }

        return $builder->orderBy('jadwal.tanggal', 'ASC')
            ->orderBy('lapangan.id_lapangan', 'ASC')
            ->orderBy('jadwal.jam_mulai', 'ASC')
            ->findAll();
    }
}