<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\EmployeeModel;
use App\Models\ProductModel;

class AdminController extends BaseController
{
    public function index()
    {
        $categoryModel = new CategoryModel();
        $productModel  = new ProductModel();
        $employeeModel = new EmployeeModel();

        return view('admin/dashboard', [
            'title'            => 'Admin Dashboard - ShopEase',
            'active_menu'      => 'dashboard',
            'total_categories' => $categoryModel->countAllResults(),
            'total_products'   => $productModel->countAllResults(),
            'total_employees'  => $employeeModel->countAllResults(),
        ]);
    }
}
