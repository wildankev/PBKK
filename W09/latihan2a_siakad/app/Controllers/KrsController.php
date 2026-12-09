<?php

namespace App\Controllers;

use App\Models\KrsModel;
use App\Models\MahasiswaModel;
use App\Models\MataKuliahModel;

class KrsController extends BaseController
{
    public function index()
    {
        $krsModel = new KrsModel();
        $mhsModel = new MahasiswaModel();
        $mkModel  = new MataKuliahModel();

        return view('krs/index', [
            'title'         => 'Kartu Rencana Studi (KRS) - SIAKAD ITS',
            'active_menu'   => 'krs',
            'krsList'       => $krsModel->getAllDetailed(),
            'mahasiswaList' => $mhsModel->orderBy('nim', 'ASC')->findAll(),
            'mkList'        => $mkModel->orderBy('kode_mk', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'mahasiswa_id'   => 'required|integer',
            'mata_kuliah_id' => 'required|integer',
            'tahun_akademik' => 'required|max_length[20]',
            'semester'       => 'required|in_list[Ganjil,Genap]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $krsModel = new KrsModel();
        $mhsId    = (int) $this->request->getPost('mahasiswa_id');
        $mkId     = (int) $this->request->getPost('mata_kuliah_id');
        $ta       = trim((string) $this->request->getPost('tahun_akademik'));
        $smt      = (string) $this->request->getPost('semester');

        $exists = $krsModel->where([
            'mahasiswa_id'   => $mhsId,
            'mata_kuliah_id' => $mkId,
            'tahun_akademik' => $ta,
            'semester'       => $smt,
        ])->first();

        if ($exists) {
            return redirect()->back()->with('error', 'Mahasiswa tersebut sudah mengambil mata kuliah ini pada semester yang sama.');
        }

        $krsModel->insert([
            'mahasiswa_id'   => $mhsId,
            'mata_kuliah_id' => $mkId,
            'tahun_akademik' => $ta,
            'semester'       => $smt,
        ]);

        return redirect()->to('/krs')->with('success', 'Data KRS berhasil ditambahkan.');
    }

    public function delete($id)
    {
        $krsModel = new KrsModel();
        $krsModel->delete($id);
        return redirect()->to('/krs')->with('success', 'Data KRS berhasil dihapus.');
    }
}
