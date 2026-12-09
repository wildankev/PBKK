<?php

namespace App\Controllers;

use App\Models\MenuModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $menuModel = new MenuModel();

        $data = [
            'title'         => 'Dashboard - Rasa Resto',
            'active_menu'   => 'dashboard',
            'total_menu'    => $menuModel->countAllResults(),
            'total_makanan' => $menuModel->where('kategori', 'Makanan')->countAllResults(),
            'total_minuman' => $menuModel->where('kategori', 'Minuman')->countAllResults(),
            'total_dessert' => $menuModel->where('kategori', 'Dessert')->countAllResults(),
        ];

        return view('dashboard/index', $data);
    }
}
