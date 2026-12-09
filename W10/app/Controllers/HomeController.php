<?php

namespace App\Controllers;

class HomeController extends BaseController
{
    public function index()
    {
        $categories = [
            [
                'name'  => 'Electronics',
                'icon'  => 'bi-laptop',
                'count' => '24+ Items',
                'desc'  => 'Smart gadgets, audio gear, and daily tech essentials.',
            ],
            [
                'name'  => 'Fashion',
                'icon'  => 'bi-bag-heart',
                'count' => '38+ Items',
                'desc'  => 'Modern apparel, footwear, and everyday essentials.',
            ],
            [
                'name'  => 'Accessories',
                'icon'  => 'bi-watch',
                'count' => '19+ Items',
                'desc'  => 'Watches, bags, and sleek personal accessories.',
            ],
            [
                'name'  => 'Home & Living',
                'icon'  => 'bi-lamp',
                'count' => '16+ Items',
                'desc'  => 'Minimalist lighting, organizers, and room decor.',
            ],
        ];

        $products = [
            [
                'name'     => 'Wireless Headphone',
                'category' => 'Electronics',
                'price'    => 299000,
                'badge'    => 'Best Seller',
                'icon'     => 'bi-headphones',
            ],
            [
                'name'     => 'Classic Sneakers',
                'category' => 'Fashion',
                'price'    => 350000,
                'badge'    => 'New Arrival',
                'icon'     => 'bi-stars',
            ],
            [
                'name'     => 'Smart Watch',
                'category' => 'Accessories',
                'price'    => 450000,
                'badge'    => 'Featured',
                'icon'     => 'bi-smartwatch',
            ],
            [
                'name'     => 'Minimalist Backpack',
                'category' => 'Accessories',
                'price'    => 225000,
                'badge'    => 'Popular',
                'icon'     => 'bi-backpack',
            ],
        ];

        return view('frontend/home', [
            'title'      => 'ShopEase - Shopping Made Simple and Easy',
            'categories' => $categories,
            'products'   => $products,
        ]);
    }

    public function about()
    {
        return view('frontend/about', [
            'title' => 'About Us - ShopEase',
        ]);
    }

    public function contact()
    {
        return view('frontend/contact', [
            'title' => 'Contact Us - ShopEase',
        ]);
    }
}
