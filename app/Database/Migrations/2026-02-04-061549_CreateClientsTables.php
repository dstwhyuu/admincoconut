<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateClientsTables extends Migration
{
    public function up()
    {
        // 1. TABEL TIPE CLIENT (Hotel, Villa, Reseller, dll)
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'type_name'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'  => ['type' => 'DATETIME', 'null' => true], // Soft Delete
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('client_types', true);

        // 2. TABEL CLIENT
        $this->forge->addField([
            'id_client'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'client_type_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'name'           => ['type' => 'VARCHAR', 'constraint' => 150], // Nama PIC
            'business_name'  => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true], // Nama Usaha
            'phone'          => ['type' => 'VARCHAR', 'constraint' => 20],
            'address'        => ['type' => 'TEXT', 'null' => true],
            'notes'          => ['type' => 'TEXT', 'null' => true], // Catatan Opsional
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'     => ['type' => 'DATETIME', 'null' => true], // Soft Delete
        ]);
        $this->forge->addKey('id_client', true);
        $this->forge->addForeignKey('client_type_id', 'client_types', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('clients', true);
    }

    public function down()
    {
        $this->forge->dropTable('clients');
        $this->forge->dropTable('client_types');
    }
}