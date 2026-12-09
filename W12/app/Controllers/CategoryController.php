<?php

namespace App\Controllers;

use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    protected CategoryModel $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        return view('admin/categories/index', [
            'title'       => 'Category Management - ShopEase',
            'active_menu' => 'categories',
            'categories'  => $this->categoryModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('admin/categories/form', [
            'title'       => 'Add Category - ShopEase',
            'active_menu' => 'categories',
            'action'      => base_url('admin/categories/store'),
            'category'    => null,
        ]);
    }

    public function store()
    {
        $name = trim((string) $this->request->getPost('name'));
        $slug = trim((string) $this->request->getPost('slug'));
        if ($slug === '' && $name !== '') {
            $slug = url_title($name, '-', true);
        }

        $rules = [
            'name' => 'required|min_length[2]|max_length[100]',
            'slug' => 'permit_empty|is_unique[categories.slug]|max_length[120]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->categoryModel->insert([
            'name'        => $name,
            'slug'        => $slug,
            'description' => $this->request->getPost('description'),
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $category = $this->categoryModel->find($id);
        if (! $category) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        return view('admin/categories/form', [
            'title'       => 'Edit Category - ShopEase',
            'active_menu' => 'categories',
            'action'      => base_url('admin/categories/update/' . $id),
            'category'    => $category,
        ]);
    }

    public function update($id)
    {
        $category = $this->categoryModel->find($id);
        if (! $category) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        $name = trim((string) $this->request->getPost('name'));
        $slug = trim((string) $this->request->getPost('slug'));
        if ($slug === '' && $name !== '') {
            $slug = url_title($name, '-', true);
        }

        $rules = [
            'name' => 'required|min_length[2]|max_length[100]',
            'slug' => "permit_empty|is_unique[categories.slug,id,{$id}]|max_length[120]",
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->categoryModel->update($id, [
            'name'        => $name,
            'slug'        => $slug,
            'description' => $this->request->getPost('description'),
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil diperbarui!');
    }

    public function delete($id)
    {
        $this->categoryModel->delete($id);
        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil dihapus!');
    }
}
