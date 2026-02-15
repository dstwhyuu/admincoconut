<?php

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Model\Traits\SoftDeletes; // PENTING: Panggil Trait SoftDeletes

class CategoryModel extends Model
{
    use SoftDeletes; // Gunakan fitur Soft Delete

    protected $table            = 'categories';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    
    // Aktifkan Soft Deletes
    protected $useSoftDeletes   = true; 
    
    // Tentukan kolom yang boleh diisi (Pastikan ada 'deleted_at')
    protected $allowedFields    = ['category_name', 'deleted_at'];

    // Konfigurasi Tanggal
    protected $useTimestamps = false; // Ubah ke true jika tabel Anda punya created_at/updated_at
    protected $deletedField  = 'deleted_at'; // Nama kolom penanda sampah
}