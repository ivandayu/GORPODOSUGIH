<?php

namespace App\Controllers;

use App\Models\PengelolaModel;
use App\Models\PenyewaModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole();
        }

        return view('auth/login');
    }

    public function attemptLogin()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        if ($username === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Username dan password wajib diisi.');
        }

        $pengelolaModel = new PengelolaModel();
        $pengelola      = $pengelolaModel->findByUsername($username);

        if ($pengelola && password_verify($password, $pengelola['password'])) {
            session()->regenerate();
            session()->set([
                'isLoggedIn' => true,
                'role'       => 'pengelola',
                'user_id'    => $pengelola['id_pengelola'],
                'nama'       => $pengelola['nama_lengkap'],
                'username'   => $pengelola['username'],
            ]);

            return redirect()->to('/pengelola/dashboard');
        }

        $penyewaModel = new PenyewaModel();
        $penyewa      = $penyewaModel->findByUsername($username);

        if ($penyewa && password_verify($password, $penyewa['password'])) {
            session()->regenerate();
            session()->set([
                'isLoggedIn' => true,
                'role'       => 'penyewa',
                'user_id'    => $penyewa['id_penyewa'],
                'nama'       => $penyewa['nama_lengkap'],
                'username'   => $penyewa['username'],
            ]);

            return redirect()->to('/penyewa/jadwal');
        }

        return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole();
        }

        return view('auth/register');
    }

    public function attemptRegister()
    {
        $data = [
            'nama_lengkap'        => trim((string) $this->request->getPost('nama_lengkap')),
            'email'               => trim((string) $this->request->getPost('email')),
            'no_telepon'          => trim((string) $this->request->getPost('no_telepon')),
            'username'            => trim((string) $this->request->getPost('username')),
            'password'            => (string) $this->request->getPost('password'),
            'konfirmasi_password' => (string) $this->request->getPost('konfirmasi_password'),
        ];

        $rules = [
            'nama_lengkap'        => 'required|min_length[3]|max_length[100]',
            'email'               => 'required|valid_email|max_length[100]|is_unique[penyewa.email]',
            'no_telepon'          => 'required|regex_match[/^[0-9+\-\s]{8,20}$/]',
            'username'            => 'required|alpha_dash|min_length[3]|max_length[50]|is_unique[penyewa.username]',
            'password'            => 'required|min_length[6]',
            'konfirmasi_password' => 'required|matches[password]',
        ];

        $messages = [
            'nama_lengkap' => [
                'required'   => 'Nama lengkap wajib diisi.',
                'min_length' => 'Nama lengkap minimal 3 karakter.',
            ],
            'email' => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Format email tidak valid.',
                'is_unique'   => 'Email sudah dipakai.',
            ],
            'no_telepon' => [
                'required'    => 'No. telepon wajib diisi.',
                'regex_match' => 'No. telepon hanya boleh berisi angka (8-20 karakter).',
            ],
            'username' => [
                'required'   => 'Username wajib diisi.',
                'alpha_dash' => 'Username hanya boleh huruf, angka, garis bawah, atau tanda hubung.',
                'min_length' => 'Username minimal 3 karakter.',
                'is_unique'  => 'Username sudah dipakai.',
            ],
            'password' => [
                'required'   => 'Password wajib diisi.',
                'min_length' => 'Password minimal 6 karakter.',
            ],
            'konfirmasi_password' => [
                'required' => 'Konfirmasi password wajib diisi.',
                'matches'  => 'Konfirmasi password tidak cocok dengan password.',
            ],
        ];

        $validation = \Config\Services::validation();
        $validation->setRules($rules, $messages);

        if (! $validation->run($data)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Cegah bentrok username/email dengan akun Pengelola
        $pengelolaModel = new PengelolaModel();
        if ($pengelolaModel->where('username', $data['username'])->first()) {
            return redirect()->back()->withInput()->with('error', 'Username sudah dipakai.');
        }
        if ($pengelolaModel->where('email', $data['email'])->first()) {
            return redirect()->back()->withInput()->with('error', 'Email sudah dipakai.');
        }

        $penyewaModel = new PenyewaModel();
        $penyewaModel->insert([
            'id_penyewa'   => $penyewaModel->generateId(),
            'nama_lengkap' => $data['nama_lengkap'],
            'email'        => $data['email'],
            'no_telepon'   => $data['no_telepon'],
            'username'     => $data['username'],
            'password'     => password_hash($data['password'], PASSWORD_DEFAULT),
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil. Silakan masuk dengan akun Anda.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }

    private function redirectByRole()
    {
        return session()->get('role') === 'pengelola'
            ? redirect()->to('/pengelola/dashboard')
            : redirect()->to('/penyewa/jadwal');
    }
}