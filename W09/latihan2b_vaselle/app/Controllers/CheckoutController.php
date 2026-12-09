<?php

namespace App\Controllers;

use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\ProductModel;

class CheckoutController extends BaseController
{
    public function index()
    {
        $cart = session()->get('cart') ?? [];
        if (empty($cart)) {
            return redirect()->to('/cart')->with('error', 'Keranjang belanja masih kosong.');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('checkout/index', [
            'title' => 'Checkout - Vaselle',
            'cart'  => $cart,
            'total' => $total,
        ]);
    }

    public function placeOrder()
    {
        $cart = session()->get('cart') ?? [];
        if (empty($cart)) {
            return redirect()->to('/cart')->with('error', 'Keranjang belanja masih kosong.');
        }

        $rules = [
            'recipient_name'   => 'required|max_length[120]',
            'phone'            => 'required|max_length[30]',
            'shipping_address' => 'required',
            'payment_method'   => 'required|in_list[Transfer Bank (Simulasi),Cash on Delivery (COD)]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $orderModel     = new OrderModel();
        $orderItemModel = new OrderItemModel();
        $productModel   = new ProductModel();

        $orderId = $orderModel->insert([
            'user_id'          => session()->get('user_id'),
            'recipient_name'   => $this->request->getPost('recipient_name'),
            'phone'            => $this->request->getPost('phone'),
            'shipping_address' => $this->request->getPost('shipping_address'),
            'notes'            => $this->request->getPost('notes'),
            'payment_method'   => $this->request->getPost('payment_method'),
            'total_amount'     => $total,
            'status'           => 'Pending',
        ]);

        foreach ($cart as $item) {
            $orderItemModel->insert([
                'order_id'   => $orderId,
                'product_id' => $item['product_id'],
                'quantity'   => $item['quantity'],
                'price'      => $item['price'],
                'subtotal'   => $item['price'] * $item['quantity'],
            ]);

            $product = $productModel->find($item['product_id']);
            if ($product) {
                $newStock = max(0, (int) $product['stock'] - (int) $item['quantity']);
                $productModel->update($item['product_id'], ['stock' => $newStock]);
            }
        }

        session()->remove('cart');
        return redirect()->to('/orders')->with('success', 'Pesanan berhasil dibuat! Nomor Order #' . $orderId);
    }
}
