<?php

namespace App\Models;

use CodeIgniter\Model;

class ClientTypeModel extends Model
{
    protected $table            = 'client_types';
    protected $primaryKey       = 'id';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = ['type_name', 'deleted_at'];
    protected $useTimestamps    = true;
}