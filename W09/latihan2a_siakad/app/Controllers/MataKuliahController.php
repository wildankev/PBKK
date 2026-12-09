<?php

namespace App\Controllers;

use App\Models\DosenModel;
use App\Models\MataKuliahModel;

class MataKuliahController extends BaseController
{
    public function index()
    {
        $model = new MataKuliahModel();
        return view('matakuliah/index', [
            'title'       => 'Data Mata Kuliah - SIAKAD ITS',
            'active_menu' => 'matakuliah',
            'matakuliah'  => $model->getWithDosen(),
        ]);
    }

    public function create()
    {
        $dosenModel = new DosenModel();
        return view('matakuliah/form', [
            'title'       => 'Tambah Mata Kuliah - SIAKAD ITS',
            'active_menu' => 'matakuliah',
            'action'      => base_url('matakuliah/store'),
            'row'         => null,
            'dosenList'   => $dosenModel->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'kode_mk'  => 'required|is_unique[mata_kuliah.kode_mk]|max_length[20]',
            'nama_mk'  => 'required|max_length[120]',
            'sks'      => 'required|integer|greater_than[0]|less_than[7]',
            'semester' => 'required|integer|greater_than[0]|less_than[9]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $dosenId = $this->request->getPost('dosen_id');
        $model   = new MataKuliahModel();
        $model->insert([
            'kode_mk'  => $this->request->getPost('kode_mk'),
            'nama_mk'  => $this->request->getPost('nama_mk'),
            'sks'      => (int) $this->request->getPost('sks'),
            'semester' => (int) $this->request->getPost('semester'),
            'dosen_id' => $dosenId ? (int) $dosenId : null,
        ]);

        return redirect()->to('/matakuliah')->with('success', 'Data mata kuliah berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $model      = new MataKuliahModel();
        $dosenModel = new DosenModel();
        $row        = $model->find($id);
        if (! $row) {
            return redirect()->to('/matakuliah')->with('error', 'Data mata kuliah tidak ditemukan.');
        }

        return view('matakuliah/form', [
            'title'       => 'Edit Mata Kuliah - SIAKAD ITS',
            'active_menu' => 'matakuliah',
            'action'      => base_url('matakuliah/update/' . $id),
            'row'         => $row,
            'dosenList'   => $dosenModel->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function update($id)
    {
        $model = new MataKuliahModel();
        $row   = $model->find($id);
        if (! $row) {
            return redirect()->to('/matakuliah')->with('error', 'Data mata kuliah tidak ditemukan.');
        }

        $rules = [
            'kode_mk'  => "required|is_unique[mata_kuliah.kode_mk,id,{$id}]|max_length[20]",
            'nama_mk'  => 'required|max_length[120]',
            'sks'      => 'required|integer|greater_than[0]|less_than[7]',
            'semester' => 'required|integer|greater_than[0]|less_than[9]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $dosenId = $this->request->getPost('dosen_id');
        $model->update($id, [
            'kode_mk'  => $this->request->getPost('kode_mk'),
            'nama_mk'  => $this->request->getPost('nama_mk'),
            'sks'      => (int) $this->request->getPost('sks'),
            'semester' => (int) $this->request->getPost('semester'),
            'dosen_id' => $dosenId ? (int) $dosenId : null,
        ]);

        return redirect()->to('/matakuliah')->with('success', 'Data mata kuliah berhasil diperbarui.');
    }

    public function delete($id)
    {
        $model = new MataKuliahModel();
        $model->delete($id);
        return redirect()->to('/matakuliah')->with('success', 'Data mata kuliah berhasil dihapus.');
    }
}
