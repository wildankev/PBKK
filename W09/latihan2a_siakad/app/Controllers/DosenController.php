<?php

namespace App\Controllers;

use App\Models\DosenModel;

class DosenController extends BaseController
{
    public function index()
    {
        $model = new DosenModel();
        return view('dosen/index', [
            'title'       => 'Data Dosen - SIAKAD ITS',
            'active_menu' => 'dosen',
            'dosen'       => $model->orderBy('nidn', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('dosen/form', [
            'title'       => 'Tambah Dosen - SIAKAD ITS',
            'active_menu' => 'dosen',
            'action'      => base_url('dosen/store'),
            'row'         => null,
        ]);
    }

    public function store()
    {
        $rules = [
            'nidn'            => 'required|is_unique[dosen.nidn]|max_length[30]',
            'nama'            => 'required|max_length[120]',
            'email'           => 'required|valid_email|max_length[120]',
            'bidang_keahlian' => 'required|max_length[150]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new DosenModel();
        $model->insert([
            'nidn'            => $this->request->getPost('nidn'),
            'nama'            => $this->request->getPost('nama'),
            'email'           => $this->request->getPost('email'),
            'bidang_keahlian' => $this->request->getPost('bidang_keahlian'),
        ]);

        return redirect()->to('/dosen')->with('success', 'Data dosen berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $model = new DosenModel();
        $row   = $model->find($id);
        if (! $row) {
            return redirect()->to('/dosen')->with('error', 'Data dosen tidak ditemukan.');
        }

        return view('dosen/form', [
            'title'       => 'Edit Dosen - SIAKAD ITS',
            'active_menu' => 'dosen',
            'action'      => base_url('dosen/update/' . $id),
            'row'         => $row,
        ]);
    }

    public function update($id)
    {
        $model = new DosenModel();
        $row   = $model->find($id);
        if (! $row) {
            return redirect()->to('/dosen')->with('error', 'Data dosen tidak ditemukan.');
        }

        $rules = [
            'nidn'            => "required|is_unique[dosen.nidn,id,{$id}]|max_length[30]",
            'nama'            => 'required|max_length[120]',
            'email'           => 'required|valid_email|max_length[120]',
            'bidang_keahlian' => 'required|max_length[150]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model->update($id, [
            'nidn'            => $this->request->getPost('nidn'),
            'nama'            => $this->request->getPost('nama'),
            'email'           => $this->request->getPost('email'),
            'bidang_keahlian' => $this->request->getPost('bidang_keahlian'),
        ]);

        return redirect()->to('/dosen')->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function delete($id)
    {
        $model = new DosenModel();
        $model->delete($id);
        return redirect()->to('/dosen')->with('success', 'Data dosen berhasil dihapus.');
    }
}
