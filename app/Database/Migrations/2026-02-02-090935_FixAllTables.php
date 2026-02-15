<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FixAllTables extends Migration
{
    public function up()
    {
        // ==========================================
        // 1. TABEL USERS (Sesuai Gambar Anda)
        // ==========================================
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'constraint'     => 20,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'email_verified_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
            'password' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'remember_token' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true); // Primary Key
        $this->forge->addUniqueKey('email'); // Unique Email
        $this->forge->createTable('users', true);

        // ==========================================
        // 2. TABEL KATEGORI
        // ==========================================
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'category_name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('categories', true);

        // ==========================================
        // 3. TABEL LOKASI (Storage Locations)
        // ==========================================
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'rack' => ['type' => 'VARCHAR', 'constraint' => 50],
            'row' => ['type' => 'VARCHAR', 'constraint' => 50],
            'description' => ['type' => 'TEXT', 'null' => true],
            'status' => ['type' => 'ENUM', 'constraint' => ['active', 'inactive'], 'default' => 'active'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('storage_locations', true);

        // ==========================================
        // 4. TABEL CLIENTS (Pelanggan)
        // ==========================================
        $this->forge->addField([
            'id_client' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama_client' => ['type' => 'VARCHAR', 'constraint' => 100],
            'contact' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'alamat' => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id_client', true);
        $this->forge->createTable('clients', true);

        // ==========================================
        // 5. TABEL PRODUK
        // ==========================================
        $this->forge->addField([
            'id_product' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'category_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'nama_product' => ['type' => 'VARCHAR', 'constraint' => 150],
            'image' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'harga_beli_supplier' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0],
            'harga_jual_standar' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0],
            'stok' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'deskripsi' => ['type' => 'TEXT', 'null' => true],
            'barcode' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id_product', true);
        $this->forge->createTable('products', true);

        // ==========================================
        // 6. TABEL HARGA KHUSUS (Client Prices)
        // ==========================================
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'product_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'client_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'price' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('client_prices', true);
    }

    public function down()
    {
        // Urutan drop penting
        $this->forge->dropTable('client_prices', true);
        $this->forge->dropTable('products', true);
        $this->forge->dropTable('clients', true);
        $this->forge->dropTable('storage_locations', true);
        $this->forge->dropTable('categories', true);
        $this->forge->dropTable('users', true);
    }
}