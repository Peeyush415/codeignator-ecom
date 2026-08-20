<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrderItemsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'item_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'size'     => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            // 5 decimal places: the source data records prices to 5dp (price-at-time-of-order
            // snapshots), not the 2dp shown on the Menu sheet.
            'unit_price' => ['type' => 'DECIMAL', 'constraint' => '10,5'],
            'qty'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'line_total' => ['type' => 'DECIMAL', 'constraint' => '10,5'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('order_id');
        $this->forge->addKey('item_id');
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('item_id', 'items', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('order_items');
    }

    public function down()
    {
        $this->forge->dropTable('order_items');
    }
}
