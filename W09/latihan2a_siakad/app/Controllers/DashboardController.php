<?php

namespace App\Controllers;

use App\Models\DosenModel;
use App\Models\KrsModel;
use App\Models\MahasiswaModel;
use App\Models\MataKuliahModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $mhsModel   = new MahasiswaModel();
        $dosenModel = new DosenModel();
        $mkModel    = new MataKuliahModel();
        $krsModel   = new KrsModel();

        return view('dashboard/index', [
            'title'            => 'Dashboard - SIAKAD ITS',
            'active_menu'      => 'dashboard',
            'total_mahasiswa'  => $mhsModel->countAllResults(),
            'total_dosen'      => $dosenModel->countAllResults(),
            'total_matakuliah' => $mkModel->countAllResults(),
            'total_krs'        => $krsModel->countAllResults(),
        ]);
    }
}
