<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 5,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'quantity' => [
                'type' => 'INT',
                'constraint' => 5,
            ],
            'price' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
            ],
            'id_category' => [
                'type' => 'INT',
                'constraint' => 5,
                'unsigned' => true,
            ],
            'is_available' => [
                'type' => 'BOOLEAN',
                'default' => true,
            ],
            'last_updated' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('id_category', 'categories', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('products');

        // Seed the table with some data
        $this->db->table('products')->insertBatch([
            [
                'name' => 'Laptop',
                'description' => 'A powerful laptop for all your computing needs.',
                'quantity' => 10,
                'price' => '1200.00',
                'id_category' => 1,
                'is_available' => true,
                'last_updated' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'The Lord of the Rings',
                'description' => 'The classic fantasy novel by J.R.R. Tolkien.',
                'quantity' => 25,
                'price' => '25.00',
                'id_category' => 2,
                'is_available' => true,
                'last_updated' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'T-Shirt',
                'description' => 'A comfortable cotton t-shirt.',
                'quantity' => 100,
                'price' => '15.00',
                'id_category' => 3,
                'is_available' => false,
                'last_updated' => date('Y-m-d H:i:s'),
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('products');
    }
}
