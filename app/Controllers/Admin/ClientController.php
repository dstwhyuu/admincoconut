<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ClientModel;
use App\Models\ClientTypeModel;

class ClientController extends BaseController
{
    protected $clientModel;
    protected $typeModel;

    public function __construct()
    {
        $this->clientModel = new ClientModel();
        $this->typeModel = new ClientTypeModel();
    }

    public function index()
    {
        $data = [
            'title' => 'My Client',
            'active_menu' => 'client'
        ];
        
        return view('app/admin/client');
    }

    // ==========================================
    // DATA FETCHING (JSON)
    // ==========================================

    public function getClientData()
    {
        // Query dibersihkan dari subquery client_prices
        $clients = $this->clientModel
            ->select('clients.*, client_types.type_name')
            ->join('client_types', 'client_types.id = clients.client_type_id', 'left')
            ->where('clients.deleted_at', null)
            ->orderBy('clients.id_client', 'DESC')
            ->findAll();

        return $this->response->setJSON(['clients' => $clients]);
    }

    public function getTypeData()
    {
        $types = $this->typeModel->orderBy('id', 'DESC')->findAll();
        return $this->response->setJSON(['types' => $types]);
    }

    // ==========================================
    // CRUD CLIENT
    // ==========================================

    public function saveClient()
    {
        $typeId = $this->request->getPost('client_type_id');
        $finalTypeId = (!empty($typeId) && is_numeric($typeId)) ? $typeId : null;

        $id = $this->request->getPost('id_client');
        
        $data = [
            'name'           => $this->request->getPost('name'),
            'business_name'  => $this->request->getPost('business_name'),
            'phone'          => $this->request->getPost('phone'),
            'address'        => $this->request->getPost('address'),
            'notes'          => $this->request->getPost('notes'),
            'client_type_id' => $finalTypeId,
        ];

        if (empty($data['name'])) {
            return $this->response->setStatusCode(400)->setJSON(['message' => 'Nama PIC wajib diisi']);
        }

        try {
            if ($id) {
                $this->clientModel->update($id, $data);
                $msg = 'Data pelanggan berhasil diperbarui';
            } else {
                $this->clientModel->insert($data);
                $msg = 'Pelanggan baru berhasil ditambahkan';
            }
            return $this->response->setJSON(['message' => $msg]);

        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON(['message' => 'Database Error: ' . $e->getMessage()]);
        }
    }

    public function deleteClient($id)
    {
        $this->clientModel->delete($id);
        return $this->response->setJSON(['message' => 'Pelanggan dipindahkan ke sampah']);
    }

    // ==========================================
    // CRUD TIPE CLIENT
    // ==========================================

    public function saveType()
    {
        $id = $this->request->getPost('id');
        $data = ['type_name' => $this->request->getPost('type_name')];

        if ($id) {
            $this->typeModel->update($id, $data);
            $msg = 'Tipe berhasil diperbarui';
        } else {
            $this->typeModel->insert($data);
            $msg = 'Tipe baru berhasil ditambahkan';
        }

        return $this->response->setJSON(['message' => $msg]);
    }

    public function deleteType($id)
    {
        $this->typeModel->delete($id);
        return $this->response->setJSON(['message' => 'Tipe dipindahkan ke sampah']);
    }

    // ==========================================
    // TRASH & BULK ACTION (Backend Support)
    // ==========================================

    public function getTrashData()
    {
        $clients = $this->clientModel->getClientsWithTypes(true);
        return $this->response->setJSON(['clients' => $clients]);
    }

    public function getTrashTypeData()
    {
        $types = $this->typeModel->onlyDeleted()->findAll();
        return $this->response->setJSON(['types' => $types]);
    }

    public function restoreMultipleClient()
    {
        $json = $this->request->getJSON();
        if (!empty($json->ids)) {
            $this->clientModel->builder()->whereIn('id_client', $json->ids)->update(['deleted_at' => null]);
            return $this->response->setJSON(['message' => count($json->ids) . ' data dipulihkan']);
        }
        return $this->response->setStatusCode(400);
    }

    // Ganti nama fungsi ini jadi 'forceDeleteMultipleClient' jika error "Method not found" masih muncul
    public function forceDeleteMultipleClient()
    {
        // 1. Ambil Data ID dari JSON yang dikirim JS
        $json = $this->request->getJSON();
        $ids = $json->ids ?? [];

        if (empty($ids)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Tidak ada data dipilih']);
        }

        $successCount = 0;
        $failCount = 0;
        $namesFailed = [];

        // Load Model Order untuk pengecekan
        // Pastikan namespace model benar
        $orderModel = new \App\Models\OrderModel(); 

        foreach ($ids as $id) {
            // 2. CEK KEAMANAN: Cek Order (TERMASUK YANG DI SAMPAH/SOFT DELETED)
            // Tambahkan withDeleted() agar Foreign Key tidak mengamuk
            $hasOrders = $orderModel->withDeleted()->where('client_id', $id)->countAllResults();

            if ($hasOrders > 0) {
                // JIKA ADA ORDER: Catat nama client yang gagal dihapus
                $client = $this->clientModel->withDeleted()->find($id);
                if($client) {
                    $namesFailed[] = $client['name']; // Masukkan ke list gagal
                }
                $failCount++;
            } else {
                // JIKA TIDAK ADA ORDER: Hapus Permanen
                $this->clientModel->delete($id, true); 
                $successCount++;
            }
        }

        // 3. SUSUN PESAN LAPORAN (Penting agar JS menampilkan Toast yang benar)
        if ($failCount > 0) {
            // Ubah array nama jadi string (misal: "Budi, Ani")
            $failedList = implode(', ', array_slice($namesFailed, 0, 3)); 
            if(count($namesFailed) > 3) $failedList .= ", dll";

            $msg = "Berhasil menghapus $successCount data.\nGAGAL menghapus $failCount data karena memiliki riwayat Order ($failedList).";
            
            // Kita return status 'error' agar toast warnanya MERAH/KUNING (Warning)
            return $this->response->setJSON([
                'status' => 'error', 
                'message' => $msg
            ]);
        }

        // Jika Sukses Semua
        return $this->response->setJSON([
            'status' => 'success', 
            'message' => "$successCount data berhasil dihapus permanen."
        ]);
    }
    
    public function restoreMultipleType()
    {
        $json = $this->request->getJSON();
        if (!empty($json->ids)) {
            $this->typeModel->builder()->whereIn('id', $json->ids)->update(['deleted_at' => null]);
            return $this->response->setJSON(['message' => count($json->ids) . ' tipe dipulihkan']);
        }
        return $this->response->setStatusCode(400);
    }

    public function forceDeleteMultipleType()
    {
        $json = $this->request->getJSON();
        if (!empty($json->ids)) {
            $this->typeModel->builder()->whereIn('id', $json->ids)->delete();
            return $this->response->setJSON(['message' => count($json->ids) . ' tipe dihapus permanen']);
        }
        return $this->response->setStatusCode(400);
    }

    // ==========================================================
    // FITUR DETAIL (Disederhanakan, tanpa harga khusus)
    // ==========================================================

    public function getDetail($clientId)
    {
        // Hanya mengambil Info Client dasar
        $client = $this->clientModel->join('client_types', 'client_types.id = clients.client_type_id', 'left')
                                    ->select('clients.*, client_types.type_name')
                                    ->find($clientId);

        if (!$client) return $this->response->setStatusCode(404);

        return $this->response->setJSON([
            'client' => $client
        ]);
    }
}