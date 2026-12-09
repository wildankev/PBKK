<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\UserModel;

class AdminController extends BaseController
{
    public function dashboard()
    {
        $productModel = new ProductModel();
        $orderModel   = new OrderModel();
        $userModel    = new UserModel();

        $revenueRow = $orderModel->selectSum('total_amount')->where('status', 'Selesai')->first();

        return view('admin/dashboard', [
            'title'          => 'Admin Dashboard - Vaselle',
            'active_menu'    => 'dashboard',
            'total_products' => $productModel->countAllResults(),
            'total_orders'   => $orderModel->countAllResults(),
            'total_customers'=> $userModel->where('role', 'customer')->countAllResults(),
            'revenue'        => (int) ($revenueRow['total_amount'] ?? 0),
        ]);
    }
}
