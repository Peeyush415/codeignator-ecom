# Task 1 — Data Understanding & Findings

## Entity relationships

```
menu_types (Food, Drinks)
    └── categories (Starters, Soft Drinks, Mains, Desserts, Hot Drinks)
            └── items (Item1..Item10)
                    └── item_prices (one row per size variant, or one unsized row)

orders (header: date, status)
    └── order_items (line items: item, size, qty, unit_price, line_total)
    └── payments (1..N payment rows per order)
```

`Order History` in the source is a **line-item table**, not an orders table — `Order ID`
repeats across multiple rows for the items in one order, and `Order Date` / `Order
Status` are duplicated on every line for that order (identical every time in the
sample, so safe to hoist onto a single `orders` header row per order).

## Key findings

**1. Order History prices are point-in-time snapshots, not live Menu lookups.**
Item 1 (Small) is listed as £1.50 on the Menu sheet, but appears in Order History
as £3.75, £2.75, £2.50 and £2.5698 across different orders. This isn't a data
error — it's the correct real-world behaviour: an order must keep the price the
customer was actually charged, even after the menu price later changes. The API
and totals in this project always use the stored line price, never the current
Menu price.

**2. Payments can be split across multiple rows for one order.**
Orders 11, 14, 16, 18, 19 and 20 each have 2 payment rows (e.g. part cash, part
card). This is why `payments` is modelled as its own 1-to-many table rather than
a single row on `orders`.

**3. `Amount Due` is the full order total, repeated on every split payment — not a
remaining balance.**
Order 18's two payments both show `Amount Due = 26.33588`. Payment 111 (cash)
paid 25, payment 115 (card) paid 3.34 — together only 28.34, not matching
`Amount Due` from either row cleanly. The correct way to know what was actually
collected for an order is to **sum `total_paid` across all its payment rows**,
which is what `OrdersController::attachDetails()` does (`order.total_paid`).

**4. Item 5 breaks the Category → Menu mapping.**
Item 5's category is "Soft Drinks" (Menu 2 / Drinks), but the item row's own
`Menu ID` is 1 (Food) — an explicit override rather than a data-entry mistake,
since every other item's `Menu ID` agrees with its category's menu. The schema
stores `menu_type_id` directly on `items` (not derived from `category_id`) to
preserve this.

**5. Three items (1, 6, 8) have Small/Large size variants with two list prices;**
everything else on the Menu sheet is single-priced. `item_prices` models this as
one row per available size (or a single `size = NULL` row for unsized items)
rather than two columns on `items`, so adding a third size later needs no schema
change.

**6. `Order History` row `ID` jumps from 39 to 41** — a gap in the source
numbering with no corresponding order line missing elsewhere. Treated as a
harmless data artifact; the seeder doesn't try to recreate a row 40.

## Relevance to the API (Task 2)

Because of finding #1, "full order details" must be built entirely from
`order_items` (which already carries the price paid), joined only to `items`
for display names — never by recomputing from `item_prices`. Because of finding
#2/#3, an order's true collected amount is a sum over its `payments` rows, which
`OrdersController` exposes as `total_paid` on each order.
