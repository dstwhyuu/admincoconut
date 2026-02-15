<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
// Pastikan Anda punya model untuk detail item order, misal OrderItemModel
// Jika belum ada, query produk akan kita simulasikan atau join manual
use App\Models\OrderItemModel; 

class ReportController extends BaseController
{
    protected $orderModel;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
    }

    public function index()
    {
        return view('app/admin/reports');
    }

    // API Data untuk Grafik & Tabel
    public function data()
    {
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate   = $this->request->getGet('end_date') ?? date('Y-m-d');

        // 1. FILTER DASAR (Hanya Order Valid, Tidak Batal)
        // (Logika filter diterapkan di setiap query di bawah)

        // 2. SUMMARY CARDS
        // Total Omset (Gross)
        $this->orderModel->resetQuery(); // Reset query builder
        $totalOmset = $this->orderModel
            ->selectSum('total_tagihan')
            ->where('DATE(tgl_order) >=', $startDate)
            ->where('DATE(tgl_order) <=', $endDate)
            ->where('status_order !=', 'batal')
            ->first()['total_tagihan'] ?? 0;

        // Total Transaksi
        $this->orderModel->resetQuery();
        $totalOrder = $this->orderModel
            ->where('DATE(tgl_order) >=', $startDate)
            ->where('DATE(tgl_order) <=', $endDate)
            ->where('status_order !=', 'batal')
            ->countAllResults();

        // Piutang (Unpaid) - Order selain 'lunas' dan tidak 'batal'
        // Menggunakan status_bayar != 'lunas'
        $this->orderModel->resetQuery();
        $totalPiutang = $this->orderModel
            ->selectSum('total_tagihan')
            ->where('DATE(tgl_order) >=', $startDate)
            ->where('DATE(tgl_order) <=', $endDate)
            ->where('status_order !=', 'batal')
            ->where('status_bayar !=', 'lunas') 
            ->first()['total_tagihan'] ?? 0;

        // Uang Masuk (Estimasi Kasar: Omset - Piutang)
        $totalCashIn = $totalOmset - $totalPiutang;


        // 3. GRAFIK HARIAN (Line Chart: Omset & Profit)
        $db = \Config\Database::connect();
        
        $dailyData = $db->table('order_items')
            ->select('DATE(orders.tgl_order) as date')
            // Hitung Omset (Total Subtotal dari order_items)
            ->selectSum('order_items.subtotal', 'revenue')
            // Hitung Profit: Subtotal - (Qty x Modal Supplier)
            ->select('SUM(order_items.subtotal - (order_items.qty * products.harga_beli_supplier)) as profit', false)
            ->join('orders', 'orders.id = order_items.order_id')
            ->join('products', 'products.id_product = order_items.product_id')
            ->where('orders.status_order !=', 'batal')
            ->where('DATE(orders.tgl_order) >=', $startDate)
            ->where('DATE(orders.tgl_order) <=', $endDate)
            ->groupBy('DATE(orders.tgl_order)')
            ->orderBy('date', 'ASC')
            ->get()->getResultArray();

        $dailyChart = [];
        foreach ($dailyData as $d) {
            $dailyChart[] = [
                'date' => $d['date'],
                'revenue' => (float)$d['revenue'],
                'profit'  => (float)$d['profit'] // Data Profit ditambahkan
            ];
        }

            $db = \Config\Database::connect();
        $totalProfit = $db->table('order_items')
            ->selectSum('order_items.subtotal - (order_items.qty * products.harga_beli_supplier)', 'profit') // Rumus Profit
            ->join('orders', 'orders.id = order_items.order_id')
            ->join('products', 'products.id_product = order_items.product_id')
            ->where('orders.status_order !=', 'batal')
            ->where('DATE(orders.tgl_order) >=', $startDate)
            ->where('DATE(orders.tgl_order) <=', $endDate)
            ->get()->getRow()->profit ?? 0;

        // 4. TOP CLIENTS
        $this->orderModel->resetQuery();
        $topClients = $this->orderModel
            ->select('clients.business_name, clients.name as pic_name, COUNT(orders.id) as total_trx, SUM(orders.total_tagihan) as total_spend')
            ->join('clients', 'clients.id_client = orders.client_id') 
            ->where('DATE(orders.tgl_order) >=', $startDate)
            ->where('DATE(orders.tgl_order) <=', $endDate)
            ->where('orders.status_order !=', 'batal')
            ->groupBy('clients.id_client') 
            ->orderBy('total_spend', 'DESC')
            ->limit(5)
            ->findAll();

        // 5. PIUTANG LIST (Unpaid)
        $this->orderModel->resetQuery();
        $unpaidOrders = $this->orderModel
            ->select('orders.no_order, clients.business_name, orders.tgl_order, orders.total_tagihan, orders.status_bayar')
            ->join('clients', 'clients.id_client = orders.client_id') 
            ->where('DATE(orders.tgl_order) >=', $startDate)
            ->where('DATE(orders.tgl_order) <=', $endDate)
            ->where('orders.status_order !=', 'batal')
            ->where('orders.status_bayar !=', 'lunas')
            ->orderBy('orders.total_tagihan', 'DESC')
            ->limit(10)
            ->findAll();

        // 6. TOP PRODUCTS & CHART KATEGORI (Menggunakan Query Builder DB)
        $db = \Config\Database::connect();
        $topProducts = [];
        $categoryData = []; // Variabel baru untuk chart kategori
        
        if ($db->tableExists('order_items')) {
            // A. TOP PRODUCTS
            $topProducts = $db->table('order_items')
                ->select('products.nama_product as product_name, SUM(order_items.qty) as qty, SUM(order_items.subtotal) as revenue')
                ->join('orders', 'orders.id = order_items.order_id')
                ->join('products', 'products.id_product = order_items.product_id') 
                ->where('orders.status_order !=', 'batal')
                ->where('DATE(orders.tgl_order) >=', $startDate)
                ->where('DATE(orders.tgl_order) <=', $endDate)
                ->groupBy('products.nama_product') 
                ->orderBy('qty', 'DESC')
                ->limit(5)
                ->get()->getResultArray();

            // B. KONTRIBUSI KATEGORI (Fitur Baru)
            // Query: Join order_items -> products -> categories -> orders
            $categoryData = $db->table('order_items')
                ->select('categories.category_name, SUM(order_items.subtotal) as total_sales')
                ->join('products', 'products.id_product = order_items.product_id')
                // Join ke tabel categories (products.category_id = categories.id)
                ->join('categories', 'categories.id = products.category_id', 'left') 
                ->join('orders', 'orders.id = order_items.order_id')
                ->where('orders.status_order !=', 'batal')
                ->where('DATE(orders.tgl_order) >=', $startDate)
                ->where('DATE(orders.tgl_order) <=', $endDate)
                ->groupBy('categories.category_name')
                ->orderBy('total_sales', 'DESC')
                ->get()->getResultArray();
        }

        return $this->response->setJSON([
            'summary' => [
                'omset' => (float)$totalOmset,
                'profit'  => (float)$totalProfit,
                'cash_in' => (float)$totalCashIn,
                'piutang' => (float)$totalPiutang,
                'total_trx' => (int)$totalOrder
            ],
            'charts' => [
                'daily' => $dailyChart,
                'categories' => $categoryData, // Data baru untuk Doughnut Chart
            ],
            'tables' => [
                'top_clients' => $topClients,
                'top_products' => $topProducts,
                'unpaid_list' => $unpaidOrders
            ]
        ]);
    }

    // Placeholder untuk fitur Export
    public function export()
    {
        $type = $this->request->getGet('type'); 
        $start = $this->request->getGet('start');
        $end = $this->request->getGet('end');

        return $this->response->setJSON([
            'status' => 'info',
            'message' => "Fitur Export $type ($start s/d $end) akan diimplementasikan segera!"
        ]);
    }
}