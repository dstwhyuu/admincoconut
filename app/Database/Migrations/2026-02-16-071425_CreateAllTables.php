<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAllTables extends Migration
{
    public function up()
    {
        // Matikan pengecekan foreign key sementara agar urutan create tidak error
        $this->db->disableForeignKeyChecks();

        // 1. TABEL USERS (SUDAH DISAMAKAN DENGAN DATABASE ASLI)
        $this->forge->addField([
            'id'                => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'name'              => ['type' => 'VARCHAR', 'constraint' => 255],
            'email'             => ['type' => 'VARCHAR', 'constraint' => 255],
            'email_verified_at' => ['type' => 'TIMESTAMP', 'null' => true],
            'password'          => ['type' => 'VARCHAR', 'constraint' => 255],
            'status'            => ['type' => 'ENUM', 'constraint' => ['pending', 'active'], 'default' => 'pending'],
            'remember_token'    => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'created_at'        => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at'        => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('users', true);

        // 2. TABEL PASSWORD RESETS
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 255],
            'token'      => ['type' => 'VARCHAR', 'constraint' => 255],
            'created_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('email');
        $this->forge->createTable('password_resets', true);

        // 3. TABEL CATEGORIES
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'category_name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('categories', true);

        // 4. TABEL CLIENT TYPES
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'type_name'  => ['type' => 'VARCHAR', 'constraint' => 100],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('client_types', true);

        // 5. TABEL STORAGE LOCATIONS
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'rack'        => ['type' => 'VARCHAR', 'constraint' => 50],
            'row'         => ['type' => 'VARCHAR', 'constraint' => 50],
            'description' => ['type' => 'TEXT', 'null' => true],
            'status'      => ['type' => 'ENUM', 'constraint' => ['active', 'inactive'], 'default' => 'active'],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('storage_locations', true);

        // 6. TABEL PRODUCTS
        $this->forge->addField([
            'id_product'          => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'category_id'         => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'nama_product'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'image'               => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'harga_beli_supplier' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'price_regular'       => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'price_event'         => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'deskripsi'           => ['type' => 'TEXT', 'null' => true],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id_product', true);
        $this->forge->createTable('products', true);

        // 7. TABEL CLIENTS
        $this->forge->addField([
            'id_client'      => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'client_type_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'default' => 1],
            'business_name'  => ['type' => 'VARCHAR', 'constraint' => 150, 'default' => 'Pelanggan Umum'],
            'name'           => ['type' => 'VARCHAR', 'constraint' => 100, 'default' => 'Warga Sipil'],
            'phone'          => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => '-'],
            'address'        => ['type' => 'TEXT', 'null' => true],
            'notes'          => ['type' => 'TEXT', 'null' => true], 
            'nama_client'    => ['type' => 'VARCHAR', 'constraint' => 100, 'default' => ''], 
            'contact'        => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true], 
            'alamat'         => ['type' => 'TEXT', 'null' => true], 
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id_client', true);
        $this->forge->createTable('clients', true);

        // 8. TABEL ORDERS (TIPE ORDER SUDAH DISAMAKAN: reguler, event)
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'no_order'          => ['type' => 'VARCHAR', 'constraint' => 50],
            'client_id'         => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'order_type'        => ['type' => 'ENUM', 'constraint' => ['reguler', 'event'], 'default' => 'reguler'],
            'tgl_order'         => ['type' => 'DATE'],
            'alamat_pengiriman' => ['type' => 'TEXT', 'null' => true],
            'status_order'      => ['type' => 'ENUM', 'constraint' => ['pending', 'proses', 'siap_kirim', 'selesai', 'batal'], 'default' => 'pending'],
            'total_tagihan'     => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'jumlah_uang_muka'  => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'status_bayar'      => ['type' => 'ENUM', 'constraint' => ['belum_bayar', 'dp', 'lunas'], 'default' => 'belum_bayar'],
            'catatan'           => ['type' => 'TEXT', 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('no_order');
        $this->forge->addForeignKey('client_id', 'clients', 'id_client', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('orders', true);

        // 9. TABEL ORDER ITEMS
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'order_id'     => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'product_id'   => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'qty'          => ['type' => 'INT', 'constraint' => 11, 'default' => 1],
            'harga_satuan' => ['type' => 'DECIMAL', 'constraint' => '15,2'],
            'subtotal'     => ['type' => 'DECIMAL', 'constraint' => '15,2'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('product_id', 'products', 'id_product', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('order_items', true);

        // Aktifkan kembali foreign key checks
        $this->db->enableForeignKeyChecks();
    }

    public function down()
    {
        $this->db->disableForeignKeyChecks();
        
        // Hapus sesuai urutan yang aman (child ke parent)
        $this->forge->dropTable('order_items', true);
        $this->forge->dropTable('orders', true);
        $this->forge->dropTable('clients', true);
        $this->forge->dropTable('products', true);
        $this->forge->dropTable('storage_locations', true);
        $this->forge->dropTable('client_types', true);
        $this->forge->dropTable('categories', true);
        $this->forge->dropTable('password_resets', true);
        $this->forge->dropTable('users', true);

        $this->db->enableForeignKeyChecks();
    }
}