<?php

namespace App\Controllers;

use App\Models\OrderItemModel;
use App\Models\OrderModel;

class AdminOrderController extends BaseController
{
    public function index()
    {
        $orderModel     = new OrderModel();
        $orderItemModel = new OrderItemModel();

        $orders = $orderModel->getAllWithUser();
        foreach ($orders as &$order) {
            $order['items'] = $orderItemModel->getByOrderId($order['id']);
        }
        unset($order);

        return view('admin/orders/index', [
            'title'       => 'Manage Orders - Vaselle Admin',
            'active_menu' => 'orders',
            'orders'      => $orders,
        ]);
    }

    public function updateStatus($id)
    {
        $status = (string) $this->request->getPost('status');
        $allowed = ['Pending', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'];
        if (! in_array($status, $allowed, true)) {
            return redirect()->back()->with('error', 'Status pesanan tidak valid.');
        }

        $orderModel = new OrderModel();
        $orderModel->update($id, ['status' => $status]);

        return redirect()->to('/admin/orders')->with('success', 'Status pesanan #' . $id . ' diperbarui menjadi ' . $status . '.');
    }
}
