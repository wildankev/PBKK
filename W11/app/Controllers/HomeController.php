<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class HomeController extends BaseController
{
    public function index()
    {
        $categoryModel = new CategoryModel();
        $productModel  = new ProductModel();

        return view('frontend/home', [
            'title'      => 'ShopEase - Model Driven Storefront',
            'categories' => $categoryModel->orderBy('id', 'ASC')->findAll(),
            'products'   => $productModel->select('products.*, categories.name AS category_name')
                ->join('categories', 'categories.id = products.category_id')
                ->where('products.status', 'active')
                ->orderBy('products.id', 'ASC')
                ->findAll(),
        ]);
    }

    public function about()
    {
        return view('frontend/about', ['title' => 'About Us - ShopEase']);
    }

    public function contact()
    {
        return view('frontend/contact', ['title' => 'Contact Us - ShopEase']);
    }
}
