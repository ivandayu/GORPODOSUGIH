<?php

namespace App\Models;

use CodeIgniter\Model;

class PemesananModel extends Model
{
    protected $table            = 'pemesanan';
    protected $primaryKey       = 'id_pemesanan';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id_pemesanan',
        'id_penyewa',
        'id_jadwal',
        'waktu_pesan',
        'total_harga',
        'status_pemesanan',
        'alasan_pembatalan',
    ];
    protected $useTimestamps    = false;

    public function generateId(): string
    {
        $last = $this->db->query(
            "SELECT id_pemesanan FROM {$this->table} WHERE id_pemesanan REGEXP '^PMS[0-9]+$' ORDER BY LENGTH(id_pemesanan) DESC, id_pemesanan DESC LIMIT 1"
        )->getRowArray();

        $next = $last ? ((int) substr($last['id_pemesanan'], 3)) + 1 : 1;

        return 'PMS' . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }

    public function getRiwayatByPenyewa(string $idPenyewa): array
    {
        $sql = "
            SELECT
                p.id_pemesanan,
                p.waktu_pesan,
                p.total_harga,
                p.status_pemesanan,
                p.alasan_pembatalan,
                j.tanggal,
                j.jam_mulai,
                j.jam_selesai,
                l.nama_lapangan,
                (
                    SELECT pb.status_pembayaran
                    FROM pembayaran pb
                    WHERE pb.id_pemesanan = p.id_pemesanan
                    ORDER BY pb.waktu_unggah DESC, pb.id_pembayaran DESC
                    LIMIT 1
                ) AS status_pembayaran,
                (
                    SELECT pb.alasan_penolakan
                    FROM pembayaran pb
                    WHERE pb.id_pemesanan = p.id_pemesanan
                    ORDER BY pb.waktu_unggah DESC, pb.id_pembayaran DESC
                    LIMIT 1
                ) AS alasan_penolakan
            FROM pemesanan p
            JOIN jadwal j ON j.id_jadwal = p.id_jadwal
            JOIN lapangan l ON l.id_lapangan = j.id_lapangan
            WHERE p.id_penyewa = ?
            ORDER BY p.waktu_pesan DESC
        ";

        return $this->db->query($sql, [$idPenyewa])->getResultArray();
    }

    public function getAllWithDetail(): array
    {
        $sql = "
            SELECT
                p.id_pemesanan,
                p.id_jadwal,
                p.waktu_pesan,
                p.total_harga,
                p.status_pemesanan,
                p.alasan_pembatalan,
                py.nama_lengkap AS nama_penyewa,
                py.no_telepon,
                j.tanggal,
                j.jam_mulai,
                j.jam_selesai,
                l.nama_lapangan,
                (
                    SELECT pb.alasan_penolakan
                    FROM pembayaran pb
                    WHERE pb.id_pemesanan = p.id_pemesanan
                    ORDER BY pb.waktu_unggah DESC, pb.id_pembayaran DESC
                    LIMIT 1
                ) AS alasan_penolakan
            FROM pemesanan p
            JOIN penyewa py ON py.id_penyewa = p.id_penyewa
            JOIN jadwal j ON j.id_jadwal = p.id_jadwal
            JOIN lapangan l ON l.id_lapangan = j.id_lapangan
            ORDER BY p.waktu_pesan DESC
        ";

        return $this->db->query($sql)->getResultArray();
    }

    public function getLaporanTransaksi(string $dari, string $sampai): array
    {
        $sql = "
            SELECT
                p.id_pemesanan,
                j.tanggal,
                j.jam_mulai,
                j.jam_selesai,
                py.nama_lengkap AS nama_penyewa,
                l.nama_lapangan,
                p.total_harga,
                p.status_pemesanan
            FROM pemesanan p
            JOIN penyewa py ON py.id_penyewa = p.id_penyewa
            JOIN jadwal j ON j.id_jadwal = p.id_jadwal
            JOIN lapangan l ON l.id_lapangan = j.id_lapangan
            WHERE p.status_pemesanan = 'Terkonfirmasi'
              AND j.tanggal BETWEEN ? AND ?
            ORDER BY j.tanggal ASC, j.jam_mulai ASC
        ";

        return $this->db->query($sql, [$dari, $sampai])->getResultArray();
    }
}