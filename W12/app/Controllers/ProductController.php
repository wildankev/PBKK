<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class ProductController extends BaseController
{
    protected ProductModel $productModel;
    protected CategoryModel $categoryModel;

    public function __construct()
    {
        $this->productModel  = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        return view('admin/products/index', [
            'title'       => 'Product Management - ShopEase',
            'active_menu' => 'products',
            'products'    => $this->productModel->getWithCategory(),
        ]);
    }

    public function create()
    {
        return view('admin/products/form', [
            'title'       => 'Add Product - ShopEase',
            'active_menu' => 'products',
            'action'      => base_url('admin/products/store'),
            'product'     => null,
            'categories'  => $this->categoryModel->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'category_id' => 'required|integer',
            'name'        => 'required|min_length[2]|max_length[150]',
            'price'       => 'required|integer|greater_than[0]',
            'stock'       => 'required|integer|greater_than_equal_to[0]',
            'status'      => 'required|in_list[active,inactive]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->productModel->insert([
            'category_id' => (int) $this->request->getPost('category_id'),
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price'       => (int) $this->request->getPost('price'),
            'stock'       => (int) $this->request->getPost('stock'),
            'status'      => $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $product = $this->productModel->find($id);
        if (! $product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        return view('admin/products/form', [
            'title'       => 'Edit Product - ShopEase',
            'active_menu' => 'products',
            'action'      => base_url('admin/products/update/' . $id),
            'product'     => $product,
            'categories'  => $this->categoryModel->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function update($id)
    {
        $product = $this->productModel->find($id);
        if (! $product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        $rules = [
            'category_id' => 'required|integer',
            'name'        => 'required|min_length[2]|max_length[150]',
            'price'       => 'required|integer|greater_than[0]',
            'stock'       => 'required|integer|greater_than_equal_to[0]',
            'status'      => 'required|in_list[active,inactive]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->productModel->update($id, [
            'category_id' => (int) $this->request->getPost('category_id'),
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price'       => (int) $this->request->getPost('price'),
            'stock'       => (int) $this->request->getPost('stock'),
            'status'      => $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil diperbarui!');
    }

    public function delete($id)
    {
        $this->productModel->delete($id);
        return redirect()->to('/admin/products')->with('success', 'Produk berhasil dihapus!');
    }
}
