<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\ClientModel;
use App\Models\ProductModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class OrderController extends BaseController
{
    protected $orderModel;
    protected $orderItemModel;
    protected $clientModel;
    protected $productModel;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
        $this->orderItemModel = new OrderItemModel();
        $this->clientModel = new ClientModel();
        $this->productModel = new ProductModel();
    }

    public function index()
    {
        $db = \Config\Database::connect();

        // 1. SETUP FILTER TANGGAL
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate   = $this->request->getGet('end_date') ?? date('Y-m-t');

        // 2. MENGHITUNG BADGE NOTIFIKASI (Hanya Hitung Active Saja)
        $this->orderModel->resetQuery();
        $countActive = $this->orderModel
                            ->whereIn('status_order', ['pending', 'proses'])
                            ->countAllResults();

        // 3. QUERY UTAMA
        $this->orderModel->select('orders.*, clients.business_name, clients.name as pic_name, clients.client_type_id, clients.phone')
        ->join('clients', 'clients.id_client = orders.client_id');

        // 4. LOGIKA FILTER
        $keyword = $this->request->getGet('keyword');

        $clientIdFilter = $this->request->getGet('client_id');
        if ($clientIdFilter) {
            $this->orderModel->where('orders.client_id', $clientIdFilter);
        }

        if ($keyword) {
            $this->orderModel->groupStart()
                ->like('orders.no_order', $keyword)
                ->orLike('clients.business_name', $keyword)
                ->orLike('clients.name', $keyword)
            ->groupEnd();
        } else {
            $this->orderModel->where('orders.tgl_order >=', $startDate);
            $this->orderModel->where('orders.tgl_order <=', $endDate);
        }

        // 5. FILTER TAB (SKENARIO BARU: UX TO-DO LIST)
        $currentTab = $this->request->getGet('tab') ?? 'active';
        if ($currentTab == 'active') {
            // Tab Berjalan: Bukan Batal DAN (Bukan Selesai ATAU Belum Lunas)
            $this->orderModel->groupStart()
                ->where('orders.status_order !=', 'batal')
                ->groupStart()
                    ->where('orders.status_order !=', 'selesai')
                    ->orWhere('orders.status_bayar !=', 'lunas')
                ->groupEnd()
            ->groupEnd();
        } else {
            // Tab Riwayat: (Selesai DAN Lunas) ATAU Batal
            $this->orderModel->groupStart()
                ->where('orders.status_order', 'batal')
                ->orGroupStart()
                    ->where('orders.status_order', 'selesai')
                    ->where('orders.status_bayar', 'lunas')
                ->groupEnd()
            ->groupEnd();
        }

        // 6. FILTER TAMBAHAN (TIPE ORDER)
        $filter = $this->request->getGet('filter');
        if ($filter == 'event') $this->orderModel->where('orders.order_type', 'event');
        elseif ($filter == 'regular') $this->orderModel->where('orders.order_type !=', 'event'); // <-- BUG FIXED: supply diubah jadi regular

        $payment = $this->request->getGet('payment');
        if ($payment && $payment !== 'all') {
            $this->orderModel->where('orders.status_bayar', $payment);
        }

        $orderStatus = $this->request->getGet('order_status');
        if ($orderStatus && $orderStatus !== 'all') {
            $this->orderModel->where('orders.status_order', $orderStatus);
        }

        // 7. SORTING (DIPERBAIKI TOTAL)
        $sort = $this->request->getGet('sort') ?? 'newest';

        if ($currentTab == 'history') {
            $this->orderModel->orderBy("CASE WHEN status_order = 'selesai' AND status_bayar != 'lunas' THEN 1 ELSE 0 END", 'DESC');
        }

        if ($sort == 'oldest') {
            $this->orderModel->orderBy('orders.tgl_order', 'ASC');
        } elseif ($sort == 'price_high') {
            $this->orderModel->orderBy('orders.total_tagihan', 'DESC');
        } elseif ($sort == 'price_low') {
            $this->orderModel->orderBy('orders.total_tagihan', 'ASC');
        } else {

            $this->orderModel->orderBy('orders.tgl_order', 'DESC');
            $this->orderModel->orderBy('orders.id', 'DESC');
        }

        // 8. PAGINATION
        $dataOrders = $this->orderModel->paginate(10);
        $pager = $this->orderModel->pager;

        $groupedOrders = [];
        foreach ($dataOrders as $order) {
            $clientId = $order['client_id'];
            
            if (!isset($groupedOrders[$clientId])) {
                $groupedOrders[$clientId] = [
                    'client_id'     => $clientId,
                    'business_name' => $order['business_name'],
                    'pic_name'      => $order['pic_name'],
                    'total_tagihan' => 0,
                    'orders'        => []
                ];
            }
            
            $groupedOrders[$clientId]['orders'][] = $order;
            $groupedOrders[$clientId]['total_tagihan'] += $order['total_tagihan'];
        }

        // Ambil semua data client buat ngisi dropdown cetak rekap
        $allClients = $this->clientModel->where('deleted_at', null)->orderBy('business_name', 'ASC')->findAll();
        
        $data = [
            'title' => 'Manajemen Order',
            'orders' => $dataOrders,
            'groupedOrders' => $groupedOrders,
            'pager' => $pager,
            'activeKeyword' => $keyword,
            'activeFilter' => $filter,
            'activePayment' => $payment ?? 'all',
            'activeOrder' => $orderStatus ?? 'all',
            'activeSort' => $sort,
            'currentTab' => $currentTab,
            'countActive' => $countActive,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'activeClientId' => $clientIdFilter,
            'clients' => $allClients
        ];

        return view('app/admin/order_list', $data);
    }
    
    // --- FORM BARU ---
    public function new()
    {
        $clients = $this->clientModel->where('deleted_at', null)->orderBy('business_name', 'ASC')->findAll();
        $products = $this->productModel->where('deleted_at', null)->orderBy('nama_product', 'ASC')->findAll();
        $invoiceNumber = $this->orderModel->generateOrderNumber(); 

        $data = [
            'title'         => 'Buat Order Baru',
            'clients'       => $clients,
            'products'      => $products,
            'invoice_no'    => $invoiceNumber,
            'today'         => date('Y-m-d')
        ];

        return view('app/admin/order_form', $data);
    }

   // --- PROSES SIMPAN ---
   public function create()
   {
       $json = $this->request->getJSON();
       if (!$json) return $this->response->setJSON(['status' => 'error', 'message' => 'Data tidak valid']);

       // PERBAIKAN BUG 3: Mencegah kuantitas minus & harga minus
       $grandTotal = 0;
       foreach ($json->items as $item) {
           $grandTotal += (max(1, (int)$item->qty) * max(0, (float)$item->price));
       }
       
       // PERBAIKAN BUG 3: Mencegah DP minus dan melebihi Total Tagihan
       $dp = isset($json->down_payment) ? (float)$json->down_payment : 0;
       $dp = max(0, min($dp, $grandTotal));

       // Menentukan status pembayaran secara otomatis
       $statusBayar = 'belum_bayar';
       if ($dp >= $grandTotal && $grandTotal > 0) {
           $statusBayar = 'lunas';
       } elseif ($dp > 0) {
           $statusBayar = 'dp';
       }

       $db = \Config\Database::connect();
       $db->transStart();

       try {
          $orderData = [
           'no_order'          => $this->orderModel->generateOrderNumber(),
           'client_id'         => $json->client_id,
           'order_type'        => $json->type,
           'tgl_order'         => $json->date,
           'catatan'           => $json->notes,
           'alamat_pengiriman' => $json->delivery_address ?? null,
           'total_tagihan'     => $grandTotal,
           'jumlah_uang_muka'  => $dp, // Menggunakan DP yang sudah difilter
           'status_bayar'      => $statusBayar,
           'status_order'      => 'pending'
       ];
           
           $this->orderModel->insert($orderData);
           $orderId = $this->orderModel->getInsertID();

           foreach ($json->items as $item) {
               if ($item->product_id && $item->qty > 0) {
                   $this->orderItemModel->insert([
                       'order_id'      => $orderId,
                       'product_id'    => $item->product_id,
                       'qty'           => max(1, (int)$item->qty),
                       'harga_satuan'  => max(0, (float)$item->price),
                       'subtotal'      => max(1, (int)$item->qty) * max(0, (float)$item->price)
                   ]);
               }
           }

           $db->transComplete();
           return $db->transStatus() === false 
               ? $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menyimpan database']) 
               : $this->response->setJSON(['status' => 'success', 'message' => 'Order berhasil dibuat!']);

       } catch (\Exception $e) {
           return $this->response->setJSON(['status' => 'error', 'message' => $e->getMessage()]);
       }
   }
    // --- FUNGSI PREVIEW / INVOICE (WEB VIEW Biasa) ---
    public function invoice($id) 
    {
        $order = $this->orderModel->find($id);
        if (!$order) return "Data Order tidak ditemukan ID: " . $id; 

        // Ambil Data Client
        $client = $this->clientModel->find($order['client_id']);

        // Ambil Items
        $items = $this->orderItemModel->select('order_items.*, products.nama_product as product_name')
                                      ->join('products', 'products.id_product = order_items.product_id', 'left')
                                      ->where('order_id', $id)
                                      ->findAll();

        $data = [
            'order'  => $order,
            'items'  => $items,
            'client' => $client, 
            'is_pdf' => false
        ];

        return view('app/admin/order_preview', $data);
    }

    // --- FUNGSI PREVIEW (INI YANG DIPANGGIL TOMBOL MATA DI TABEL) ---
    // [PERBAIKAN] Fungsi ini sekarang SAMA PERSIS dengan invoice/downloadPdf
    // Memastikan $client terkirim agar tidak error "Undefined variable $client"
    public function preview($id)
    {
        // 1. Ambil Data Order Saja (Tanpa Join Client di sini)
        $order = $this->orderModel->find($id);

        if (!$order) {
            return "Data Order tidak ditemukan (ID: $id)";
        }

        // 2. Ambil Data Client Secara Terpisah (WAJIB ADA!)
        // View butuh variabel $client, bukan data yang di-join ke $order
        $client = $this->clientModel->find($order['client_id']);

        // 3. Ambil Item Barang
        $items = $this->orderItemModel
            ->select('order_items.*, products.nama_product as product_name, orders.tgl_order')
            ->join('products', 'products.id_product = order_items.product_id', 'left')
            ->join('orders', 'orders.id = order_items.order_id', 'left')
            ->where('order_items.order_id', $id)
            ->findAll();

        // 4. Kirim Data ke View
        $data = [
            'order'  => $order,
            'items'  => $items,
            'client' => $client, // <-- Variabel ini WAJIB ada
            'is_pdf' => false
        ];
        
        return view('app/admin/order_preview', $data);
    }

   // --- FUNGSI DOWNLOAD PDF ---
   public function downloadPdf($id)
   {
       $order = $this->orderModel->find($id); 
       
       if (!$order) {
           throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
       }

       $client = $this->clientModel->find($order['client_id']);

       $items = $this->orderItemModel
            ->select('order_items.*, products.nama_product as product_name, orders.tgl_order')
            ->join('products', 'products.id_product = order_items.product_id', 'left')
            ->join('orders', 'orders.id = order_items.order_id', 'left')
            ->where('order_items.order_id', $id)
            ->findAll();
       $data = [
           'order' => $order,
           'items' => $items,
           'client' => $client,
           'is_pdf' => true 
       ];

       $html = view('app/admin/order_preview', $data);

       $options = new \Dompdf\Options();
       $options->set('isRemoteEnabled', true);
       $options->set('defaultFont', 'Helvetica');
       
       $dompdf = new \Dompdf\Dompdf($options);
       $dompdf->loadHtml($html);
       $dompdf->setPaper('A4', 'portrait');
       $dompdf->render();

       $filename = 'Invoice-' . str_replace('/', '-', $order['no_order']) . '.pdf';
       $dompdf->stream($filename, ["Attachment" => true]);
   }
    
    public function delete($id)
    {
        // Cek apakah request datang dari AJAX?
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(404);
        }

        try {
            $db = \Config\Database::connect();
            $db->table('order_items')->where('order_id', $id)->delete();
            
            $this->orderModel->delete($id);

            return $this->response->setJSON(['success' => true, 'message' => 'Data order berhasil dihapus permanently.']);

        } catch (\Exception $e) {
            return $this->response->setJSON(['success' => false, 'message' => 'Gagal menghapus: ' . $e->getMessage()]);
        }
    }

    // --- FORM EDIT ---
    public function edit($id)
    {
        $order = $this->orderModel->find($id);
        if (!$order) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $dbItems = $this->orderItemModel->where('order_id', $id)->findAll();
        $jsItems = [];
        foreach($dbItems as $item) {
            $jsItems[] = [
                'product_id' => $item['product_id'], 
                'qty' => (int)$item['qty'], 
                'price' => (float)$item['harga_satuan'] // Harga tersimpan
            ];
        }

        $clients = $this->clientModel->withDeleted()->orderBy('business_name', 'ASC')->findAll();
        $products = $this->productModel->withDeleted()->findAll();
        
        $data = [
            'title'      => 'Edit Order #' . $order['no_order'],
            'mode'       => 'edit', 
            'order'      => $order,
            'invoice_no' => $order['no_order'], 
            'jsItems'    => $jsItems, 
            'clients'    => $clients,
            'products'   => $products,
            'today'      => date('Y-m-d')
        ];

        return view('app/admin/order_form', $data);
    }

    // --- PROSES UPDATE ---
    public function update($id)
    {
        $json = $this->request->getJSON();
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $grandTotal = 0;
            foreach ($json->items as $item) {
                $grandTotal += (max(1, (int)$item->qty) * max(0, (float)$item->price));
            }

            $dp = isset($json->down_payment) ? (float)$json->down_payment : 0;
            $dp = max(0, min($dp, $grandTotal));

            $statusBayar = 'belum_bayar';
            if ($dp >= $grandTotal && $grandTotal > 0) {
                $statusBayar = 'lunas';
            } elseif ($dp > 0) {
                $statusBayar = 'dp';
            }

            $this->orderModel->update($id, [
                'client_id'         => $json->client_id,
                'order_type'        => $json->type,
                'tgl_order'         => $json->date,
                'event_time_start'  => null,
                'event_time_end'    => null,        
                'catatan'           => $json->notes,
                'alamat_pengiriman' => $json->delivery_address ?? null,
                'total_tagihan'     => $grandTotal,
                'jumlah_uang_muka'  => $dp, 
                'status_bayar'      => $statusBayar 
            ]);

            $db->table('order_items')->where('order_id', $id)->delete();

            foreach ($json->items as $item) {
                if ($item->product_id && $item->qty > 0) {
                    $this->orderItemModel->insert([
                        'order_id'      => $id,
                        'product_id'    => $item->product_id,
                        'qty'           => max(1, (int)$item->qty),
                        'harga_satuan'  => max(0, (float)$item->price),
                        'subtotal'      => max(1, (int)$item->qty) * max(0, (float)$item->price)
                    ]);
                }
            }

            $db->transComplete();
            return $this->response->setJSON(['status' => 'success', 'message' => 'Order berhasil diupdate!']);

        } catch (\Exception $e) {
            return $this->response->setJSON(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    // --- API UPDATE STATUS (AJAX) ---
    public function updateStatus($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(404);
        }

        $json = $this->request->getJSON();
        $type = $json->type;   // 'order' atau 'payment'
        $status = $json->status; // Value baru (misal: 'lunas', 'proses')

        $data = [];
        if ($type == 'order') {
            $data['status_order'] = $status;
        } elseif ($type == 'payment') {
            $data['status_bayar'] = $status;
            
            $order = $this->orderModel->find($id);
            if ($status == 'lunas') {
                $data['jumlah_uang_muka'] = $order['total_tagihan']; 
            } elseif ($status == 'belum_bayar') {
                $data['jumlah_uang_muka'] = 0; 
            }
        }
        if (!empty($data)) {
            $this->orderModel->update($id, $data);
            return $this->response->setJSON(['success' => true, 'message' => 'Status berhasil diperbarui']);
        }

        return $this->response->setStatusCode(400)->setJSON(['success' => false, 'message' => 'Data tidak valid']);
    }

   // --- FUNGSI REKAP INVOICE KOLEKTIF (VERSI AUTO DOWNLOAD PDF) ---
   public function recapInvoice()
   {
       $clientId = $this->request->getGet('client_id');
       $startDate = $this->request->getGet('start_date');
       $endDate = $this->request->getGet('end_date');
       
       // 1. TANGKAP PARAMETER PILIHAN MODAL
       $statusBayar = $this->request->getGet('status_bayar') ?? 'all';

       if (!$clientId || !$startDate || !$endDate) {
           return redirect()->back()->with('error', 'Silakan pilih Client dan rentang tanggal untuk rekap.');
       }

       $client = $this->clientModel->find($clientId);
       
       // 2. INISIALISASI QUERY DASAR
       $this->orderModel->where('client_id', $clientId)
                        ->where('tgl_order >=', $startDate)
                        ->where('tgl_order <=', $endDate)
                        ->whereNotIn('status_order', ['batal']);

       // 3. APLIKASIKAN FILTER & JUDUL DINAMIS
       if ($statusBayar == 'lunas') {
           // Hanya tarik yang lunas
           $this->orderModel->where('status_bayar', 'lunas');
           $judulRekap = "KWITANSI PEMBAYARAN LUNAS PERIODE: ";
       } elseif ($statusBayar == 'belum_bayar') {
           // Tarik yang belum_bayar dan dp (semua yang belum lunas)
           $this->orderModel->where('status_bayar !=', 'lunas');
           $judulRekap = "TAGIHAN BELUM LUNAS PERIODE: ";
       } else {
           // Tarik semua (gabungan)
           $judulRekap = "REKAPITULASI FULL STATEMENT PERIODE: ";
       }

       $orders = $this->orderModel->findAll();

       if (empty($orders)) {
           return redirect()->back()->with('error', 'Tidak ada transaksi untuk client ini pada kategori tersebut.');
       }

       $orderIds = array_column($orders, 'id');
       $items = $this->orderItemModel
           ->select('order_items.*, products.nama_product as product_name, orders.tgl_order, orders.no_order, orders.status_bayar, orders.jumlah_uang_muka')
           ->join('products', 'products.id_product = order_items.product_id', 'left')
           ->join('orders', 'orders.id = order_items.order_id', 'left')
           ->whereIn('order_items.order_id', $orderIds)
           ->orderBy('orders.tgl_order', 'ASC')
           ->findAll();

       $grandTotal = 0;
       $totalDP = 0;
       foreach($orders as $o) {
           $grandTotal += $o['total_tagihan'];
           $totalDP += $o['jumlah_uang_muka'];
       }

       // 4. MASUKKAN JUDUL DINAMIS KE DALAM CATATAN
       $catatanRekap = $judulRekap . date('d/m/Y', strtotime($startDate)) . " s/d " . date('d/m/Y', strtotime($endDate)) . "\n\n1. Payment must be completed before the due date.\n2. Please transfer the payment to: BNI 0364442468 (Gede Angga Darma Cahyadi)\n3. Purchased or processed items cannot be canceled or refunded.\n4. Please provide the proof of transfer upon payment confirmation.";

       // Bikin Dummy Order 100% mirip aslinya biar view gak bingung
       $dummyOrder = [
           'no_order' => 'REKAP/' . date('ym', strtotime($endDate)) . '/' . sprintf('%03d', $clientId),
           'tgl_order' => date('Y-m-d'), 
           'alamat_pengiriman' => '', 
           'catatan' => $catatanRekap,
           'total_tagihan' => $grandTotal,
           'jumlah_uang_muka' => $totalDP
       ];

       $data = [
           'order'  => $dummyOrder,
           'items'  => $items,
           'client' => $client,
           'is_pdf' => true
       ];

       // Bypass ke HTML murni jika request dari html2pdf Javascript
       if ($this->request->getGet('html_only') == 'true') {
           $data['is_pdf'] = false; 
           return view('app/admin/order_preview', $data); 
       }

       // --- PROSES RENDER PDF (TanPA Redirect) ---
       $html = view('app/admin/order_preview', $data);

       $options = new \Dompdf\Options();
       $options->set('isRemoteEnabled', true);
       $options->set('defaultFont', 'Helvetica');
       
       $dompdf = new \Dompdf\Dompdf($options);
       $dompdf->loadHtml($html);
       $dompdf->setPaper('A4', 'portrait');
       $dompdf->render();

       $filename = 'Rekap-Invoice-' . str_replace(' ', '-', $client['business_name']) . '.pdf';
       
       // Attachment => true bikin browser otomatis nge-download filenya
       $dompdf->stream($filename, ["Attachment" => true]);
   }

   // --- API LUNAS SEMUA PER CLIENT (POIN 4) ---
   public function lunasSemua()
   {
       if (!$this->request->isAJAX()) return $this->response->setStatusCode(404);

       $json = $this->request->getJSON();
       $clientId = $json->client_id;
       $startDate = $json->start_date;
       $endDate = $json->end_date;

       if (!$clientId) return $this->response->setJSON(['success' => false, 'message' => 'Client ID tidak valid']);

       $orders = $this->orderModel->where('client_id', $clientId)
                                  ->where('tgl_order >=', $startDate)
                                  ->where('tgl_order <=', $endDate)
                                  ->whereNotIn('status_order', ['batal'])
                                  ->where('status_bayar !=', 'lunas')
                                  ->findAll();

       if(empty($orders)) {
           return $this->response->setJSON(['success' => false, 'message' => 'Semua tagihan di periode ini sudah lunas!']);
       }

       $db = \Config\Database::connect();
       $db->transStart();

       foreach($orders as $o) {
        $this->orderModel->update($o['id'], [
            'status_order'     => 'selesai',
            'status_bayar'     => 'lunas',
            'jumlah_uang_muka' => $o['total_tagihan']
        ]);
    }

       $db->transComplete();

       if ($db->transStatus() === false) {
           return $this->response->setJSON(['success' => false, 'message' => 'Gagal mengupdate database']);
       }

       return $this->response->setJSON(['success' => true, 'message' => count($orders) . ' tagihan berhasil dilunaskan!']);
   }
}