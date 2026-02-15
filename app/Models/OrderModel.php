<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    
    // TIDAK ADA LAGI 'shipping_fee' DISINI
    protected $allowedFields = [
        'no_order', 'client_id', 'order_type', 'tgl_order',
        'event_time_start', 'event_time_end', 
        'status_order', 'total_tagihan', 'jumlah_uang_muka', 
        'status_bayar', 'catatan', 'deleted_at' // <--- Pastikan status_order & status_bayar ada disini!
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // GENERATOR NOMOR ORDER OTOMATIS (RESET HARIAN)
    public function generateOrderNumber()
    {
        // 1. Ambil tanggal hari ini (Format: YYMMDD -> 260209)
        $dateCode = date('ymd'); 
        
        // 2. Buat Prefix: INV/260209/
        $prefix = "INV/$dateCode/";

        // 3. Cari order terakhir di database yang punya prefix HARI INI
        // Kita gunakan 'no_order' sesuai dengan kolom di database kamu
        $lastOrder = $this->like('no_order', $prefix, 'after')
                          ->orderBy('id', 'DESC')
                          ->first();

        if ($lastOrder) {
            // 4. Jika ada, ambil 4 digit terakhir
            // Contoh: INV/260209/0005 -> ambil "0005" -> jadi integer 5
            $lastSequence = (int) substr($lastOrder['no_order'], -4);
            
            // Tambah 1
            $nextSequence = $lastSequence + 1;
        } else {
            // 5. Jika belum ada order hari ini, mulai dari 1
            $nextSequence = 1;
        }

        // 6. Gabungkan & Format jadi 4 digit (0001, 0002, dst)
        return $prefix . sprintf('%04d', $nextSequence);
    }
}