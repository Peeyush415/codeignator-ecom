<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cart - Codeignator Ecom</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; max-width: 900px; margin: 40px auto; color: #222; }
        h1 { font-size: 1.4rem; }
        .layout { display: flex; gap: 40px; align-items: flex-start; }
        .catalogue, .summary { flex: 1; }
        .item-card {
            border: 1px solid #ccc; border-radius: 6px; padding: 12px 16px;
            margin-bottom: 10px; display: flex; justify-content: space-between;
            align-items: center; cursor: pointer; user-select: none;
        }
        .item-card:hover { background: #f5f5f5; }
        .item-card .price { color: #555; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px 10px; text-align: left; }
        th { background: #f0f0f0; }
        td.num, th.num { text-align: right; }
        .qty-controls { display: flex; align-items: center; gap: 6px; justify-content: flex-end; }
        .qty-controls button {
            width: 24px; height: 24px; border: 1px solid #999; background: #fff;
            cursor: pointer; border-radius: 4px; line-height: 1;
        }
        tfoot td { font-weight: bold; }
        .empty-row td { text-align: center; color: #888; font-style: italic; }
    </style>
</head>
<body>
    <h1>Menu</h1>
    <div class="layout">
        <div class="catalogue" id="catalogue"></div>

        <div class="summary">
            <h1>Cart</h1>
            <table>
                <thead>
                    <tr>
                        <th>Items</th>
                        <th class="num">Unit Price</th>
                        <th class="num">Qty</th>
                        <th class="num">Price</th>
                    </tr>
                </thead>
                <tbody id="cart-body">
                    <tr class="empty-row"><td colspan="4">Cart is empty - click an item to add it</td></tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3">Total (Incl Tax):</td>
                        <td class="num" id="cart-total">£0.00</td>
                    </tr>
                    <tr>
                        <td colspan="3">Tax:</td>
                        <td class="num" id="cart-tax">£0.00</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <script>
        window.CART_ITEMS = <?= json_encode($items) ?>;
        window.CART_TAX_RATE = <?= json_encode($taxRate) ?>;
    </script>
    <script src="<?= base_url('assets/js/cart.js') ?>"></script>
</body>
</html>
