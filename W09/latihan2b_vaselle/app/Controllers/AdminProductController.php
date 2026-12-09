<?php

namespace App\Controllers;

use App\Models\ProductModel;

class AdminProductController extends BaseController
{
    public function index()
    {
        $productModel = new ProductModel();
        return view('admin/products/index', [
            'title'       => 'Manage Products - Vaselle Admin',
            'active_menu' => 'products',
            'products'    => $productModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('admin/products/form', [
            'title'       => 'Add Product - Vaselle Admin',
            'active_menu' => 'products',
            'action'      => base_url('admin/products/store'),
            'product'     => null,
        ]);
    }

    public function store()
    {
        $rules = [
            'name'     => 'required|max_length[150]',
            'category' => 'required|max_length[80]',
            'price'    => 'required|integer|greater_than[0]',
            'stock'    => 'required|integer|greater_than_equal_to[0]',
            'status'   => 'required|in_list[Active,Inactive]',
            'image'    => 'permit_empty|is_image[image]|max_size[image,2048]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $imageName = null;
        $file      = $this->request->getFile('image');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $dir = FCPATH . 'uploads/products';
            if (! is_dir($dir)) {
                mkdir($dir, 0777, true);
            }
            $imageName = $file->getRandomName();
            $file->move($dir, $imageName);
        }

        $productModel = new ProductModel();
        $productModel->insert([
            'name'        => $this->request->getPost('name'),
            'category'    => strtoupper((string) $this->request->getPost('category')),
            'price'       => (int) $this->request->getPost('price'),
            'stock'       => (int) $this->request->getPost('stock'),
            'description' => $this->request->getPost('description'),
            'image'       => $imageName,
            'status'      => $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $productModel = new ProductModel();
        $product      = $productModel->find($id);
        if (! $product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        return view('admin/products/form', [
            'title'       => 'Edit Product - Vaselle Admin',
            'active_menu' => 'products',
            'action'      => base_url('admin/products/update/' . $id),
            'product'     => $product,
        ]);
    }

    public function update($id)
    {
        $productModel = new ProductModel();
        $product      = $productModel->find($id);
        if (! $product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        $rules = [
            'name'     => 'required|max_length[150]',
            'category' => 'required|max_length[80]',
            'price'    => 'required|integer|greater_than[0]',
            'stock'    => 'required|integer|greater_than_equal_to[0]',
            'status'   => 'required|in_list[Active,Inactive]',
            'image'    => 'permit_empty|is_image[image]|max_size[image,2048]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $imageName = $product['image'];
        $file      = $this->request->getFile('image');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $dir = FCPATH . 'uploads/products';
            if (! is_dir($dir)) {
                mkdir($dir, 0777, true);
            }
            if ($imageName && is_file($dir . '/' . $imageName)) {
                unlink($dir . '/' . $imageName);
            }
            $imageName = $file->getRandomName();
            $file->move($dir, $imageName);
        }

        $productModel->update($id, [
            'name'        => $this->request->getPost('name'),
            'category'    => strtoupper((string) $this->request->getPost('category')),
            'price'       => (int) $this->request->getPost('price'),
            'stock'       => (int) $this->request->getPost('stock'),
            'description' => $this->request->getPost('description'),
            'image'       => $imageName,
            'status'      => $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function delete($id)
    {
        $productModel = new ProductModel();
        $product      = $productModel->find($id);
        if ($product && ! empty($product['image'])) {
            $path = FCPATH . 'uploads/products/' . $product['image'];
            if (is_file($path)) {
                unlink($path);
            }
        }
        $productModel->delete($id);
        return redirect()->to('/admin/products')->with('success', 'Produk berhasil dihapus.');
    }
}
