(function () {
    'use strict';

    var items = window.CART_ITEMS || [];
    var taxRate = window.CART_TAX_RATE || 0;
    var cart = {}; // { [itemId]: qty }

    var catalogueEl = document.getElementById('catalogue');
    var cartBodyEl = document.getElementById('cart-body');
    var totalEl = document.getElementById('cart-total');
    var taxEl = document.getElementById('cart-tax');

    function money(value) {
        return '£' + value.toFixed(2);
    }

    function findItem(id) {
        return items.find(function (item) { return item.id === id; });
    }

    function renderCatalogue() {
        catalogueEl.innerHTML = '';
        items.forEach(function (item) {
            var card = document.createElement('div');
            card.className = 'item-card';
            card.dataset.itemId = item.id;
            card.innerHTML =
                '<span>' + item.name + '</span>' +
                '<span class="price">' + money(item.price) + '</span>';
            card.addEventListener('click', function () {
                addToCart(item.id);
            });
            catalogueEl.appendChild(card);
        });
    }

    function addToCart(id) {
        cart[id] = (cart[id] || 0) + 1;
        renderCart();
    }

    function changeQty(id, delta) {
        var newQty = (cart[id] || 0) + delta;
        if (newQty <= 0) {
            delete cart[id];
        } else {
            cart[id] = newQty;
        }
        renderCart();
    }

    function renderCart() {
        var ids = Object.keys(cart);
        cartBodyEl.innerHTML = '';

        if (ids.length === 0) {
            cartBodyEl.innerHTML = '<tr class="empty-row"><td colspan="4">Cart is empty - click an item to add it</td></tr>';
            totalEl.textContent = money(0);
            taxEl.textContent = money(0);
            return;
        }

        var total = 0;

        ids.forEach(function (id) {
            var item = findItem(Number(id));
            var qty = cart[id];
            var linePrice = item.price * qty;
            total += linePrice;

            var row = document.createElement('tr');
            row.innerHTML =
                '<td>' + item.name + '</td>' +
                '<td class="num">' + money(item.price) + '</td>' +
                '<td class="num">' +
                    '<div class="qty-controls">' +
                        '<button type="button" data-action="dec" data-id="' + id + '">-</button>' +
                        '<span>' + qty + '</span>' +
                        '<button type="button" data-action="inc" data-id="' + id + '">+</button>' +
                    '</div>' +
                '</td>' +
                '<td class="num">' + money(linePrice) + '</td>';
            cartBodyEl.appendChild(row);
        });

        var tax = total - (total / (1 + taxRate));

        totalEl.textContent = money(total);
        taxEl.textContent = money(tax);
    }

    cartBodyEl.addEventListener('click', function (event) {
        var button = event.target.closest('button[data-action]');
        if (!button) {
            return;
        }
        var id = Number(button.dataset.id);
        var delta = button.dataset.action === 'inc' ? 1 : -1;
        changeQty(id, delta);
    });

    renderCatalogue();
    renderCart();
})();
