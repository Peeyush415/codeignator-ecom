<?php

namespace App\Controllers;

class CartController extends BaseController
{
    private const TAX_RATE = 0.125;

    /**
     * Fixed 5-item catalogue for the cart demo. Prices are inclusive of
     * 12.5% tax, exactly as specified in the assessment brief.
     */
    private const ITEMS = [
        ['id' => 1, 'name' => 'Item 1', 'price' => 10.00],
        ['id' => 2, 'name' => 'Item 2', 'price' => 7.50],
        ['id' => 3, 'name' => 'Item 3', 'price' => 5.00],
        ['id' => 4, 'name' => 'Item 4', 'price' => 2.50],
        ['id' => 5, 'name' => 'Item 5', 'price' => 3.00],
    ];

    public function index()
    {
        return view('cart/index', [
            'items'   => self::ITEMS,
            'taxRate' => self::TAX_RATE,
        ]);
    }
}
