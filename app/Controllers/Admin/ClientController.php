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

        if (empty($data['business_name'])) {
            return $this->response->setStatusCode(400)->setJSON(['message' => 'Nama usaha wajib diisi!']);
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
        $typeName = $this->request->getPost('type_name');

        if (empty(trim($typeName))) {
            return $this->response->setStatusCode(400)->setJSON(['message' => 'Nama tipe tidak boleh kosong!']);
        }

        $data = ['type_name' => $typeName];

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
        // 1. CEK DULU
        $clientCount = $this->clientModel->where('client_type_id', $id)
                                         ->where('deleted_at', null)
                                         ->countAllResults();

        // 2. JIKA DIPAKAI: Kembalikan JSON normal (tanpa setStatusCode 400)
        if ($clientCount > 0) {
            return $this->response->setJSON([
                'success' => false,
                'status'  => 'error',
                'message' => "Gagal! Tipe ini sedang digunakan oleh $clientCount pelanggan aktif."
            ]);
        }

        // 3. JIKA AMAN
        $this->typeModel->delete($id);
        return $this->response->setJSON([
            'success' => true, 
            'status'  => 'success', 
            'message' => 'Tipe dipindahkan ke sampah'
        ]);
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
            
            // 1. Ambil data client yang ada di tong sampah berdasarkan ID yang dikirim
            $clients = $this->clientModel->onlyDeleted()->whereIn('id_client', $json->ids)->findAll();
            $resetCount = 0;

            foreach ($clients as $c) {
                // 2. Cek apakah tipe pelanggannya masih hidup/ada di database?
                $tipeAman = true;
                if (!empty($c['client_type_id'])) {
                    $type = $this->typeModel->find($c['client_type_id']);
                    if (!$type) {
                        $tipeAman = false; // Tipe aslinya sudah musnah
                    }
                }

                // 3. Siapkan data pemulihan (Hapus deleted_at)
                $updateData = ['deleted_at' => null];
                
                // 4. JURUS AUTO-RESET: Jika tipe musnah, kosongkan client_type_id
                if (!$tipeAman) {
                    $updateData['client_type_id'] = null; 
                    $resetCount++;
                }

                // 5. Eksekusi update per pelanggan
                $this->clientModel->db->table('clients')
                     ->where('id_client', $c['id_client'])
                     ->update($updateData);
            }

            // 6. Susun pesan laporan dinamis
            $total = count($json->ids);
            $msg = "$total data pelanggan berhasil dipulihkan.";
            
            if ($resetCount > 0) {
                $msg .= " ($resetCount pelanggan direset menjadi 'Tanpa Tipe' karena tipe asalnya telah dihapus).";
            }
            
            return $this->response->setJSON([
                'status' => 'success', 
                'message' => $msg
            ]);
        }
        
        return $this->response->setStatusCode(400)->setJSON([
            'status' => 'error', 
            'message' => 'Tidak ada data yang dipilih'
        ]);
    }

    public function forceDeleteMultipleClient()
    {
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