<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function index()
    {
        return view('app/admin/dashboard');
    }

    public function data()
    {
        try {
            $db = \Config\Database::connect();
            
            $today = date('Y-m-d');
            $startMonth = date('Y-m-01');
            $endMonth = date('Y-m-t');

            // ==========================================
            // 1. KARTU STATISTIK ATAS
            // ==========================================
            $q1 = $db->query("SELECT SUM(total_tagihan) as total FROM orders WHERE tgl_order = ? AND status_order != 'batal'", [$today])->getRow();
            $todaySales = ($q1 && $q1->total) ? (float)$q1->total : 0;
                
            $q2 = $db->query("SELECT COUNT(id) as total FROM orders WHERE tgl_order = ? AND status_order != 'batal'", [$today])->getRow();
            $todayOrders = ($q2 && $q2->total) ? (int)$q2->total : 0;

            $q3 = $db->query("SELECT COUNT(id) as total FROM orders WHERE status_order NOT IN ('selesai', 'batal')")->getRow();
            $activeOrders = ($q3 && $q3->total) ? (int)$q3->total : 0;

            $q4 = $db->query("SELECT SUM(total_tagihan - COALESCE(jumlah_uang_muka, 0)) as total FROM orders WHERE status_bayar != 'lunas' AND status_order != 'batal'")->getRow();            
            $totalPiutang = ($q4 && $q4->total) ? (float)$q4->total : 0;

            // ==========================================
            // 2. GRAFIK TREN 7 HARI
            // ==========================================
            $labels = []; 
            $totals = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = date('Y-m-d', strtotime("-$i days"));
                $labels[] = date('d M', strtotime($date));
                
                $qTrend = $db->query("SELECT SUM(total_tagihan) as total FROM orders WHERE tgl_order = ? AND status_order != 'batal'", [$date])->getRow();
                $totals[] = ($qTrend && $qTrend->total) ? (float)$qTrend->total : 0;
            }

            // ==========================================
            // 3. TOP PRODUK (dengan gambar)
            // ==========================================
            $topProducts = [];
            if ($db->tableExists('order_items')) {
                $sqlTop = "SELECT 
                            p.nama_product as name, 
                            c.category_name, 
                            SUM(oi.qty) as total_sold, 
                            p.price_regular as price,
                            p.image as image
                           FROM order_items oi
                           JOIN products p ON p.id_product = oi.product_id
                           LEFT JOIN categories c ON c.id = p.category_id
                           JOIN orders o ON o.id = oi.order_id
                           WHERE o.tgl_order >= ? AND o.tgl_order <= ? 
                           AND o.status_order != 'batal' 
                           GROUP BY p.id_product
                           ORDER BY total_sold DESC
                           LIMIT 6";
                $topProducts = $db->query($sqlTop, [$startMonth, $endMonth])->getResultArray();
                
                // Format URL gambar sesuai dengan penyimpanan (folder uploads/products/)
                foreach ($topProducts as &$product) {
                    if (!empty($product['image'])) {
                        $product['photo'] = base_url('uploads/products/' . $product['image']);
                    } else {
                        $product['photo'] = null;
                    }
                    unset($product['image']); // Hapus field asli
                }
            }

            // ==========================================
            // 4. GRAFIK STATUS PEMBAYARAN
            // ==========================================
            $qLunas = $db->query("SELECT COUNT(id) as total FROM orders WHERE status_bayar = 'lunas' AND status_order != 'batal' AND tgl_order >= ? AND tgl_order <= ?", [$startMonth, $endMonth])->getRow();
            $lunas = ($qLunas && $qLunas->total) ? (int)$qLunas->total : 0;

            $qDp = $db->query("SELECT COUNT(id) as total FROM orders WHERE status_bayar = 'dp' AND status_order != 'batal' AND tgl_order >= ? AND tgl_order <= ?", [$startMonth, $endMonth])->getRow();
            $dp = ($qDp && $qDp->total) ? (int)$qDp->total : 0;

            $qBelum = $db->query("SELECT COUNT(id) as total FROM orders WHERE status_bayar = 'belum_bayar' AND status_order != 'batal' AND tgl_order >= ? AND tgl_order <= ?", [$startMonth, $endMonth])->getRow();
            $belum = ($qBelum && $qBelum->total) ? (int)$qBelum->total : 0;

            // ==========================================
            // 5. TRANSAKSI TERAKHIR
            // ==========================================
            $recentTransactions = $db->query("SELECT 
                                                o.tgl_order as transaction_date, 
                                                COALESCE(NULLIF(c.business_name, ''), c.name) as customer_name, 
                                                o.status_order, 
                                                o.status_bayar, 
                                                o.total_tagihan as total 
                                              FROM orders o 
                                              LEFT JOIN clients c ON c.id_client = o.client_id 
                                              ORDER BY o.id DESC LIMIT 5")->getResultArray();

            return $this->response->setJSON([
                'todaySales' => $todaySales,
                'todayOrders' => $todayOrders,
                'activeOrders' => $activeOrders,
                'totalPiutang' => $totalPiutang,
                'labels' => $labels,
                'totals' => $totals,
                'paymentStatus' => [$lunas, $dp, $belum],
                'topProducts' => $topProducts,
                'recentTransactions' => $recentTransactions
            ]);

        } catch (\Throwable $e) {
            log_message('error', $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'error' => $e->getMessage(),
                'line' => $e->getLine()
            ]);
        }
    }
}