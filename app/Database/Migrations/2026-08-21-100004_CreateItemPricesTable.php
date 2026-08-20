<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateItemPricesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'item_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            // Null for items with no size variant (single price).
            'size'    => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'price'   => ['type' => 'DECIMAL', 'constraint' => '10,2'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('item_id');
        $this->forge->addForeignKey('item_id', 'items', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('item_prices');
    }

    public function down()
    {
        $this->forge->dropTable('item_prices');
    }
}
