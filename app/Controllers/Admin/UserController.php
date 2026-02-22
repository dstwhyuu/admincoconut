<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController
{
    // 1. Mengambil data user yang masih pending (Untuk ditampilkan di Modal)
    public function getPending()
    {
        $userModel = new UserModel();
        // Ambil semua user dengan status 'pending', urutkan dari yang terbaru
        $pendingUsers = $userModel->where('status', 'pending')
                                  ->orderBy('created_at', 'DESC')
                                  ->findAll();

        return $this->response->setJSON([
            'success' => true,
            'data'    => $pendingUsers
        ]);
    }

    // 2. Menyetujui Akun (Ubah status jadi 'active')
    public function approve($id)
    {
        $userModel = new UserModel();
        
        $userModel->update($id, ['status' => 'active']);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Akun berhasil disetujui dan sekarang bisa login.',
            'csrf_token' => csrf_hash()
        ]);
    }

    // 3. Menolak Akun (Hapus data pendaftaran)
    public function reject($id)
    {
        $userModel = new UserModel();
        
        // Langsung hapus datanya agar tidak nyampah di database
        $userModel->delete($id);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Pendaftaran akun ditolak dan data dihapus.',
            'csrf_token' => csrf_hash()
        ]);
    }
}