<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePaymentsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            // The source system's own Payment ID, kept separate from our internal PK.
            'payment_ref'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'order_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'payment_date' => ['type' => 'DATE'],
            // Full order total, repeated identically across an order's split payments -
            // NOT a remaining balance. See docs/TASK1-DATA-FINDINGS.md.
            'amount_due'     => ['type' => 'DECIMAL', 'constraint' => '10,5'],
            'tips'           => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'discount'       => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'total_paid'     => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'payment_type'   => ['type' => 'ENUM', 'constraint' => ['Card', 'Cash']],
            'payment_status' => ['type' => 'ENUM', 'constraint' => ['Completed', 'Refunded']],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('order_id');
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('payments');
    }

    public function down()
    {
        $this->forge->dropTable('payments');
    }
}
