<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddVoucherToPembelian extends Migration
{
    public function up()
    {
        $this->forge->addColumn('pembelian', [
            'voucher_code' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
                'after'      => 'nomor_whatsapp',
            ],
            'voucher_discount' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => 0,
                'after'      => 'voucher_code',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('pembelian', ['voucher_code', 'voucher_discount']);
    }
}
