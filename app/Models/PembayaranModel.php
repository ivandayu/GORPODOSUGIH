<?php

namespace App\Models;

use CodeIgniter\Model;

class PembayaranModel extends Model
{
    protected $table            = 'pembayaran';
    protected $primaryKey       = 'id_pembayaran';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id_pembayaran',
        'id_pemesanan',
        'id_pengelola',
        'bukti_pembayaran',
        'nominal_transfer',
        'waktu_unggah',
        'status_pembayaran',
        'alasan_penolakan',
        'waktu_validasi',
    ];
    protected $useTimestamps    = false;

    public function generateId(): string
    {
        $last = $this->db->query(
            "SELECT id_pembayaran FROM {$this->table} WHERE id_pembayaran REGEXP '^BYR[0-9]+$' ORDER BY LENGTH(id_pembayaran) DESC, id_pembayaran DESC LIMIT 1"
        )->getRowArray();

        $next = $last ? ((int) substr($last['id_pembayaran'], 3)) + 1 : 1;

        return 'BYR' . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }

    public function getMenungguValidasi(): array
    {
        $sql = "
            SELECT
                pb.*,
                p.total_harga,
                p.id_jadwal,
                py.nama_lengkap AS nama_penyewa,
                j.tanggal,
                j.jam_mulai,
                j.jam_selesai,
                l.nama_lapangan
            FROM pembayaran pb
            JOIN pemesanan p ON p.id_pemesanan = pb.id_pemesanan
            JOIN penyewa py ON py.id_penyewa = p.id_penyewa
            JOIN jadwal j ON j.id_jadwal = p.id_jadwal
            JOIN lapangan l ON l.id_lapangan = j.id_lapangan
            WHERE pb.status_pembayaran = 'Menunggu Validasi'
            ORDER BY pb.waktu_unggah ASC
        ";

        return $this->db->query($sql)->getResultArray();
    }

    public function getDetailById(string $idPembayaran): ?array
    {
        $sql = "
            SELECT
                pb.*,
                p.total_harga,
                p.id_jadwal,
                p.status_pemesanan,
                py.nama_lengkap AS nama_penyewa,
                py.no_telepon,
                j.tanggal,
                j.jam_mulai,
                j.jam_selesai,
                l.nama_lapangan
            FROM pembayaran pb
            JOIN pemesanan p ON p.id_pemesanan = pb.id_pemesanan
            JOIN penyewa py ON py.id_penyewa = p.id_penyewa
            JOIN jadwal j ON j.id_jadwal = p.id_jadwal
            JOIN lapangan l ON l.id_lapangan = j.id_lapangan
            WHERE pb.id_pembayaran = ?
            LIMIT 1
        ";

        return $this->db->query($sql, [$idPembayaran])->getRowArray();
    }
}