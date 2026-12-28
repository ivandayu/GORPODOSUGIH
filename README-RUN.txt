CARA MENJALANKAN (GOR PODOSUGIH - CodeIgniter 4)
Backend: Ivan | Tampilan: Fikri (Noer2631) | Digabung untuk Kelompok 1

1. Nyalakan Apache dan MySQL di XAMPP.
2. Buat database kosong bernama db_gor_podosugih di phpMyAdmin.
3. Di folder proyek, buka terminal lalu jalankan:
     composer install
     copy .env.example .env
4. Buat tabel dan isi data awal:
     php spark migrate
     php spark db:seed InitialSeeder
   (Kalau pernah migrate dengan versi lama: php spark migrate:refresh, lalu seed lagi.
    Perintah refresh menghapus isi tabel.)
5. Jalankan: php spark serve
   Buka http://localhost:8080

AKUN PENGELOLA AWAL
  Username: admin
  Password: admin123

ALUR UJI
  1. Login admin > Kelola Jadwal > tambah jadwal (lalu coba Ubah dan Hapus).
  2. Logout > Daftar sebagai penyewa > login.
  3. Pilih tanggal > centang syarat dan ketentuan > Pesan > unggah bukti.
  4. Login admin > Validasi Pembayaran > Setujui atau Tolak.
  5. Data Pemesanan: Batalkan hanya muncul untuk status menunggu pembayaran atau ditolak.
  6. Laporan Transaksi: hanya pesanan terkonfirmasi.

CATATAN
  - Nomor rekening di halaman pembayaran masih contoh; ganti dengan rekening asli
    di app/Views/penyewa/pembayaran.php.
  - Status memakai huruf kecil dengan garis bawah (menunggu_pembayaran, menunggu_validasi,
    terkonfirmasi, ditolak, dibatalkan; jadwal: tersedia, dibooking).
