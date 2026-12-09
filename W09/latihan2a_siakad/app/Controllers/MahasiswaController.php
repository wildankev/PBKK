<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class MahasiswaController extends BaseController
{
    public function index()
    {
        $model = new MahasiswaModel();
        return view('mahasiswa/index', [
            'title'       => 'Data Mahasiswa - SIAKAD ITS',
            'active_menu' => 'mahasiswa',
            'mahasiswa'   => $model->orderBy('nim', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('mahasiswa/form', [
            'title'       => 'Tambah Mahasiswa - SIAKAD ITS',
            'active_menu' => 'mahasiswa',
            'action'      => base_url('mahasiswa/store'),
            'row'         => null,
        ]);
    }

    public function store()
    {
        $rules = [
            'nim'           => 'required|is_unique[mahasiswa.nim]|max_length[20]',
            'nama'          => 'required|max_length[120]',
            'jenis_kelamin' => 'required|in_list[Laki-laki,Perempuan]',
            'jurusan'       => 'required|max_length[100]',
            'angkatan'      => 'required|integer',
            'email'         => 'required|valid_email|max_length[120]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new MahasiswaModel();
        $model->insert([
            'nim'           => $this->request->getPost('nim'),
            'nama'          => $this->request->getPost('nama'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'jurusan'       => $this->request->getPost('jurusan'),
            'angkatan'      => (int) $this->request->getPost('angkatan'),
            'email'         => $this->request->getPost('email'),
        ]);

        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $model = new MahasiswaModel();
        $row   = $model->find($id);
        if (! $row) {
            return redirect()->to('/mahasiswa')->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        return view('mahasiswa/form', [
            'title'       => 'Edit Mahasiswa - SIAKAD ITS',
            'active_menu' => 'mahasiswa',
            'action'      => base_url('mahasiswa/update/' . $id),
            'row'         => $row,
        ]);
    }

    public function update($id)
    {
        $model = new MahasiswaModel();
        $row   = $model->find($id);
        if (! $row) {
            return redirect()->to('/mahasiswa')->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $rules = [
            'nim'           => "required|is_unique[mahasiswa.nim,id,{$id}]|max_length[20]",
            'nama'          => 'required|max_length[120]',
            'jenis_kelamin' => 'required|in_list[Laki-laki,Perempuan]',
            'jurusan'       => 'required|max_length[100]',
            'angkatan'      => 'required|integer',
            'email'         => 'required|valid_email|max_length[120]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model->update($id, [
            'nim'           => $this->request->getPost('nim'),
            'nama'          => $this->request->getPost('nama'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'jurusan'       => $this->request->getPost('jurusan'),
            'angkatan'      => (int) $this->request->getPost('angkatan'),
            'email'         => $this->request->getPost('email'),
        ]);

        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function delete($id)
    {
        $model = new MahasiswaModel();
        $model->delete($id);
        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
