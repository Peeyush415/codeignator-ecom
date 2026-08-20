<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\PaymentModel;
use CodeIgniter\API\ResponseTrait;

class OrdersController extends BaseController
{
    use ResponseTrait;

    private const DEFAULT_LIMIT = 20;
    private const MAX_LIMIT     = 100;

    /**
     * GET /api/orders
     * Paginated list of orders with their full item and payment details.
     */
    public function index()
    {
        $page  = max((int) $this->request->getGet('page'), 1);
        $limit = (int) $this->request->getGet('limit');
        $limit = $limit > 0 ? min($limit, self::MAX_LIMIT) : self::DEFAULT_LIMIT;
        $offset = ($page - 1) * $limit;

        $orderModel = new OrderModel();

        $orders = $orderModel
            ->select('id, order_date, status')
            ->orderBy('id', 'ASC')
            ->findAll($limit, $offset);

        return $this->respond([
            'data' => $this->attachDetails($orders),
            'meta' => [
                'page'  => $page,
                'limit' => $limit,
                'total' => $orderModel->countAllResults(),
            ],
        ]);
    }

    /**
     * GET /api/orders/{id}
     * A single order with its full item and payment details.
     */
    public function show(int $id)
    {
        $order = (new OrderModel())->select('id, order_date, status')->find($id);

        if ($order === null) {
            return $this->failNotFound("Order {$id} not found.");
        }

        [$order] = $this->attachDetails([$order]);

        return $this->respond(['data' => $order]);
    }

    /**
     * Batch-loads order_items and payments for the given orders (2 extra queries
     * total, regardless of order count) and nests them onto each order row.
     *
     * @param array<int, array<string, mixed>> $orders
     *
     * @return array<int, array<string, mixed>>
     */
    private function attachDetails(array $orders): array
    {
        if ($orders === []) {
            return [];
        }

        $orderIds = array_column($orders, 'id');

        $items = (new OrderItemModel())
            ->select('order_items.order_id, order_items.item_id, items.name AS item_name, order_items.size, order_items.unit_price, order_items.qty, order_items.line_total')
            ->join('items', 'items.id = order_items.item_id')
            ->whereIn('order_items.order_id', $orderIds)
            ->orderBy('order_items.id', 'ASC')
            ->findAll();

        $payments = (new PaymentModel())
            ->select('order_id, payment_ref, payment_date, amount_due, tips, discount, total_paid, payment_type, payment_status')
            ->whereIn('order_id', $orderIds)
            ->orderBy('id', 'ASC')
            ->findAll();

        $itemsByOrder = [];
        foreach ($items as $item) {
            $itemsByOrder[$item['order_id']][] = $item;
        }

        $paymentsByOrder = [];
        foreach ($payments as $payment) {
            $paymentsByOrder[$payment['order_id']][] = $payment;
        }

        foreach ($orders as &$order) {
            $orderPayments = $paymentsByOrder[$order['id']] ?? [];

            $order['items']      = $itemsByOrder[$order['id']] ?? [];
            $order['payments']   = $orderPayments;
            $order['total_paid'] = round(array_sum(array_column($orderPayments, 'total_paid')), 2);
        }

        return $orders;
    }
}
