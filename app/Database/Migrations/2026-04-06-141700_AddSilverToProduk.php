<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSilverToProduk extends Migration
{
    public function up()
    {
        $fields = [
            'harga_silver' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'null'       => true,
                'after'      => 'harga_basic',
            ],
            'keuntungan_silver' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'null'       => true,
                'after'      => 'keuntungan_basic',
            ],
        ];
        $this->forge->addColumn('produk', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('produk', 'harga_silver');
        $this->forge->dropColumn('produk', 'keuntungan_silver');
    }
}
