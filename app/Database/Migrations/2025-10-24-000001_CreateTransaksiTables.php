<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransaksiTables extends Migration
{
    public function up()
    {
        // Tabel transaksi
        $this->forge->addField([
            'id_transaksi' => [
                'type' => 'INT',
                'auto_increment' => true
            ],
            'id_kasir' => [
                'type' => 'INT',
                'null' => false,
            ],
            'tanggal' => [
                'type' => 'DATETIME',
                'default' => 'CURRENT_TIMESTAMP'
            ],
            'total_harga' => [
                'type' => 'DECIMAL',
                'constraint' => '12,2',
                'default' => 0
            ],
            'metode_pembayaran' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'default' => 'Tunai'
            ],
        ]);
        $this->forge->addKey('id_transaksi', true);
        $this->forge->addForeignKey('id_kasir', 'tblogin', 'id_login', 'CASCADE', 'CASCADE');
        $this->forge->createTable('transaksi', true);

        // Tabel detail_transaksi
        $this->forge->addField([
            'id_detail' => [
                'type' => 'INT',
                'auto_increment' => true
            ],
            'id_transaksi' => [
                'type' => 'INT',
                'null' => false
            ],
            'id_produk' => [
                'type' => 'INT',
                'null' => false
            ],
            'jumlah' => [
                'type' => 'INT',
                'default' => 1
            ],
            'subtotal' => [
                'type' => 'DECIMAL',
                'constraint' => '12,2',
                'default' => 0
            ]
        ]);
        $this->forge->addKey('id_detail', true);
        $this->forge->addForeignKey('id_transaksi', 'transaksi', 'id_transaksi', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_produk', 'produk', 'id_produk', 'CASCADE', 'CASCADE');
        $this->forge->createTable('detail_transaksi', true);
    }

    public function down()
    {
        $this->forge->dropTable('detail_transaksi', true);
        $this->forge->dropTable('transaksi', true);
    }
}
