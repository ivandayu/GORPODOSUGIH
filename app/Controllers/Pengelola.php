<?php

namespace App\Controllers;

use App\Models\JadwalModel;
use App\Models\LapanganModel;
use App\Models\PembayaranModel;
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
            ->where('p.status_pemesanan', 'Terkonfirmasi')
            ->where('j.tanggal >=', $bulanAwal)
            ->where('j.tanggal <=', $bulanAkhir)
            ->get()
            ->getRowArray();

        return view('pengelola/dashboard', [
            'activeMenu'         => 'dashboard',
            'jumlahMenunggu'     => count($menungguValidasi),
            'pemesananHariIni'   => $pemesananHariIni,
            'pemasukkanBulanIni' => (float) ($rowPemasukkan['total'] ?? 0),
            'menungguValidasi'   => array_slice($menungguValidasi, 0, 5),
        ]);
    }

    public function lapangan()
    {
        $lapanganModel = new LapanganModel();
        $daftar        = $lapanganModel->orderBy('id_lapangan', 'ASC')->findAll();

        $editId       = session()->getFlashdata('edit_lapangan_id') ?? $this->request->getGet('edit');
        $editLapangan = null;
        if (is_string($editId) && $editId !== '') {
            $editLapangan = $lapanganModel->find($editId);
        }

        return view('pengelola/lapangan', [
            'activeMenu'   => 'lapangan',
            'lapangan'     => $daftar,
            'editLapangan' => $editLapangan,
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

        $filterLapangan = trim((string) $this->request->getGet('lapangan'));
        $filterTanggal  = trim((string) $this->request->getGet('tanggal'));

        $editId     = session()->getFlashdata('edit_jadwal_id') ?? $this->request->getGet('edit');
        $editJadwal = null;
        if (is_string($editId) && $editId !== '') {
            $row = $jadwalModel->find($editId);
            if ($row && $row['status'] === 'Tersedia') {
                $editJadwal = $row;
            }
        }

        return view('pengelola/jadwal', [
            'activeMenu'     => 'jadwal',
            'lapangan'       => $lapanganModel->orderBy('id_lapangan', 'ASC')->findAll(),
            'jadwal'         => $jadwalModel->getJadwalWithLapangan(
                $filterLapangan !== '' ? $filterLapangan : null,
                $filterTanggal !== '' ? $filterTanggal : null
            ),
            'filterLapangan' => $filterLapangan,
            'filterTanggal'  => $filterTanggal,
            'editJadwal'     => $editJadwal,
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
            'status'      => 'Tersedia',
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

        if ($existing['status'] !== 'Tersedia') {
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

        if ($existing['status'] !== 'Tersedia') {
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