<?php

namespace App\Controllers;

use App\Models\ProductModel;

class CartController extends BaseController
{
    public function index()
    {
        $cart  = session()->get('cart') ?? [];
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('cart/index', [
            'title' => 'Shopping Cart - Vaselle',
            'cart'  => $cart,
            'total' => $total,
        ]);
    }

    public function add($productId)
    {
        $productModel = new ProductModel();
        $product      = $productModel->find($productId);

        if (! $product || $product['status'] !== 'Active' || (int) $product['stock'] <= 0) {
            return redirect()->back()->with('error', 'Produk tidak tersedia.');
        }

        $qty  = max(1, (int) ($this->request->getPost('quantity') ?? 1));
        $cart = session()->get('cart') ?? [];

        if (isset($cart[$productId])) {
            $newQty = min((int) $product['stock'], $cart[$productId]['quantity'] + $qty);
            $cart[$productId]['quantity'] = $newQty;
        } else {
            $cart[$productId] = [
                'product_id' => $product['id'],
                'name'       => $product['name'],
                'category'   => $product['category'],
                'price'      => (int) $product['price'],
                'image'      => $product['image'],
                'stock'      => (int) $product['stock'],
                'quantity'   => min((int) $product['stock'], $qty),
            ];
        }

        session()->set('cart', $cart);
        return redirect()->to('/cart')->with('success', 'Produk ditambahkan ke keranjang!');
    }

    public function update($productId)
    {
        $cart = session()->get('cart') ?? [];
        if (isset($cart[$productId])) {
            $qty = max(1, (int) $this->request->getPost('quantity'));
            $max = (int) $cart[$productId]['stock'];
            $cart[$productId]['quantity'] = min($qty, $max);
            session()->set('cart', $cart);
        }

        return redirect()->to('/cart')->with('success', 'Keranjang diperbarui.');
    }

    public function remove($productId)
    {
        $cart = session()->get('cart') ?? [];
        unset($cart[$productId]);
        session()->set('cart', $cart);

        return redirect()->to('/cart')->with('success', 'Produk dihapus dari keranjang.');
    }
}
