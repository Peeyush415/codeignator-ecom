# AI Assistance Disclosure (Task 2)

This project's PHP task (schema, migrations, seeder, `Api\OrdersController`, and
the Task 3 cart controller/view/JS) was built with Claude Code, an AI coding
assistant, as explicitly permitted by the assessment brief.

## How it was used

1. I gave Claude Code the assessment PDF directly. It read all three data
   sheets (Menu, Order History, Payments) and produced the findings in
   `docs/TASK1-DATA-FINDINGS.md` — including spotting that Order History prices
   don't match the Menu sheet (price snapshotting) and that Item 5's menu
   assignment overrides its category's default menu.
2. Those findings directly drove the schema design (7 migrations under
   `app/Database/Migrations/`) — e.g. storing `menu_type_id` on `items` rather
   than deriving it from `category_id`, and modelling `payments` as its own
   table because orders can have multiple payment rows.
3. The seeder (`OrderDataSeeder`) transcribes the sample data from the PDF
   tables exactly, using `insertBatch()` per table in FK-safe order.
4. `Api\OrdersController` was written to avoid N+1 queries deliberately: one
   query for the page of orders, one `whereIn()` query for their order items
   (joined to `items` for names), one `whereIn()` query for their payments —
   merged in PHP rather than queried per-order in a loop.
5. The cart JS (`public/assets/js/cart.js`) implements the qty +/- and
   tax-inclusive total/tax calculation described in the brief; I checked its
   output against the brief's own worked example (Item1×1 + Item2×2 + Item4×2
   = £30 incl. tax, £3.33 tax) before accepting it.

## What I reviewed/changed myself

I reviewed the generated migrations for correct foreign keys and decimal
precision (order/payment amounts needed 5 decimal places to match the source
data's precision, not the 2dp shown on the Menu sheet), and verified the API's
response shape and the cart's tax math by hand before treating this as done.
