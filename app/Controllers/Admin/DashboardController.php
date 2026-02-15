<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\ClientModel;
use App\Models\ProductModel;

class DashboardController extends BaseController
{
    protected $orderModel;
    protected $clientModel;
    protected $productModel;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
        $this->clientModel = new ClientModel();
        $this->productModel = new ProductModel();
    }

    public function index()
    {
        // 1. Ambil Statistik Ringkas
        $totalOrder = $this->orderModel->countAllResults();
        
        // Hitung Omzet (Pakai kolom 'total_tagihan', BUKAN 'grand_total')
        $omzet = $this->orderModel
            ->selectSum('total_tagihan') // <--- INI KUNCI PERBAIKANNYA
            ->first()['total_tagihan'] ?? 0;

        // Hitung Piutang (Yang belum lunas)
        $piutang = $this->orderModel
            ->where('status_bayar !=', 'lunas')
            ->selectSum('total_tagihan')
            ->first()['total_tagihan'] ?? 0;
            // Catatan: Jika mau lebih detail dikurangi DP, logicnya bisa ditambah nanti.

        // Ambil 5 Order Terbaru (Pakai kolom 'id', BUKAN 'id_order')
        $recentOrders = $this->orderModel
            ->select('orders.*, clients.business_name')
            ->join('clients', 'clients.id_client = orders.client_id')
            ->orderBy('orders.id', 'DESC') // <--- UPDATE INI JUGA
            ->limit(5)
            ->findAll();

        $data = [
            'title' => 'Dashboard',
            'stats' => [
                'total_order' => $totalOrder,
                'omzet' => $omzet,
                'piutang' => $piutang,
                'total_client' => $this->clientModel->countAllResults(),
            ],
            'recent_orders' => $recentOrders
        ];

        return view('app/admin/dashboard', $data);
    }
}