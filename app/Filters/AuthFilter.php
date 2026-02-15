<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Cek apakah user punya tiket 'isLoggedIn'
        if (!session()->get('isLoggedIn')) {
            // Jika akses via AJAX (fetch di auth.js), kirim JSON error
            if ($request->isAJAX()) {
                return response()->setJSON([
                    'success' => false, 
                    'message' => 'Sesi habis, silakan login kembali.',
                    'redirect' => '/'
                ]);
            }
            
            // Jika akses biasa, tendang ke halaman login
            return redirect()->to('/')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}