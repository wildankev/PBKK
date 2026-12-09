<?php

namespace App\Controllers;

use App\Models\OrderItemModel;
use App\Models\OrderModel;

class OrderController extends BaseController
{
    public function myOrders()
    {
        $orderModel     = new OrderModel();
        $orderItemModel = new OrderItemModel();

        $orders = $orderModel->where('user_id', session()->get('user_id'))
            ->orderBy('id', 'DESC')
            ->findAll();

        foreach ($orders as &$order) {
            $order['items'] = $orderItemModel->getByOrderId($order['id']);
        }
        unset($order);

        return view('orders/index', [
            'title'  => 'Riwayat Pesanan - Vaselle',
            'orders' => $orders,
        ]);
    }
}
