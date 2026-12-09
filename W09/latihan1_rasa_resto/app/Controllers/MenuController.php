<?php

namespace App\Controllers;

use App\Models\MenuModel;

class MenuController extends BaseController
{
    public function index()
    {
        $menuModel = new MenuModel();
        $menus     = $menuModel->orderBy('id', 'ASC')->findAll();

        return view('menu/index', [
            'title'       => 'Daftar Menu - Rasa Resto',
            'active_menu' => 'menu',
            'menus'       => $menus,
        ]);
    }

    public function create()
    {
        return view('menu/form', [
            'title'       => 'Tambah Menu - Rasa Resto',
            'active_menu' => 'tambah',
            'action'      => base_url('menu/store'),
            'menu'        => null,
        ]);
    }

    public function store()
    {
        $rules = [
            'nama_menu' => 'required|min_length[2]|max_length[120]',
            'kategori'  => 'required|in_list[Makanan,Minuman,Dessert]',
            'harga'     => 'required|integer|greater_than[0]',
            'foto'      => 'permit_empty|is_image[foto]|max_size[foto,2048]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $fotoName = null;
        $file     = $this->request->getFile('foto');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/menu';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $fotoName = $file->getRandomName();
            $file->move($uploadDir, $fotoName);
        }

        $menuModel = new MenuModel();
        $menuModel->insert([
            'nama_menu' => $this->request->getPost('nama_menu'),
            'kategori'  => $this->request->getPost('kategori'),
            'harga'     => (int) $this->request->getPost('harga'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'foto'      => $fotoName,
        ]);

        return redirect()->to('/menu')->with('success', 'Menu berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $menuModel = new MenuModel();
        $menu      = $menuModel->find($id);

        if (! $menu) {
            return redirect()->to('/menu')->with('error', 'Data menu tidak ditemukan.');
        }

        return view('menu/form', [
            'title'       => 'Edit Menu - Rasa Resto',
            'active_menu' => 'menu',
            'action'      => base_url('menu/update/' . $id),
            'menu'        => $menu,
        ]);
    }

    public function update($id)
    {
        $menuModel = new MenuModel();
        $menu      = $menuModel->find($id);

        if (! $menu) {
            return redirect()->to('/menu')->with('error', 'Data menu tidak ditemukan.');
        }

        $rules = [
            'nama_menu' => 'required|min_length[2]|max_length[120]',
            'kategori'  => 'required|in_list[Makanan,Minuman,Dessert]',
            'harga'     => 'required|integer|greater_than[0]',
            'foto'      => 'permit_empty|is_image[foto]|max_size[foto,2048]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $fotoName = $menu['foto'];
        $file     = $this->request->getFile('foto');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/menu';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            if ($fotoName && is_file($uploadDir . '/' . $fotoName)) {
                unlink($uploadDir . '/' . $fotoName);
            }
            $fotoName = $file->getRandomName();
            $file->move($uploadDir, $fotoName);
        }

        $menuModel->update($id, [
            'nama_menu' => $this->request->getPost('nama_menu'),
            'kategori'  => $this->request->getPost('kategori'),
            'harga'     => (int) $this->request->getPost('harga'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'foto'      => $fotoName,
        ]);

        return redirect()->to('/menu')->with('success', 'Menu berhasil diperbarui!');
    }

    public function delete($id)
    {
        $menuModel = new MenuModel();
        $menu      = $menuModel->find($id);

        if (! $menu) {
            return redirect()->to('/menu')->with('error', 'Data menu tidak ditemukan.');
        }

        if (! empty($menu['foto'])) {
            $filePath = FCPATH . 'uploads/menu/' . $menu['foto'];
            if (is_file($filePath)) {
                unlink($filePath);
            }
        }

        $menuModel->delete($id);
        return redirect()->to('/menu')->with('success', 'Menu berhasil dihapus!');
    }
}
