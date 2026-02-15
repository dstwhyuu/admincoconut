<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table            = 'order_items';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $allowedFields    = ['order_id', 'product_id', 'qty', 'harga_satuan', 'subtotal'];
    protected $useTimestamps    = false; // Item tidak butuh timestamp detail
}