<?php

namespace App\Models;

use CodeIgniter\Model;

class ClientModel extends Model
{
    protected $table            = 'clients';
    protected $primaryKey       = 'id_client';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = ['client_type_id', 'name', 'business_name', 'phone', 'address', 'notes', 'deleted_at'];
    protected $useTimestamps    = true;

    // Helper untuk mengambil data lengkap dengan Nama Tipe
    public function getClientsWithTypes($onlyTrashed = false)
    {
        $builder = $this->select('clients.*, client_types.type_name')
                        ->join('client_types', 'client_types.id = clients.client_type_id', 'left');

        if ($onlyTrashed) {
            $builder->onlyDeleted();
        }

        return $builder->orderBy('clients.id_client', 'DESC')->findAll();
    }
}