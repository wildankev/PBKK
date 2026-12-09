<?php

namespace App\Controllers;

use App\Models\KrsModel;
use App\Models\NilaiModel;

class NilaiController extends BaseController
{
    public function index()
    {
        $nilaiModel = new NilaiModel();
        return view('nilai/index', [
            'title'       => 'Data Nilai Mahasiswa - SIAKAD ITS',
            'active_menu' => 'nilai',
            'nilaiList'   => $nilaiModel->getAllDetailed(),
        ]);
    }

    public function create()
    {
        $krsModel = new KrsModel();
        return view('nilai/form', [
            'title'       => 'Input Nilai - SIAKAD ITS',
            'active_menu' => 'nilai',
            'action'      => base_url('nilai/store'),
            'row'         => null,
            'krsList'     => $krsModel->getAvailableForNilai(),
        ]);
    }

    public function store()
    {
        $rules = [
            'krs_id'      => 'required|integer|is_unique[nilai.krs_id]',
            'nilai_angka' => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $angka = (float) $this->request->getPost('nilai_angka');
        [$huruf, $bobot] = NilaiModel::konversiNilai($angka);

        $nilaiModel = new NilaiModel();
        $nilaiModel->insert([
            'krs_id'      => (int) $this->request->getPost('krs_id'),
            'nilai_angka' => $angka,
            'nilai_huruf' => $huruf,
            'bobot'       => $bobot,
        ]);

        return redirect()->to('/nilai')->with('success', 'Nilai berhasil disimpan.');
    }

    public function edit($id)
    {
        $nilaiModel = new NilaiModel();
        $row        = $nilaiModel->getDetailedById($id);
        if (! $row) {
            return redirect()->to('/nilai')->with('error', 'Data nilai tidak ditemukan.');
        }

        return view('nilai/form', [
            'title'       => 'Edit Nilai - SIAKAD ITS',
            'active_menu' => 'nilai',
            'action'      => base_url('nilai/update/' . $id),
            'row'         => $row,
            'krsList'     => [],
        ]);
    }

    public function update($id)
    {
        $nilaiModel = new NilaiModel();
        $row        = $nilaiModel->find($id);
        if (! $row) {
            return redirect()->to('/nilai')->with('error', 'Data nilai tidak ditemukan.');
        }

        $rules = [
            'nilai_angka' => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $angka = (float) $this->request->getPost('nilai_angka');
        [$huruf, $bobot] = NilaiModel::konversiNilai($angka);

        $nilaiModel->update($id, [
            'nilai_angka' => $angka,
            'nilai_huruf' => $huruf,
            'bobot'       => $bobot,
        ]);

        return redirect()->to('/nilai')->with('success', 'Nilai berhasil diperbarui.');
    }

    public function delete($id)
    {
        $nilaiModel = new NilaiModel();
        $nilaiModel->delete($id);
        return redirect()->to('/nilai')->with('success', 'Data nilai berhasil dihapus.');
    }
}
