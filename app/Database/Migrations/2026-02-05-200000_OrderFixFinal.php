<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class OrderFixFinal extends Migration
{
    public function up()
    {
        // 1. Hapus tabel lama kalau masih nyangkut (Pembersihan Otomatis)
        $this->forge->dropTable('order_items', true);
        $this->forge->dropTable('orders', true);

        // 2. Buat Tabel ORDERS (Struktur Baru)
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'no_order' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'unique'     => true,
            ],
            'client_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'order_type' => [
                'type'       => 'ENUM',
                'constraint' => ['supply', 'event'],
                'default'    => 'supply',
            ],
            'tgl_order' => [
                'type' => 'DATE',
            ],
            'event_time_start' => [
                'type' => 'TIME',
                'null' => true,
            ],
            'event_time_end' => [
                'type' => 'TIME',
                'null' => true,
            ],
            'status_order' => [
                'type'       => 'ENUM',
                'constraint' => ['pending', 'proses', 'siap_kirim', 'selesai', 'batal'],
                'default'    => 'pending',
            ],
            'total_tagihan' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0,
            ],
            'jumlah_uang_muka' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0,
            ],
            'status_bayar' => [
                'type'       => 'ENUM',
                'constraint' => ['belum_bayar', 'dp', 'lunas'],
                'default'    => 'belum_bayar',
            ],
            'catatan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('client_id', 'clients', 'id_client', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('orders');

        // 3. Buat Tabel ORDER ITEMS
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'order_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'product_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'qty' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 1,
            ],
            'harga_satuan' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
            ],
            'subtotal' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('product_id', 'products', 'id_product', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('order_items');
    }

    public function down()
    {
        $this->forge->dropTable('order_items');
        $this->forge->dropTable('orders');
    }
}