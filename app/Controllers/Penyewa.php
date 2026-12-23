<?php

namespace App\Controllers;

use App\Models\JadwalModel;
use App\Models\LapanganModel;
use App\Models\PembayaranModel;
use App\Models\PemesananModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Config\Database;

class Penyewa extends BaseController
{
    public function jadwal()
    {
        $lapanganModel = new LapanganModel();
        $jadwalModel   = new JadwalModel();

        $filterLapangan = trim((string) $this->request->getGet('lapangan'));
        $filterTanggal  = trim((string) $this->request->getGet('tanggal'));

        return view('penyewa/jadwal', [
            'activeMenu'     => 'jadwal',
            'lapangan'       => $lapanganModel->orderBy('id_lapangan', 'ASC')->findAll(),
            'jadwal'         => $jadwalModel->getJadwalWithLapangan(
                $filterLapangan !== '' ? $filterLapangan : null,
                $filterTanggal !== '' ? $filterTanggal : null
            ),
            'filterLapangan' => $filterLapangan,
            'filterTanggal'  => $filterTanggal,
        ]);
    }

    public function pesan()
    {
        $idJadwal = trim((string) $this->request->getPost('id_jadwal'));
        $setuju   = (string) $this->request->getPost('setuju');

        if ($idJadwal === '') {
            return redirect()->to('/penyewa/jadwal')->with('error', 'Silakan pilih slot jadwal terlebih dahulu.');
        }

        if ($setuju !== '1') {
            return redirect()->back()->with('error', 'Centang persetujuan syarat dan ketentuan terlebih dahulu.');
        }

        $db             = Database::connect();
        $pemesananModel = new PemesananModel();

        $db->transBegin();

        // Kunci slot secara atomik agar tidak bentrok / double booking
        $db->table('jadwal')
            ->where('id_jadwal', $idJadwal)
            ->where('status', 'Tersedia')
            ->update(['status' => 'Dibooking']);

        if ($db->affectedRows() !== 1) {
            $db->transRollback();

            return redirect()->to('/penyewa/jadwal')
                ->with('error', 'Maaf, slot jadwal tersebut sudah dibooking atau tidak tersedia.');
        }

        $jadwal = $db->table('jadwal j')
            ->select('j.*, l.nama_lapangan, l.harga_per_sesi')
            ->join('lapangan l', 'l.id_lapangan = j.id_lapangan')
            ->where('j.id_jadwal', $idJadwal)
            ->get()
            ->getRowArray();

        if (! $jadwal) {
            $db->transRollback();

            return redirect()->to('/penyewa/jadwal')->with('error', 'Data jadwal tidak ditemukan.');
        }

        $idPemesanan = $pemesananModel->generateId();
        $inserted    = $pemesananModel->insert([
            'id_pemesanan'      => $idPemesanan,
            'id_penyewa'        => (string) session('user_id'),
            'id_jadwal'         => $idJadwal,
            'waktu_pesan'       => date('Y-m-d H:i:s'),
            'total_harga'       => $jadwal['harga_per_sesi'],
            'status_pemesanan'  => 'Menunggu Bayar',
            'alasan_pembatalan' => null,
        ]);

        if (! $inserted || $db->transStatus() === false) {
            $db->transRollback();

            return redirect()->to('/penyewa/jadwal')->with('error', 'Gagal membuat pemesanan. Silakan coba lagi.');
        }

        $db->transCommit();

        return redirect()->to('/penyewa/pembayaran/' . rawurlencode($idPemesanan))
            ->with('success', 'Slot jadwal berhasil dikunci. Silakan unggah bukti pembayaran.');
    }

    public function pembayaran(string $idPemesanan)
    {
        $db        = Database::connect();
        $idPenyewa = (string) session('user_id');

        $pemesanan = $db->table('pemesanan p')
            ->select('p.*, j.tanggal, j.jam_mulai, j.jam_selesai, l.nama_lapangan')
            ->join('jadwal j', 'j.id_jadwal = p.id_jadwal')
            ->join('lapangan l', 'l.id_lapangan = j.id_lapangan')
            ->where('p.id_pemesanan', $idPemesanan)
            ->where('p.id_penyewa', $idPenyewa)
            ->get()
            ->getRowArray();

        if (! $pemesanan) {
            return redirect()->to('/penyewa/riwayat')->with('error', 'Data pemesanan tidak ditemukan.');
        }

        if (! in_array($pemesanan['status_pemesanan'], ['Menunggu Bayar', 'Ditolak'], true)) {
            return redirect()->to('/penyewa/riwayat')
                ->with('error', 'Pemesanan ini tidak memerlukan unggah bukti pembayaran.');
        }

        $lastPembayaran = null;
        if ($pemesanan['status_pemesanan'] === 'Ditolak') {
            $lastPembayaran = $db->table('pembayaran')
                ->where('id_pemesanan', $idPemesanan)
                ->orderBy('waktu_unggah', 'DESC')
                ->orderBy('id_pembayaran', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();
        }

        return view('penyewa/pembayaran', [
            'activeMenu'     => 'riwayat',
            'pemesanan'      => $pemesanan,
            'lastPembayaran' => $lastPembayaran,
            // Ganti dengan data rekening asli GOR Podosugih
            'rekening'       => [
                'bank'      => '[Nama Bank GOR]',
                'nomor'     => '[Nomor Rekening GOR]',
                'atas_nama' => '[Atas Nama Pengelola]',
            ],
        ]);
    }

    public function simpanPembayaran(string $idPemesanan)
    {
        $db        = Database::connect();
        $idPenyewa = (string) session('user_id');

        $pemesanan = $db->table('pemesanan')
            ->where('id_pemesanan', $idPemesanan)
            ->where('id_penyewa', $idPenyewa)
            ->get()
            ->getRowArray();

        if (! $pemesanan) {
            return redirect()->to('/penyewa/riwayat')->with('error', 'Data pemesanan tidak ditemukan.');
        }

        if (! in_array($pemesanan['status_pemesanan'], ['Menunggu Bayar', 'Ditolak'], true)) {
            return redirect()->to('/penyewa/riwayat')
                ->with('error', 'Pemesanan ini tidak dapat diunggah ulang pembayarannya.');
        }

        $rules = [
            'nominal_transfer' => 'required|numeric|greater_than[0]',
            'bukti_pembayaran' => 'uploaded[bukti_pembayaran]|max_size[bukti_pembayaran,2048]|is_image[bukti_pembayaran]|mime_in[bukti_pembayaran,image/jpg,image/jpeg,image/png,image/webp]|ext_in[bukti_pembayaran,jpg,jpeg,png,webp]',
        ];

        $messages = [
            'nominal_transfer' => [
                'required'     => 'Nominal yang ditransfer wajib diisi.',
                'numeric'      => 'Nominal transfer harus berupa angka.',
                'greater_than' => 'Nominal transfer harus lebih dari 0.',
            ],
            'bukti_pembayaran' => [
                'uploaded' => 'File bukti pembayaran wajib dipilih.',
                'max_size' => 'Ukuran file bukti maksimal 2 MB.',
                'is_image' => 'File bukti harus berupa gambar.',
                'mime_in'  => 'Format bukti harus JPG, JPEG, PNG, atau WEBP.',
                'ext_in'   => 'Ekstensi file harus .jpg, .jpeg, .png, atau .webp.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('bukti_pembayaran');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return redirect()->back()->withInput()->with('error', 'Gagal memproses file bukti pembayaran.');
        }

        $uploadDir = WRITEPATH . 'uploads/bukti';
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $newName = $file->getRandomName();
        $file->move($uploadDir, $newName);

        $pembayaranModel = new PembayaranModel();
        $db->transBegin();

        $inserted = $pembayaranModel->insert([
            'id_pembayaran'     => $pembayaranModel->generateId(),
            'id_pemesanan'      => $idPemesanan,
            'id_pengelola'      => null,
            'bukti_pembayaran'  => $newName,
            'nominal_transfer'  => (float) $this->request->getPost('nominal_transfer'),
            'waktu_unggah'      => date('Y-m-d H:i:s'),
            'status_pembayaran' => 'Menunggu Validasi',
            'alasan_penolakan'  => null,
            'waktu_validasi'    => null,
        ]);

        $updated = $db->table('pemesanan')
            ->where('id_pemesanan', $idPemesanan)
            ->where('id_penyewa', $idPenyewa)
            ->update(['status_pemesanan' => 'Menunggu Validasi']);

        if (! $inserted || ! $updated || $db->transStatus() === false) {
            $db->transRollback();
            $savedPath = $uploadDir . DIRECTORY_SEPARATOR . $newName;
            if (is_file($savedPath)) {
                @unlink($savedPath);
            }

            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data pembayaran.');
        }

        $db->transCommit();

        return redirect()->to('/penyewa/riwayat')
            ->with('success', 'Bukti pembayaran berhasil dikirim dan sedang menunggu validasi pengelola.');
    }

    public function riwayat()
    {
        $pemesananModel = new PemesananModel();
        $idPenyewa      = (string) session('user_id');
        $riwayat        = $pemesananModel->getRiwayatByPenyewa($idPenyewa);

        // Lampirkan detail pembayaran terakhir (bukti, nominal, waktu unggah) untuk modal Detail
        if (! empty($riwayat)) {
            $ids  = array_column($riwayat, 'id_pemesanan');
            $rows = Database::connect()->table('pembayaran')
                ->whereIn('id_pemesanan', $ids)
                ->orderBy('waktu_unggah', 'DESC')
                ->orderBy('id_pembayaran', 'DESC')
                ->get()
                ->getResultArray();

            $latestBayar = [];
            foreach ($rows as $b) {
                if (! isset($latestBayar[$b['id_pemesanan']])) {
                    $latestBayar[$b['id_pemesanan']] = $b;
                }
            }

            foreach ($riwayat as &$item) {
                $b = $latestBayar[$item['id_pemesanan']] ?? null;
                $item['bukti_pembayaran'] = $b['bukti_pembayaran'] ?? null;
                $item['nominal_transfer'] = $b['nominal_transfer'] ?? null;
                $item['waktu_unggah']     = $b['waktu_unggah'] ?? null;
            }
            unset($item);
        }

        return view('penyewa/riwayat', [
            'activeMenu' => 'riwayat',
            'riwayat'    => $riwayat,
        ]);
    }

    public function bukti(string $filename)
    {
        $safeName  = basename($filename);
        $idPenyewa = (string) session('user_id');

        $record = Database::connect()->table('pembayaran pb')
            ->select('pb.bukti_pembayaran')
            ->join('pemesanan p', 'p.id_pemesanan = pb.id_pemesanan')
            ->where('pb.bukti_pembayaran', $safeName)
            ->where('p.id_penyewa', $idPenyewa)
            ->get()
            ->getRowArray();

        if (! $record) {
            throw PageNotFoundException::forPageNotFound();
        }

        $path = WRITEPATH . 'uploads/bukti/' . $safeName;
        if (! is_file($path)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($path) ?: 'application/octet-stream';

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setBody((string) file_get_contents($path));
    }
}