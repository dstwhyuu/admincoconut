<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMissingColumns extends Migration
{
    public function up()
    {
        // Tambahkan kolom category_id jika belum ada
        if (!$this->db->fieldExists('category_id', 'products')) {
            $this->forge->addColumn('products', [
                'category_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'id_product'
                ]
            ]);
        }

        // Tambahkan kolom image jika belum ada
        if (!$this->db->fieldExists('image', 'products')) {
            $this->forge->addColumn('products', [
                'image' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'after'      => 'nama_product'
                ]
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('category_id', 'products')) {
            $this->forge->dropColumn('products', 'category_id');
        }
        if ($this->db->fieldExists('image', 'products')) {
            $this->forge->dropColumn('products', 'image');
        }
    }
}