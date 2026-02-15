<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\PasswordResetModel;

class AuthController extends BaseController
{
    public function __construct()
    {
        helper('form');
    }

    // =========================================================================
    // LOGIN (BERSIH DARI LOGIKA KASIR)
    // =========================================================================
    public function login()
    {
        // 1. Tampilkan View jika akses GET
        if ($this->request->getMethod() === 'GET') {
            // Jika sudah login, lempar ke dashboard
            if (session()->get('isLoggedIn')) {
                return redirect()->to('/admin/dashboard');
            }
            return view('app/auth/login');
        }

        // 2. Proses Login (POST)
        // Validasi Manual (Agar tidak error jika file UserRules hilang)
        if (!$this->validate([
            'email'    => 'required|valid_email',
            'password' => 'required'
        ])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors'  => $this->validator->getErrors(),
                'csrf_token' => csrf_hash()
            ]);
        }

        try {
            $userModel = new UserModel();
            $email     = $this->request->getPost('email');
            $password  = $this->request->getPost('password');

            // Cari user (Tanpa Join Role yg ribet, cukup data user saja)
            $user = $userModel->where('email', $email)->first();

            // A. Cek User Ada atau Tidak
            if (!$user) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Email atau password salah.',
                    'csrf_token' => csrf_hash()
                ]);
            }

            // B. Cek Password (Support Hash & Plain text manual)
            $passVerify = password_verify($password, $user['password']);
            if (!$passVerify && $user['password'] !== $password) {
                 return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Email atau password salah.',
                    'csrf_token' => csrf_hash()
                ]);
            }

            // C. CEK STATUS (Sistem Approval)
            // User hanya bisa login jika status = 'active' (atau 'approved' tergantung DB-mu)
            // Kita anggap DB menggunakan 'active' sesuai instruksi sebelumnya.
            $status = $user['status'] ?? 'pending';
            
            if ($status === 'pending') {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Akun Anda masih pending. Silakan hubungi Admin untuk persetujuan.',
                    'csrf_token' => csrf_hash()
                ]);
            }
            
            if ($status !== 'active' && $status !== 'approved') {
                 return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Akun Anda dinonaktifkan.',
                    'csrf_token' => csrf_hash()
                ]);
            }

            // D. Login Berhasil -> Set Session
            session()->set([
                'user_id'      => $user['id'],
                'nama_lengkap' => $user['nama_lengkap'] ?? $user['username'] ?? 'Admin',
                'email'        => $user['email'],
                'isLoggedIn'   => true, // Kunci AuthFilter
            ]);

            // Return JSON Sukses (Agar auth.js me-redirect)
            return $this->response->setJSON([
                'success'    => true,
                'message'    => 'Login berhasil.',
                'redirect'   => '/admin/dashboard', // Redirect ke admin panel
                'csrf_token' => csrf_hash()
            ]);

        } catch (\Throwable $th) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Terjadi kesalahan server: ' . $th->getMessage(),
                'csrf_token' => csrf_hash()
            ]);
        }
    }

    // =========================================================================
    // REGISTER (STATUS PENDING)
    // =========================================================================
    public function register()
    {
        if ($this->request->getMethod() === 'POST') {
            
            // Validasi Input
            if (!$this->validate([
                'nama_lengkap' => 'required',
                'email'        => 'required|valid_email|is_unique[users.email]',
                'password'     => 'required|min_length(6)'
            ])) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Validasi gagal.',
                    'errors'  => $this->validator->getErrors(),
                    'csrf_token' => csrf_hash()
                ]);
            }

            try {
                $userModel = new UserModel();

                $userData = [
                    'nama_lengkap' => $this->request->getPost('nama_lengkap'),
                    'email'        => $this->request->getPost('email'),
                    'password'     => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
                    'status'       => 'pending', // WAJIB PENDING AGAR BUTUH APPROVAL
                    // 'role_id'   => 1 // Bisa diset default admin atau dikosongkan
                ];

                $userModel->insert($userData);

                return $this->response->setJSON([
                    'success'  => true,
                    'message'  => 'Pendaftaran berhasil. Silahkan menunggu persetujuan Admin.',
                    'redirect' => '/', // Balik ke halaman login
                    'csrf_token' => csrf_hash()
                ]);

            } catch (\Throwable $th) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Pendaftaran gagal.',
                    'csrf_token' => csrf_hash()
                ]);
            }
        }

        return view('app/auth/register');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
    
    // Fitur Forgot Password dibiarkan standar (tidak diubah drastis)
    public function forgotPassword() { return view('app/auth/forgot-password'); }
    public function sendResetLink() { 
        // Biarkan kosong atau copas logika lama jika butuh, 
        // untuk login/dashboard ini tidak kritikal.
        return $this->response->setJSON(['success'=>false, 'message'=>'Fitur belum aktif', 'csrf_token' => csrf_hash()]); 
    }
    public function resetPassword($token) { return redirect()->to('/'); }
    public function attemptReset() { return redirect()->to('/'); }
}