<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Loads the exact sample data from the assessment PDF (Menu, Order History,
 * Payments sheets) into the schema created by the 2026-08-21-1000xx migrations.
 */
class OrderDataSeeder extends Seeder
{
    public function run()
    {
        $this->seedMenuTypes();
        $this->seedCategories();
        $this->seedItems();
        $this->seedItemPrices();
        $this->seedOrders();
        $this->seedOrderItems();
        $this->seedPayments();
    }

    private function seedMenuTypes(): void
    {
        $this->db->table('menu_types')->insertBatch([
            ['id' => 1, 'name' => 'Food'],
            ['id' => 2, 'name' => 'Drinks'],
        ]);
    }

    private function seedCategories(): void
    {
        $this->db->table('categories')->insertBatch([
            ['id' => 1, 'name' => 'Starters',    'menu_type_id' => 1],
            ['id' => 2, 'name' => 'Soft Drinks', 'menu_type_id' => 2],
            ['id' => 3, 'name' => 'Mains',       'menu_type_id' => 1],
            ['id' => 4, 'name' => 'Desserts',    'menu_type_id' => 2],
            ['id' => 5, 'name' => 'Hot Drinks',  'menu_type_id' => 2],
        ]);
    }

    private function seedItems(): void
    {
        // menu_type_id is stored as given per-item in the source (not derived from
        // category) - Item 5 is the one place this actually diverges from its
        // category's default menu. See docs/TASK1-DATA-FINDINGS.md.
        $this->db->table('items')->insertBatch([
            ['id' => 1,  'name' => 'Item1',  'category_id' => 1, 'menu_type_id' => 1],
            ['id' => 2,  'name' => 'Item2',  'category_id' => 1, 'menu_type_id' => 1],
            ['id' => 3,  'name' => 'Item3',  'category_id' => 2, 'menu_type_id' => 2],
            ['id' => 4,  'name' => 'Item4',  'category_id' => 2, 'menu_type_id' => 2],
            ['id' => 5,  'name' => 'Item5',  'category_id' => 2, 'menu_type_id' => 1],
            ['id' => 6,  'name' => 'Item6',  'category_id' => 3, 'menu_type_id' => 1],
            ['id' => 7,  'name' => 'Item7',  'category_id' => 3, 'menu_type_id' => 1],
            ['id' => 8,  'name' => 'Item8',  'category_id' => 4, 'menu_type_id' => 2],
            ['id' => 9,  'name' => 'Item9',  'category_id' => 4, 'menu_type_id' => 2],
            ['id' => 10, 'name' => 'Item10', 'category_id' => 5, 'menu_type_id' => 2],
        ]);
    }

    private function seedItemPrices(): void
    {
        $this->db->table('item_prices')->insertBatch([
            ['item_id' => 1,  'size' => 'Small', 'price' => 1.50],
            ['item_id' => 1,  'size' => 'Large', 'price' => 2.50],
            ['item_id' => 2,  'size' => null,    'price' => 3.00],
            ['item_id' => 3,  'size' => null,    'price' => 2.50],
            ['item_id' => 4,  'size' => null,    'price' => 1.50],
            ['item_id' => 5,  'size' => null,    'price' => 1.00],
            ['item_id' => 6,  'size' => 'Small', 'price' => 2.50],
            ['item_id' => 6,  'size' => 'Large', 'price' => 3.60],
            ['item_id' => 7,  'size' => null,    'price' => 2.50],
            ['item_id' => 8,  'size' => 'Small', 'price' => 3.75],
            ['item_id' => 8,  'size' => 'Large', 'price' => 6.50],
            ['item_id' => 9,  'size' => null,    'price' => 1.50],
            ['item_id' => 10, 'size' => null,    'price' => 2.00],
        ]);
    }

    private function seedOrders(): void
    {
        $completed = 'Completed';

        $this->db->table('orders')->insertBatch([
            ['id' => 10, 'order_date' => '2025-10-01', 'status' => $completed],
            ['id' => 11, 'order_date' => '2025-10-01', 'status' => $completed],
            ['id' => 12, 'order_date' => '2025-10-01', 'status' => $completed],
            ['id' => 13, 'order_date' => '2025-10-01', 'status' => $completed],
            ['id' => 14, 'order_date' => '2025-10-01', 'status' => $completed],
            ['id' => 15, 'order_date' => '2025-10-02', 'status' => $completed],
            ['id' => 16, 'order_date' => '2025-10-03', 'status' => $completed],
            ['id' => 17, 'order_date' => '2025-10-01', 'status' => $completed],
            ['id' => 18, 'order_date' => '2025-10-05', 'status' => $completed],
            ['id' => 19, 'order_date' => '2025-10-01', 'status' => $completed],
            ['id' => 20, 'order_date' => '2025-10-01', 'status' => $completed],
        ]);
    }

    private function seedOrderItems(): void
    {
        // [order_id, item_id, size, unit_price, qty, line_total] - transcribed 1:1
        // from the "Order History" sheet (row 40 does not exist in the source).
        $rows = [
            [10, 2, null,    2.5,      1, 2.5],
            [10, 3, null,    1.5,      2, 3],
            [10, 1, 'Small', 3.75,     1, 3.75],
            [11, 5, null,    2.75,     1, 2.75],
            [11, 6, null,    1.75,     2, 3.5],
            [11, 2, null,    2.5,      1, 2.5],
            [11, 3, null,    3.5,      1, 3.5],
            [11, 4, null,    3.75,     2, 7.5],
            [11, 5, null,    1.5,      1, 1.5],
            [12, 6, 'Large', 5.5,      2, 11],
            [12, 7, null,    2.5,      1, 2.5],
            [12, 1, 'Large', 3.5,      1, 3.5],
            [13, 1, 'Small', 2.75,     2, 5.5],
            [13, 6, 'Small', 1.5,      1, 1.5],
            [13, 8, 'Small', 3.5,      1, 3.5],
            [13, 1, 'Small', 2.5,      2, 5],
            [14, 6, 'Large', 2.75,     1, 2.75],
            [14, 1, 'Large', 2.75655,  2, 5.5131],
            [14, 8, 'Large', 2.75,     2, 5.5],
            [14, 1, 'Large', 2.7556,   2, 5.5112],
            [14, 4, null,    5.5,      1, 5.5],
            [14, 3, null,    2.75,     2, 5.5],
            [14, 2, null,    3.5,      1, 3.5],
            [14, 6, 'Large', 3.015,    3, 9.045],
            [15, 2, null,    2.568,    2, 5.136],
            [16, 6, 'Large', 6.586,    3, 19.758],
            [17, 10, null,   2.5,      1, 2.5],
            [17, 9, null,    2.75636,  1, 2.75636],
            [17, 7, null,    5.63982,  1, 5.63982],
            [18, 1, 'Small', 2.5698,   2, 5.1396],
            [18, 6, 'Small', 5.36245,  2, 10.7249],
            [18, 8, 'Small', 5.23569,  2, 10.47138],
            [19, 2, null,    2.75698,  1, 2.75698],
            [19, 4, null,    2.356,    1, 2.356],
            [19, 5, null,    2.457,    2, 4.914],
            [19, 7, null,    2.6359,   1, 2.6359],
            [19, 9, null,    6.523,    1, 6.523],
            [19, 10, null,   8.5412,   3, 25.6236],
            [19, 6, 'Large', 5.683,    2, 11.366],
            [19, 2, null,    6.3564,   1, 6.3564],
            [19, 5, null,    7.235,    1, 7.235],
            [19, 7, null,    2.365,    1, 2.365],
            [20, 1, 'Large', 2.3658,   1, 2.3658],
            [20, 3, null,    2.356,    1, 2.356],
            [20, 6, 'Large', 1.256,    1, 1.256],
            [20, 4, null,    2.635,    1, 2.635],
            [20, 5, null,    5.21,     1, 5.21],
            [20, 7, null,    6.325,    2, 12.65],
            [20, 8, 'Small', 7.2514,   1, 7.2514],
            [20, 9, null,    2.3999,   1, 2.3999],
            [20, 4, null,    2.356,    3, 7.068],
            [20, 6, 'Small', 4.5326,   2, 9.0652],
        ];

        $data = array_map(static fn (array $r) => [
            'order_id'   => $r[0],
            'item_id'    => $r[1],
            'size'       => $r[2],
            'unit_price' => $r[3],
            'qty'        => $r[4],
            'line_total' => $r[5],
        ], $rows);

        $this->db->table('order_items')->insertBatch($data);
    }

    private function seedPayments(): void
    {
        // [payment_ref, order_id, payment_date, amount_due, tips, discount, total_paid, type, status]
        $rows = [
            [100, 10, '2025-10-01', 9.25,     0, 0, 9.25,  'Card', 'Completed'],
            [101, 11, '2025-10-01', 21.25,    0, 0, 10,    'Cash', 'Completed'],
            [102, 11, '2025-10-01', 21.25,    0, 0, 11.25, 'Card', 'Completed'],
            [103, 12, '2025-10-02', 17,       3, 4, 16,    'Card', 'Completed'],
            [104, 13, '2025-10-03', 15.5,     0, 2, 13.5,  'Card', 'Completed'],
            [105, 14, '2025-10-01', 42.8193,  0, 0, 20,    'Cash', 'Completed'],
            [106, 14, '2025-10-01', 42.8193,  0, 0, 22.82, 'Card', 'Completed'],
            [107, 15, '2025-10-02', 5.136,    0, 0, 5.14,  'Card', 'Refunded'],
            [108, 16, '2025-10-03', 19.758,   0, 0, 10,    'Cash', 'Completed'],
            [109, 16, '2025-10-03', 19.758,   0, 0, 9.76,  'Card', 'Completed'],
            [110, 17, '2025-10-01', 10.8918,  0, 0, 10.9,  'Card', 'Completed'],
            [111, 18, '2025-10-05', 26.33588, 2, 0, 25,    'Cash', 'Completed'],
            [115, 18, '2025-10-05', 26.33588, 0, 0, 3.34,  'Card', 'Completed'],
            [116, 19, '2025-10-01', 72.13188, 0, 0, 50,    'Cash', 'Completed'],
            [119, 19, '2025-10-01', 72.13188, 0, 0, 22.13, 'Card', 'Completed'],
            [120, 20, '2025-10-01', 52.2573,  0, 0, 25,    'Cash', 'Completed'],
            [121, 20, '2025-10-01', 52.2573,  0, 0, 27.28, 'Card', 'Completed'],
        ];

        $data = array_map(static fn (array $r) => [
            'payment_ref'    => $r[0],
            'order_id'       => $r[1],
            'payment_date'   => $r[2],
            'amount_due'     => $r[3],
            'tips'           => $r[4],
            'discount'       => $r[5],
            'total_paid'     => $r[6],
            'payment_type'   => $r[7],
            'payment_status' => $r[8],
        ], $rows);

        $this->db->table('payments')->insertBatch($data);
    }
}
