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
                'password'     => 'required|min_length[6]'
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
    
   // =========================================================================
    // LUPA PASSWORD & RESET PASSWORD
    // =========================================================================
    public function forgotPassword() 
    { 
        return view('app/auth/forgot-password'); 
    }

    public function sendResetLink() 
    { 
        $email = $this->request->getPost('email');
        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->first();

        if (!$user) {
            // Tetap return success agar tidak ada celah keamanan (orang menebak email)
            return $this->response->setJSON(['success' => true, 'message' => 'Jika email terdaftar, link reset telah dikirim.', 'csrf_token' => csrf_hash()]);
        }

        // Buat token acak
        $token = bin2hex(random_bytes(32));
        $resetModel = new PasswordResetModel();
        
        // Hapus token lama si user jika ada, lalu insert yang baru
        $resetModel->where('email', $email)->delete();
        $resetModel->insert([
            'email' => $email, 
            'token' => $token, 
            'created_at' => date('Y-m-d H:i:s')
        ]);

        $resetLink = base_url('reset-password/' . $token);

        // --- PROSES KIRIM EMAIL ---
        $emailService = \Config\Services::email();
        $emailService->setTo($email);
        $emailService->setSubject('Reset Password - Bali Coconut Art');
        
        // Wajib set mailtype ke HTML
        $emailService->setMailType('html'); 
        
        // Panggil template email yang baru dibuat, sambil mengirimkan $nama dan $link
        $emailView = view('email/reset_password', [
            'nama' => $user['nama_lengkap'] ?? 'Pengguna', // Ambil nama dari database
            'link' => $resetLink
        ]);
        
        $emailService->setMessage($emailView);
        
        if ($emailService->send()) {
            return $this->response->setJSON(['success' => true, 'message' => 'Link reset password telah dikirim ke email Anda.', 'csrf_token' => csrf_hash()]);
        } else {
            // JALUR PINTAS LOCALHOST (Tetap dipertahankan agar bisa testing tanpa setting SMTP)
            return $this->response->setJSON([
                'success' => true, 
                'message' => 'Pesan Developer: SMTP belum disetting. Silakan copy link ini untuk testing: ' . $resetLink, 
                'csrf_token' => csrf_hash()
            ]);
        }
    }

    // 1. Fungsi menampilkan halaman form reset (Metode GET)
    public function resetPassword($token = null) 
    { 
        $resetModel = new PasswordResetModel();

        if (!$token) return redirect()->to('/lupa-password');
        
        $resetData = $resetModel->where('token', $token)->first();
        if (!$resetData) {
            return redirect()->to('/lupa-password')->with('error', 'Token reset password tidak valid atau sudah kadaluarsa.');
        }

        return view('app/auth/reset-password', ['token' => $token]);
    }

    // 2. Fungsi memproses penggantian password (Metode POST yang dicari oleh sistemmu)
    public function attemptReset() 
    { 
        $resetModel = new PasswordResetModel();
        
        $postToken = $this->request->getPost('token');
        $password = $this->request->getPost('password');
        $passwordConfirm = $this->request->getPost('password_confirmation');

        if (strlen($password) < 8 || $password !== $passwordConfirm) {
             return $this->response->setJSON(['success' => false, 'message' => 'Password tidak cocok atau kurang dari 8 karakter.', 'csrf_token' => csrf_hash()]);
        }

        $resetData = $resetModel->where('token', $postToken)->first();
        if (!$resetData) {
            return $this->response->setJSON(['success' => false, 'message' => 'Token tidak valid atau sudah kadaluarsa.', 'csrf_token' => csrf_hash()]);
        }

        // Update Password di tabel User
        $userModel = new UserModel();
        $userModel->where('email', $resetData['email'])
                  ->set(['password' => password_hash($password, PASSWORD_BCRYPT)])
                  ->update();

        // Hapus token di database agar tidak bisa dipakai ulang
        $resetModel->where('email', $resetData['email'])->delete();

        return $this->response->setJSON([
            'success' => true, 
            'message' => 'Password berhasil diubah. Anda akan diarahkan ke halaman login...', 
            'redirect' => '/', 
            'csrf_token' => csrf_hash()
        ]);
    }
}