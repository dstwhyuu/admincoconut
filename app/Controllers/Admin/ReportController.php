<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\OrderItemModel; 
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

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

        $db = \Config\Database::connect();

        // =========================================================================
        // 1. SUMMARY CARDS & BASIC STATS
        // =========================================================================
        
        // A. Total Omset
        $totalOmset = $this->orderModel
            ->selectSum('total_tagihan')
            ->where('DATE(tgl_order) >=', $startDate)
            ->where('DATE(tgl_order) <=', $endDate)
            ->where('status_order !=', 'batal')
            ->first()['total_tagihan'] ?? 0;

        // B. Uang Masuk (Cash In)
        $queryCash = $db->table('orders')
            ->select("SUM(CASE WHEN status_bayar = 'lunas' THEN total_tagihan WHEN status_bayar = 'dp' THEN COALESCE(jumlah_uang_muka, 0) ELSE 0 END) as total_masuk")
            ->where('DATE(tgl_order) >=', $startDate)
            ->where('DATE(tgl_order) <=', $endDate)
            ->where('status_order !=', 'batal')
            ->get();
        $totalCashIn = $queryCash->getRow()->total_masuk ?? 0;

        // C. Piutang
        $queryPiutang = $db->table('orders')
            ->select('SUM(total_tagihan - COALESCE(jumlah_uang_muka, 0)) as sisa_tagihan') 
            ->where('DATE(tgl_order) >=', $startDate)
            ->where('DATE(tgl_order) <=', $endDate)
            ->where('status_order !=', 'batal')
            ->where('status_bayar !=', 'lunas')
            ->get();
        $totalPiutang = $queryPiutang->getRow()->sisa_tagihan ?? 0;

        // D. Total Transaksi
        $totalOrder = $this->orderModel
            ->where('DATE(tgl_order) >=', $startDate)
            ->where('DATE(tgl_order) <=', $endDate)
            ->where('status_order !=', 'batal')
            ->countAllResults();

        // E. Total Profit Global
        $totalProfit = $db->table('order_items')
            ->selectSum('order_items.subtotal - (order_items.qty * products.harga_beli_supplier)', 'profit')
            ->join('orders', 'orders.id = order_items.order_id')
            ->join('products', 'products.id_product = order_items.product_id')
            ->where('orders.status_order !=', 'batal')
            ->where('DATE(orders.tgl_order) >=', $startDate)
            ->where('DATE(orders.tgl_order) <=', $endDate)
            ->get()->getRow()->profit ?? 0;


        // =========================================================================
        // 2. GRAFIK & ANALISIS PRODUK
        // =========================================================================

        // A. Grafik Harian (Daily Trend)
        $dailyData = $db->table('order_items')
            ->select('DATE(orders.tgl_order) as date')
            ->selectSum('order_items.subtotal', 'revenue')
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
                'profit'  => (float)$d['profit']
            ];
        }

        // B. Data Kategori, Profit per Kategori, & Trend Tipe Order
        $categoryData = []; 
        $profitByCategory = [];
        $profitTrendByType = []; // Variabel ini yang kemarin hilang
        $productPerformance = [];
        
        if ($db->tableExists('order_items')) {
            // 1. Kontribusi Tipe Pelanggan (Pie Chart)
            $clientTypeStats = $db->table('orders')
                ->select('client_types.type_name, SUM(orders.total_tagihan) as total_omset')
                ->join('clients', 'clients.id_client = orders.client_id', 'left')
                ->join('client_types', 'client_types.id = clients.client_type_id', 'left')
                ->where('orders.status_order !=', 'batal')
                ->where('DATE(orders.tgl_order) >=', $startDate)
                ->where('DATE(orders.tgl_order) <=', $endDate)
                ->groupBy('clients.client_type_id')
                ->orderBy('total_omset', 'DESC')
                ->get()->getResultArray();

            // 2. Analisa Profit per Kategori
            $profitByCategory = $db->table('order_items')
                ->select('categories.category_name')
                ->selectSum('order_items.subtotal', 'omset')
                ->select('SUM((order_items.harga_satuan - products.harga_beli_supplier) * order_items.qty) as total_profit', false)
                ->join('products', 'products.id_product = order_items.product_id')
                ->join('categories', 'categories.id = products.category_id', 'left') 
                ->join('orders', 'orders.id = order_items.order_id')
                ->where('orders.status_order !=', 'batal')
                ->where('DATE(orders.tgl_order) >=', $startDate)
                ->where('DATE(orders.tgl_order) <=', $endDate)
                ->groupBy('categories.category_name')
                ->orderBy('total_profit', 'DESC')
                ->get()->getResultArray();

            // 3. Profit Trend per Tipe Order (Event vs Regular) - [DIPULIHKAN]
            $profitTrendByType = $db->table('order_items')
                ->select('DATE(orders.tgl_order) as date, orders.order_type')
                ->select('SUM((order_items.harga_satuan - products.harga_beli_supplier) * order_items.qty) as total_profit', false)
                ->join('orders', 'orders.id = order_items.order_id')
                ->join('products', 'products.id_product = order_items.product_id')
                ->where('orders.status_order !=', 'batal')
                ->where('DATE(orders.tgl_order) >=', $startDate)
                ->where('DATE(orders.tgl_order) <=', $endDate)
                ->groupBy('DATE(orders.tgl_order), orders.order_type')
                ->orderBy('date', 'ASC')
                ->get()->getResultArray();
                
            // 4. Tabel Performa Produk
            $productPerformance = $db->table('order_items')
                ->select('products.nama_product')
                ->selectSum('order_items.qty', 'terjual')
                ->selectSum('order_items.subtotal', 'omset')
                ->select('SUM((order_items.harga_satuan - products.harga_beli_supplier) * order_items.qty) as profit', false)
                ->join('products', 'products.id_product = order_items.product_id')
                ->join('orders', 'orders.id = order_items.order_id')
                ->where('orders.status_order !=', 'batal')
                ->where('DATE(orders.tgl_order) >=', $startDate)
                ->where('DATE(orders.tgl_order) <=', $endDate)
                ->groupBy('products.id_product')
                ->orderBy('profit', 'DESC')
                ->get()->getResultArray();
        }


        // =========================================================================
        // 3. CRM / ANALISIS PELANGGAN (TAB 3)
        // =========================================================================

        // A. Top 10 Pelanggan (Spending)
        $this->orderModel->resetQuery();
        $topCustomers = $this->orderModel
            ->select("COALESCE(NULLIF(clients.business_name, ''), clients.name) as customer_name, clients.name as pic_name, COUNT(orders.id) as total_trx, SUM(orders.total_tagihan) as total_spent, MAX(orders.tgl_order) as last_order")            
            ->join('clients', 'clients.id_client = orders.client_id')
            ->where('DATE(orders.tgl_order) >=', $startDate)
            ->where('DATE(orders.tgl_order) <=', $endDate)
            ->where('orders.status_order !=', 'batal')
            ->groupBy('clients.id_client')
            ->orderBy('total_spent', 'DESC')
            ->limit(10)
            ->findAll();

        // B. Pelanggan Hilang (Churn)
        $thirtyDaysAgo = date('Y-m-d', strtotime('-30 days'));
        
        $lostCustomers = $db->table('orders')
            ->select("COALESCE(NULLIF(clients.business_name, ''), clients.name) as customer_name, MAX(orders.tgl_order) as last_order, SUM(orders.total_tagihan) as total_spent")           
            ->join('clients', 'clients.id_client = orders.client_id')
            ->where('orders.status_order !=', 'batal')
            ->groupBy('clients.id_client')
            ->having('MAX(orders.tgl_order) <', $thirtyDaysAgo)
            ->orderBy('total_spent', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        // =========================================================================
        // 4. RETURN RESPONSE JSON
        // =========================================================================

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
                'client_types' => $clientTypeStats,
                'profit_by_category' => $profitByCategory, 
                'profit_trend_type' => $profitTrendByType // SUDAH DIPERBAIKI (Tidak array kosong lagi)
            ],
            'tables' => [
                'top_customers' => $topCustomers,
                'lost_customers' => $lostCustomers,
                'product_performance' => $productPerformance
            ],
            'stats' => [
                'crm' => []
            ]
        ]);
    }

    // =========================================================================
    // FITUR EXPORT (VERSI FIX JOIN CLIENTS)
    // =========================================================================
    public function export()
    {
        $type = $this->request->getGet('type'); // 'pdf' atau 'excel'
        $start = $this->request->getGet('start') ?? date('Y-m-01');
        $end = $this->request->getGet('end') ?? date('Y-m-d');
        
        $db = \Config\Database::connect();

        // --- 1. AMBIL DATA DARI DATABASE ---
        
        // A. Ringkasan
        $omset = $db->table('orders')->selectSum('total_tagihan')
            ->where('DATE(tgl_order) >=', $start)->where('DATE(tgl_order) <=', $end)
            ->where('status_order !=', 'batal')->get()->getRow()->total_tagihan ?? 0;
            
        $trx = $db->table('orders')
            ->where('DATE(tgl_order) >=', $start)->where('DATE(tgl_order) <=', $end)
            ->where('status_order !=', 'batal')->countAllResults();

        $profit = 0;
        if ($db->tableExists('order_items')) {
            $profit = $db->table('order_items')
                ->selectSum('order_items.subtotal - (order_items.qty * products.harga_beli_supplier)', 'profit')
                ->join('orders', 'orders.id = order_items.order_id')
                ->join('products', 'products.id_product = order_items.product_id')
                ->where('orders.status_order !=', 'batal')
                ->where('DATE(orders.tgl_order) >=', $start)->where('DATE(orders.tgl_order) <=', $end)
                ->get()->getRow()->profit ?? 0;
        }

        // B. Data Produk
        $products = [];
        if ($db->tableExists('order_items')) {
            $products = $db->table('order_items')
                ->select('categories.category_name, products.nama_product')
                ->selectSum('order_items.qty', 'terjual')
                ->selectSum('order_items.subtotal', 'omset')
                ->select('SUM(order_items.qty * products.harga_beli_supplier) as modal', false)
                ->select('SUM((order_items.harga_satuan - products.harga_beli_supplier) * order_items.qty) as profit', false)
                ->join('products', 'products.id_product = order_items.product_id')
                ->join('categories', 'categories.id = products.category_id', 'left')
                ->join('orders', 'orders.id = order_items.order_id')
                ->where('orders.status_order !=', 'batal')
                ->where('DATE(orders.tgl_order) >=', $start)->where('DATE(orders.tgl_order) <=', $end)
                ->groupBy('products.id_product')
                ->orderBy('omset', 'DESC')
                ->get()->getResultArray();
        }

        // C. Data Pelanggan 
        $customers = $db->table('orders')
            ->select("COALESCE(NULLIF(clients.business_name, ''), clients.name) as customer_name, COUNT(orders.id) as total_trx, SUM(orders.total_tagihan) as total_spent, MAX(orders.tgl_order) as last_order")            
            ->join('clients', 'clients.id_client = orders.client_id') 
            ->where('orders.status_order !=', 'batal')
            ->where('DATE(orders.tgl_order) >=', $start)->where('DATE(orders.tgl_order) <=', $end)
            ->groupBy('clients.id_client')
            ->orderBy('total_spent', 'DESC')
            ->get()->getResultArray();

        // --- 2. JIKA PILIHANNYA PDF ---
        if ($type === 'pdf') {
            $data = [
                'start_date' => $start, 
                'end_date' => $end,
                'summary' => ['omset' => $omset, 'profit' => $profit, 'total_trx' => $trx],
                'products' => $products,
                'customers' => $customers
            ];

            $html = view('app/admin/report_pdf', $data);

            $options = new Options();
            $options->set('isRemoteEnabled', true);
            
            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            $dompdf->stream("Laporan_Bisnis_$start-$end.pdf", ["Attachment" => true]);
            exit;
        }

        // =========================================================================
        // 3. JIKA PILIHANNYA EXCEL (PRO VERSION)
        // =========================================================================
        if ($type === 'excel') {
            if (!class_exists(\PhpOffice\PhpSpreadsheet\Spreadsheet::class)) {
                return $this->response->setJSON(['status'=>'error', 'message'=>'Library belum terinstall.']);
            }

            // ==========================================
            // AMBIL DATA TRANSAKSI (Khusus untuk Excel)
            // ==========================================
            $transactions = $db->table('orders')
                // PERBAIKAN 1: Tambahkan 'orders.created_at' ke dalam select agar kita bisa mengambil jamnya
                ->select('orders.tgl_order, orders.created_at, orders.id, clients.business_name as customer_name, orders.order_type, orders.status_order, orders.status_bayar, orders.total_tagihan, orders.jumlah_uang_muka')
                ->join('clients', 'clients.id_client = orders.client_id', 'left')
                ->where('orders.status_order !=', 'batal')
                ->where('DATE(orders.tgl_order) >=', $start)->where('DATE(orders.tgl_order) <=', $end)
                ->orderBy('orders.tgl_order', 'ASC')
                ->get()->getResultArray();

            $spreadsheet = new Spreadsheet();
            $formatRupiah = 'Rp #,##0'; 

            // ==========================================
            // GLOBAL STYLE: SEMUA RATA TENGAH (CENTER)
            // ==========================================
            $spreadsheet->getDefaultStyle()->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $spreadsheet->getDefaultStyle()->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
            
            // Style Header Default (Untuk Sheet 2, 3, 4)
            $headerStyle = [
                'font' => ['bold' => true, 'color' => ['argb' => Color::COLOR_WHITE]],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF005580']], 
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
            ];

            // ==========================================
            // SHEET 2: TRANSAKSI (DATA MENTAH)
            // ==========================================
            $sheet2 = $spreadsheet->createSheet(1);
            $sheet2->setTitle('Transaksi');
            $sheet2->getTabColor()->setRGB('FF9900'); 
            
            $headers = ['No', 'Tanggal', 'Nama Pelanggan', 'Tipe Order', 'Status', 'Pembayaran', 'Tagihan', 'DP / Bayar', 'Sisa Tagihan'];
            $col = 'A'; foreach($headers as $h) { $sheet2->setCellValue($col.'1', $h); $col++; }
            $sheet2->getStyle('A1:I1')->applyFromArray($headerStyle);
            
            $row = 2; $no = 1;
            foreach ($transactions as $t) {
                $sheet2->setCellValue('A'.$row, $no++);
                
                // PERBAIKAN 2: Gunakan created_at untuk Jam. (Jika data lama created_at nya kosong, fallback ke tgl_order 00:00)
                $waktuTransaksi = !empty($t['created_at']) ? $t['created_at'] : $t['tgl_order'] . ' 00:00:00';
                $sheet2->setCellValue('B'.$row, date('d/m/Y H:i', strtotime($waktuTransaksi)));
                
                $sheet2->setCellValue('C'.$row, $t['customer_name'] ?? 'Umum');
                
                // PERBAIKAN 3: Jika tipe datanya 'event' cetak EVENT, selain itu (termasuk supply atau kosong) cetak REGULER
                $tipe = strtolower($t['order_type']);
                $cetakTipe = ($tipe == 'event') ? 'EVENT' : 'REGULER';
                $sheet2->setCellValue('D'.$row, $cetakTipe);
                
                $sheet2->setCellValue('E'.$row, strtoupper($t['status_order']));
                $sheet2->setCellValue('F'.$row, strtoupper($t['status_bayar']));
                $sheet2->setCellValue('G'.$row, $t['total_tagihan']);
                $sheet2->setCellValue('H'.$row, $t['jumlah_uang_muka']);
                $sheet2->setCellValue('I'.$row, "=G{$row}-H{$row}");
                $row++;
            }
                
                $lastRowTrx = $row - 1;
                $sheet2->setCellValue('F'.$row, 'TOTAL:')->getStyle('F'.$row)->getFont()->setBold(true);
                $sheet2->setCellValue('G'.$row, "=SUM(G2:G{$lastRowTrx})"); 
                $sheet2->setCellValue('H'.$row, "=SUM(H2:H{$lastRowTrx})"); 
                $sheet2->setCellValue('I'.$row, "=SUM(I2:I{$lastRowTrx})"); 
                $sheet2->getStyle("A{$row}:I{$row}")->getFont()->setBold(true);
                $sheet2->getStyle("A{$row}:I{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF2F2F2');
                
                $sheet2->getStyle("G2:I{$row}")->getNumberFormat()->setFormatCode($formatRupiah);
                foreach(range('A','I') as $columnID) { $sheet2->getColumnDimension($columnID)->setAutoSize(true); }
                $sheet2->setAutoFilter('A1:I1'); 
                $sheet2->freezePane('A2'); 
    
    
                // ==========================================
                // SHEET 3: PRODUK
                // ==========================================
                $sheet3 = $spreadsheet->createSheet(2);
                $sheet3->setTitle('Produk');
                $sheet3->getTabColor()->setRGB('00B050'); 
                
                $headers = ['No', 'Kategori', 'Nama Produk', 'Terjual', 'Modal (HPP)', 'Omset', 'Profit'];
                $col = 'A'; foreach($headers as $h) { $sheet3->setCellValue($col.'1', $h); $col++; }
                $sheet3->getStyle('A1:G1')->applyFromArray($headerStyle);
                
                $row = 2; $no = 1;
                foreach ($products as $p) {
                    $sheet3->setCellValue('A'.$row, $no++);
                    $sheet3->setCellValue('B'.$row, $p['category_name'] ?? 'Lainnya');
                    $sheet3->setCellValue('C'.$row, $p['nama_product']);
                    $sheet3->setCellValue('D'.$row, $p['terjual']);
                    $sheet3->setCellValue('E'.$row, $p['modal']);
                    $sheet3->setCellValue('F'.$row, $p['omset']);
                    $sheet3->setCellValue('G'.$row, "=F{$row}-E{$row}");
                    $row++;
                }
    
                $lastRowPrd = $row - 1;
                $sheet3->setCellValue('C'.$row, 'TOTAL:')->getStyle('C'.$row)->getFont()->setBold(true);
                $sheet3->setCellValue('D'.$row, "=SUM(D2:D{$lastRowPrd})");
                $sheet3->setCellValue('E'.$row, "=SUM(E2:E{$lastRowPrd})");
                $sheet3->setCellValue('F'.$row, "=SUM(F2:F{$lastRowPrd})");
                $sheet3->setCellValue('G'.$row, "=SUM(G2:G{$lastRowPrd})");
                $sheet3->getStyle("A{$row}:G{$row}")->getFont()->setBold(true);
                $sheet3->getStyle("A{$row}:G{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF2F2F2');
    
                $sheet3->getStyle("E2:G{$row}")->getNumberFormat()->setFormatCode($formatRupiah);
                foreach(range('A','G') as $columnID) { $sheet3->getColumnDimension($columnID)->setAutoSize(true); }
                $sheet3->setAutoFilter('A1:G1');
                $sheet3->freezePane('A2');
    
    
                // ==========================================
                // SHEET 4: PELANGGAN
                // ==========================================
                $sheet4 = $spreadsheet->createSheet(3);
                $sheet4->setTitle('Pelanggan');
                $sheet4->getTabColor()->setRGB('0070C0'); 
                
                $headers = ['No', 'Nama Pelanggan', 'Jml. Transaksi', 'Total Belanja', 'Rata-rata Belanja', 'Terakhir Datang'];
                $col = 'A'; foreach($headers as $h) { $sheet4->setCellValue($col.'1', $h); $col++; }
                $sheet4->getStyle('A1:F1')->applyFromArray($headerStyle);
    
                $row = 2; $no = 1;
                foreach ($customers as $c) {
                    $sheet4->setCellValue('A'.$row, $no++);
                    $sheet4->setCellValue('B'.$row, $c['customer_name']);
                    $sheet4->setCellValue('C'.$row, $c['total_trx']);
                    $sheet4->setCellValue('D'.$row, $c['total_spent']);
                    $sheet4->setCellValue('E'.$row, "=IF(C{$row}>0, D{$row}/C{$row}, 0)");
                    $sheet4->setCellValue('F'.$row, date('d/m/Y', strtotime($c['last_order'])));
                    $row++;
                }
                
                $lastRowCust = $row - 1;
                $sheet4->setCellValue('B'.$row, 'TOTAL:')->getStyle('B'.$row)->getFont()->setBold(true);
                $sheet4->setCellValue('C'.$row, "=SUM(C2:C{$lastRowCust})");
                $sheet4->setCellValue('D'.$row, "=SUM(D2:D{$lastRowCust})");
                $sheet4->getStyle("A{$row}:F{$row}")->getFont()->setBold(true);
                $sheet4->getStyle("A{$row}:F{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF2F2F2');
    
                $sheet4->getStyle("D2:E{$row}")->getNumberFormat()->setFormatCode($formatRupiah);
                foreach(range('A','F') as $columnID) { $sheet4->getColumnDimension($columnID)->setAutoSize(true); }
                $sheet4->setAutoFilter('A1:F1');
                $sheet4->freezePane('A2');
    
    
               // ==========================================
            // SHEET 1: EXECUTIVE SUMMARY (FIXED & CENTERED)
            // ==========================================
            $spreadsheet->setActiveSheetIndex(0);
            $sheet1 = $spreadsheet->getActiveSheet();
            $sheet1->setTitle('Ringkasan');
            $sheet1->getTabColor()->setRGB('FF0000'); 

            // Simpan posisi baris TOTAL dari sheet sebelumnya agar tidak ngawur
            $totRowTrx = $lastRowTrx + 1;
            $totRowPrd = $lastRowPrd + 1;
            $jumlahTransaksi = count($transactions);

            // Kop Surat (Digeser ke kolom D & E agar berada di tengah layar)
            $sheet1->setCellValue('D3', 'BALI COCONUT ART')->mergeCells('D3:E3');
            $sheet1->getStyle('D3')->getFont()->setBold(true)->setSize(16);
            $sheet1->getStyle('D3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            
            $sheet1->setCellValue('D4', 'Laporan Kinerja Bisnis (Executive Summary)')->mergeCells('D4:E4');
            $sheet1->getStyle('D4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            
            $sheet1->setCellValue('D5', "Periode: " . date('d M Y', strtotime($start)) . " - " . date('d M Y', strtotime($end)))->mergeCells('D5:E5');
            $sheet1->getStyle('D5')->getFont()->setItalic(true);
            $sheet1->getStyle('D5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            
            // Header Tabel Ringkasan
            $sheet1->setCellValue('D7', 'DESKRIPSI KEUANGAN');
            $sheet1->setCellValue('E7', 'TOTAL / NOMINAL');
            $sheet1->getStyle('D7:E7')->getFont()->setBold(true);
            $sheet1->getStyle('D7:E7')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF0F0F0'); // Abu-abu muda
            $sheet1->getStyle('D7:E7')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            $sheet1->getStyle('D7:E7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Isi Data (Rumus sudah diperbaiki dan akurat 100%)
            $sheet1->setCellValue('D8', 'Total Transaksi');
            $sheet1->setCellValue('E8', $jumlahTransaksi . ' Transaksi'); // Fix tulisan DP
            $sheet1->getStyle('E8')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $sheet1->setCellValue('D9', 'Total Omset (Kotor)');
            $sheet1->setCellValue('E9', "=Transaksi!G{$totRowTrx}"); 
            
            $sheet1->setCellValue('D10', 'Uang Muka (Masuk)');
            $sheet1->setCellValue('E10', "=Transaksi!H{$totRowTrx}"); 
            
            $sheet1->setCellValue('D11', 'Piutang (Belum Lunas)');
            $sheet1->setCellValue('E11', "=Transaksi!I{$totRowTrx}"); 

            $sheet1->setCellValue('D12', 'Total Modal (HPP)');
            $sheet1->setCellValue('E12', "=Produk!E{$totRowPrd}"); 
            
            $sheet1->setCellValue('D13', 'PROFIT BERSIH');
            $sheet1->setCellValue('E13', "=Produk!G{$totRowPrd}"); 

            // Style Borders & Alignment untuk seluruh isi tabel
            $sheet1->getStyle('D8:E13')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            $sheet1->getStyle('D8:E13')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            
            // Style Khusus Baris Profit (Highlight Lembut)
            $sheet1->getStyle('D13:E13')->getFont()->setBold(true);
            $sheet1->getStyle('D13:E13')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFE2EFDA'); // Hijau soft
            
            // Trik Meletakkan di Tengah: Set lebar kolom A, B, C sebagai pendorong
            $sheet1->getColumnDimension('A')->setWidth(15);
            $sheet1->getColumnDimension('B')->setWidth(15);
            $sheet1->getColumnDimension('C')->setWidth(15);
            $sheet1->getColumnDimension('D')->setWidth(35); // Kolom Label
            $sheet1->getColumnDimension('E')->setWidth(30); // Kolom Nominal
            
            // Format Rupiah khusus baris 9 sampai 13
            $sheet1->getStyle('E9:E13')->getNumberFormat()->setFormatCode($formatRupiah);
            
            // Matikan Gridlines Bawaan Excel agar background putih bersih
            $sheet1->setShowGridlines(false);
    
    
                // ==========================================
                // COMPILE & DOWNLOAD FILE
                // ==========================================
                $spreadsheet->setActiveSheetIndex(0); 
                $fileName = "Audit_Bisnis_" . date('Ymd', strtotime($start)) . ".xlsx";
                
                header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                header('Content-Disposition: attachment;filename="'.$fileName.'"');
                header('Cache-Control: max-age=0');
    
                $writer = new Xlsx($spreadsheet);
                $writer->setPreCalculateFormulas(true); 
                $writer->save('php://output');
                exit;
            }
    }
}