<?php

namespace App\Controllers;

use App\Models\JadwalModel;
use App\Models\LapanganModel;
use App\Models\PembayaranModel;
use App\Models\PemesananModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Config\Database;

class Pengelola extends BaseController
{
    public function dashboard()
    {
        $db              = Database::connect();
        $pembayaranModel = new PembayaranModel();

        $menungguValidasi = $pembayaranModel->getMenungguValidasi();
        $today            = date('Y-m-d');
        $bulanAwal        = date('Y-m-01');
        $bulanAkhir       = date('Y-m-t');

        $pemesananHariIni = $db->table('pemesanan')
            ->where('waktu_pesan >=', $today . ' 00:00:00')
            ->where('waktu_pesan <=', $today . ' 23:59:59')
            ->countAllResults();

        $rowPemasukkan = $db->table('pemesanan p')
            ->selectSum('p.total_harga', 'total')
            ->join('jadwal j', 'j.id_jadwal = p.id_jadwal')
            ->where('p.status_pemesanan', 'terkonfirmasi')
            ->where('j.tanggal >=', $bulanAwal)
            ->where('j.tanggal <=', $bulanAkhir)
            ->get()
            ->getRowArray();

        return view('pengelola/dashboard', [
            'menunggu' => count($menungguValidasi),
            'hari'     => $pemesananHariIni,
            'bulan'    => ['total_harga' => (float) ($rowPemasukkan['total'] ?? 0)],
            'antrian'  => array_slice($menungguValidasi, 0, 6),
        ]);
    }

    public function lapangan()
    {
        $lapanganModel = new LapanganModel();

        return view('pengelola/lapangan', [
            'rows' => $lapanganModel->orderBy('id_lapangan', 'ASC')->findAll(),
        ]);
    }

    public function updateLapangan(string $id)
    {
        $lapanganModel = new LapanganModel();
        if (! $lapanganModel->find($id)) {
            return redirect()->to('/pengelola/lapangan')->with('error', 'Data lapangan tidak ditemukan.');
        }

        $data = [
            'nama_lapangan'  => trim((string) $this->request->getPost('nama_lapangan')),
            'harga_per_sesi' => trim((string) $this->request->getPost('harga_per_sesi')),
        ];

        $validation = \Config\Services::validation();
        $validation->setRules(
            [
                'nama_lapangan'  => 'required|min_length[3]|max_length[100]',
                'harga_per_sesi' => 'required|is_natural_no_zero',
            ],
            [
                'nama_lapangan' => [
                    'required'   => 'Nama lapangan wajib diisi.',
                    'min_length' => 'Nama lapangan minimal 3 karakter.',
                ],
                'harga_per_sesi' => [
                    'required'           => 'Harga per sesi wajib diisi.',
                    'is_natural_no_zero' => 'Harga per sesi harus berupa angka bulat lebih dari 0.',
                ],
            ]
        );

        if (! $validation->run($data)) {
            return redirect()->to('/pengelola/lapangan?edit=' . rawurlencode($id))
                ->withInput()
                ->with('edit_lapangan_id', $id)
                ->with('errors', $validation->getErrors());
        }

        $lapanganModel->update($id, [
            'nama_lapangan'  => $data['nama_lapangan'],
            'harga_per_sesi' => (int) $data['harga_per_sesi'],
        ]);

        return redirect()->to('/pengelola/lapangan')->with('success', 'Data lapangan berhasil diperbarui.');
    }

    public function jadwal()
    {
        $lapanganModel = new LapanganModel();
        $jadwalModel   = new JadwalModel();

        $editId     = session()->getFlashdata('edit_jadwal_id') ?? $this->request->getGet('edit');
        $editJadwal = null;
        if (is_string($editId) && $editId !== '') {
            $row = $jadwalModel->find($editId);
            if ($row && $row['status'] === 'tersedia') {
                $editJadwal = $row;
            }
        }

        return view('pengelola/jadwal', [
            'rows'       => $jadwalModel->getJadwalWithLapangan(),
            'lapangan'   => $lapanganModel->orderBy('id_lapangan', 'ASC')->findAll(),
            'editJadwal' => $editJadwal,
        ]);
    }

    public function saveJadwal()
    {
        $validated = $this->validateJadwalInput();
        if (isset($validated['error'])) {
            return redirect()->back()->withInput()->with('error', $validated['error']);
        }

        if ($this->isJadwalBentrok(
            $validated['id_lapangan'],
            $validated['tanggal'],
            $validated['jam_mulai'],
            $validated['jam_selesai']
        )) {
            return redirect()->back()->withInput()
                ->with('error', 'Jadwal bentrok dengan slot lain pada lapangan dan tanggal yang sama.');
        }

        $jadwalModel = new JadwalModel();
        $jadwalModel->insert([
            'id_jadwal'   => $jadwalModel->generateId(),
            'id_lapangan' => $validated['id_lapangan'],
            'tanggal'     => $validated['tanggal'],
            'jam_mulai'   => $validated['jam_mulai'],
            'jam_selesai' => $validated['jam_selesai'],
            'status'      => 'tersedia',
        ]);

        return redirect()->to('/pengelola/jadwal')->with('success', 'Jadwal baru berhasil ditambahkan.');
    }

    public function updateJadwal(string $id)
    {
        $jadwalModel = new JadwalModel();
        $existing    = $jadwalModel->find($id);

        if (! $existing) {
            return redirect()->to('/pengelola/jadwal')->with('error', 'Data jadwal tidak ditemukan.');
        }

        if ($existing['status'] !== 'tersedia') {
            return redirect()->to('/pengelola/jadwal')->with('error', 'Jadwal yang sedang dibooking tidak dapat diubah.');
        }

        $validated = $this->validateJadwalInput();
        if (isset($validated['error'])) {
            return redirect()->to('/pengelola/jadwal?edit=' . rawurlencode($id))
                ->withInput()
                ->with('edit_jadwal_id', $id)
                ->with('error', $validated['error']);
        }

        if ($this->isJadwalBentrok(
            $validated['id_lapangan'],
            $validated['tanggal'],
            $validated['jam_mulai'],
            $validated['jam_selesai'],
            $id
        )) {
            return redirect()->to('/pengelola/jadwal?edit=' . rawurlencode($id))
                ->withInput()
                ->with('edit_jadwal_id', $id)
                ->with('error', 'Jadwal bentrok dengan slot lain pada lapangan dan tanggal yang sama.');
        }

        $jadwalModel->update($id, [
            'id_lapangan' => $validated['id_lapangan'],
            'tanggal'     => $validated['tanggal'],
            'jam_mulai'   => $validated['jam_mulai'],
            'jam_selesai' => $validated['jam_selesai'],
        ]);

        return redirect()->to('/pengelola/jadwal')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function deleteJadwal(string $id)
    {
        $jadwalModel = new JadwalModel();
        $existing    = $jadwalModel->find($id);

        if (! $existing) {
            return redirect()->to('/pengelola/jadwal')->with('error', 'Data jadwal tidak ditemukan.');
        }

        if ($existing['status'] !== 'tersedia') {
            return redirect()->to('/pengelola/jadwal')->with('error', 'Jadwal yang sedang dibooking tidak dapat dihapus.');
        }

        $db          = Database::connect();
        $jumlahOrder = $db->table('pemesanan')->where('id_jadwal', $id)->countAllResults();
        if ($jumlahOrder > 0) {
            return redirect()->to('/pengelola/jadwal')
                ->with('error', 'Jadwal tidak dapat dihapus karena sudah tercatat dalam riwayat pemesanan.');
        }

        $jadwalModel->delete($id);

        return redirect()->to('/pengelola/jadwal')->with('success', 'Jadwal berhasil dihapus.');
    }

    public function pemesanan()
    {
        $pemesananModel = new PemesananModel();

        return view('pengelola/pemesanan', [
            'rows' => $pemesananModel->getAllWithDetail(),
        ]);
    }

    public function batalkan(string $id)
    {
        $alasan = trim((string) $this->request->getPost('alasan_pembatalan'));
        if ($alasan === '') {
            return redirect()->to('/pengelola/pemesanan')->with('error', 'Alasan pembatalan wajib diisi.');
        }
        if (mb_strlen($alasan) > 255) {
            return redirect()->to('/pengelola/pemesanan')->with('error', 'Alasan pembatalan maksimal 255 karakter.');
        }

        $db = Database::connect();
        $db->transBegin();

        $pemesanan = $db->table('pemesanan')->where('id_pemesanan', $id)->get()->getRowArray();
        if (! $pemesanan) {
            $db->transRollback();

            return redirect()->to('/pengelola/pemesanan')->with('error', 'Pesanan tidak ditemukan.');
        }

        // Pembatalan manual hanya untuk pesanan yang belum dibayar atau pembayarannya ditolak.
        if (! in_array($pemesanan['status_pemesanan'], ['menunggu_pembayaran', 'ditolak'], true)) {
            $db->transRollback();

            return redirect()->to('/pengelola/pemesanan')
                ->with('error', 'Pesanan hanya dapat dibatalkan saat berstatus menunggu pembayaran atau ditolak.');
        }

        $db->table('pemesanan')->where('id_pemesanan', $id)->update([
            'status_pemesanan'  => 'dibatalkan',
            'alasan_pembatalan' => $alasan,
        ]);

        // Slot dibuka kembali agar bisa dipesan penyewa lain.
        $db->table('jadwal')->where('id_jadwal', $pemesanan['id_jadwal'])->update(['status' => 'tersedia']);

        if ($db->transStatus() === false) {
            $db->transRollback();

            return redirect()->to('/pengelola/pemesanan')->with('error', 'Gagal membatalkan pesanan. Silakan coba lagi.');
        }

        $db->transCommit();

        return redirect()->to('/pengelola/pemesanan')->with('success', 'Pesanan dibatalkan dan slot tersedia kembali.');
    }

    public function validasi()
    {
        $pembayaranModel = new PembayaranModel();

        return view('pengelola/validasi', [
            'rows' => $pembayaranModel->getMenungguValidasi(),
        ]);
    }

    public function prosesValidasi(string $id)
    {
        $aksi   = (string) $this->request->getPost('aksi');
        $alasan = trim((string) $this->request->getPost('alasan_penolakan'));

        if (! in_array($aksi, ['setuju', 'tolak'], true)) {
            return redirect()->to('/pengelola/validasi')->with('error', 'Aksi validasi tidak dikenal.');
        }
        if ($aksi === 'tolak' && $alasan === '') {
            return redirect()->to('/pengelola/validasi')->with('error', 'Alasan penolakan wajib diisi.');
        }
        if (mb_strlen($alasan) > 255) {
            return redirect()->to('/pengelola/validasi')->with('error', 'Alasan penolakan maksimal 255 karakter.');
        }

        $db    = Database::connect();
        $bayar = $db->table('pembayaran')->where('id_pembayaran', $id)->get()->getRowArray();
        if (! $bayar) {
            return redirect()->to('/pengelola/validasi')->with('error', 'Data pembayaran tidak ditemukan.');
        }
        if ($bayar['status_pembayaran'] !== 'menunggu_validasi') {
            return redirect()->to('/pengelola/validasi')->with('error', 'Pembayaran ini sudah diproses.');
        }

        $setuju       = $aksi === 'setuju';
        $statusBayar  = $setuju ? 'lunas' : 'ditolak';
        $statusPesan  = $setuju ? 'terkonfirmasi' : 'ditolak';

        $db->transBegin();

        // Syarat status memastikan pembayaran yang sama tidak diproses dua kali.
        $db->table('pembayaran')
            ->where('id_pembayaran', $id)
            ->where('status_pembayaran', 'menunggu_validasi')
            ->update([
                'id_pengelola'      => (string) session('user_id'),
                'status_pembayaran' => $statusBayar,
                'alasan_penolakan'  => $setuju ? null : $alasan,
                'waktu_validasi'    => date('Y-m-d H:i:s'),
            ]);

        if ($db->affectedRows() !== 1) {
            $db->transRollback();

            return redirect()->to('/pengelola/validasi')->with('error', 'Pembayaran ini sudah diproses.');
        }

        // Bila ditolak, slot tetap terkunci supaya penyewa bisa mengunggah ulang bukti.
        // Slot baru dibuka kembali jika Pengelola membatalkan pesanan secara manual.
        $db->table('pemesanan')
            ->where('id_pemesanan', $bayar['id_pemesanan'])
            ->update(['status_pemesanan' => $statusPesan]);

        if ($db->transStatus() === false) {
            $db->transRollback();

            return redirect()->to('/pengelola/validasi')->with('error', 'Gagal memproses validasi. Silakan coba lagi.');
        }

        $db->transCommit();

        return redirect()->to('/pengelola/validasi')->with(
            'success',
            $setuju ? 'Pembayaran disetujui, pesanan terkonfirmasi.' : 'Pembayaran ditolak, penyewa dapat mengunggah ulang bukti.'
        );
    }

    public function lihatBukti(string $namaFile)
    {
        $safeName = basename($namaFile);

        // Hanya berkas yang tercatat di tabel pembayaran yang boleh dibuka.
        $tercatat = Database::connect()->table('pembayaran')
            ->where('bukti_pembayaran', $safeName)
            ->countAllResults();
        if ($tercatat === 0) {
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

    public function laporan()
    {
        $awal  = $this->validDateOr((string) $this->request->getGet('awal'), date('Y-m-01'));
        $akhir = $this->validDateOr((string) $this->request->getGet('akhir'), date('Y-m-t'));

        if ($awal > $akhir) {
            [$awal, $akhir] = [$akhir, $awal];
        }

        $pemesananModel = new PemesananModel();
        $rows           = $pemesananModel->getLaporanTransaksi($awal, $akhir);
        $total          = array_sum(array_column($rows, 'total_harga'));

        return view('pengelola/laporan', [
            'rows'  => $rows,
            'total' => $total,
            'awal'  => $awal,
            'akhir' => $akhir,
        ]);
    }

    private function validDateOr(string $value, string $default): string
    {
        $value = trim($value);
        $dt    = \DateTime::createFromFormat('Y-m-d', $value);

        return ($dt && $dt->format('Y-m-d') === $value) ? $value : $default;
    }

    private function validateJadwalInput(): array
    {
        $idLapangan = trim((string) $this->request->getPost('id_lapangan'));
        $tanggal    = trim((string) $this->request->getPost('tanggal'));
        $jamMulai   = trim((string) $this->request->getPost('jam_mulai'));
        $jamSelesai = trim((string) $this->request->getPost('jam_selesai'));

        $lapanganModel = new LapanganModel();
        if ($idLapangan === '' || ! $lapanganModel->find($idLapangan)) {
            return ['error' => 'Silakan pilih lapangan yang valid.'];
        }

        $dt = \DateTime::createFromFormat('Y-m-d', $tanggal);
        if (! $dt || $dt->format('Y-m-d') !== $tanggal) {
            return ['error' => 'Format tanggal tidak valid.'];
        }

        $timeRegex = '/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/';
        if (! preg_match($timeRegex, $jamMulai) || ! preg_match($timeRegex, $jamSelesai)) {
            return ['error' => 'Format jam mulai atau jam selesai tidak valid.'];
        }

        $jamMulaiNorm   = substr($jamMulai, 0, 5) . ':00';
        $jamSelesaiNorm = substr($jamSelesai, 0, 5) . ':00';

        if ($jamMulaiNorm === $jamSelesaiNorm) {
            return ['error' => 'Jam mulai dan jam selesai tidak boleh sama.'];
        }

        $endForCompare = $jamSelesaiNorm === '00:00:00' ? '24:00:00' : $jamSelesaiNorm;
        if ($endForCompare <= $jamMulaiNorm) {
            return ['error' => 'Jam selesai harus lebih besar dari jam mulai (gunakan 00:00 untuk tengah malam).'];
        }

        return [
            'id_lapangan' => $idLapangan,
            'tanggal'     => $tanggal,
            'jam_mulai'   => $jamMulaiNorm,
            'jam_selesai' => $jamSelesaiNorm,
        ];
    }

    private function isJadwalBentrok(
        string $idLapangan,
        string $tanggal,
        string $jamMulai,
        string $jamSelesai,
        ?string $excludeId = null
    ): bool {
        $db            = Database::connect();
        $endForCompare = $jamSelesai === '00:00:00' ? '24:00:00' : $jamSelesai;

        $sql = "
            SELECT id_jadwal
            FROM jadwal
            WHERE id_lapangan = ?
              AND tanggal = ?
              AND ? < IF(jam_selesai = '00:00:00', '24:00:00', jam_selesai)
              AND ? > jam_mulai
        ";
        $params = [$idLapangan, $tanggal, $jamMulai, $endForCompare];

        if ($excludeId !== null) {
            $sql .= ' AND id_jadwal != ?';
            $params[] = $excludeId;
        }

        $sql .= ' LIMIT 1';

        return $db->query($sql, $params)->getRowArray() !== null;
    }
}