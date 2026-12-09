<?php

namespace App\Controllers;

use App\Models\ProductModel;

class HomeController extends BaseController
{
    public function index()
    {
        $productModel = new ProductModel();
        $products     = $productModel->where('status', 'Active')->orderBy('id', 'ASC')->findAll();

        return view('home/index', [
            'title'    => 'Vaselle - Objects of Elegance',
            'products' => $products,
        ]);
    }

    public function detail($id)
    {
        $productModel = new ProductModel();
        $product      = $productModel->find($id);

        if (! $product) {
            return redirect()->to('/')->with('error', 'Produk tidak ditemukan.');
        }

        return view('home/detail', [
            'title'   => $product['name'] . ' - Vaselle',
            'product' => $product,
        ]);
    }
}
