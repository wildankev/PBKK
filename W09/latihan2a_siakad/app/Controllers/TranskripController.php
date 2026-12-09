<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;
use App\Models\NilaiModel;

class TranskripController extends BaseController
{
    public function index()
    {
        $mhsModel = new MahasiswaModel();
        return view('transkrip/index', [
            'title'       => 'Transkrip Nilai Mahasiswa - SIAKAD ITS',
            'active_menu' => 'transkrip',
            'mahasiswa'   => $mhsModel->orderBy('nim', 'ASC')->findAll(),
        ]);
    }

    public function show($mahasiswaId)
    {
        $mhsModel   = new MahasiswaModel();
        $nilaiModel = new NilaiModel();

        $mahasiswa = $mhsModel->find($mahasiswaId);
        if (! $mahasiswa) {
            return redirect()->to('/transkrip')->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $rows = $nilaiModel->getTranskripByMahasiswa($mahasiswaId);

        $grouped     = [];
        $totalSks    = 0;
        $totalMutu   = 0.0;

        foreach ($rows as $r) {
            $key = $r['semester'] . ' - ' . $r['tahun_akademik'];
            if (! isset($grouped[$key])) {
                $grouped[$key] = [
                    'semester'       => $r['semester'],
                    'tahun_akademik' => $r['tahun_akademik'],
                    'items'          => [],
                    'sks'            => 0,
                    'mutu'           => 0.0,
                    'ips'            => 0.0,
                ];
            }

            $sks  = (int) $r['sks'];
            $mutu = $sks * (float) $r['bobot'];

            $grouped[$key]['items'][] = $r;
            $grouped[$key]['sks']    += $sks;
            $grouped[$key]['mutu']   += $mutu;

            $totalSks  += $sks;
            $totalMutu += $mutu;
        }

        foreach ($grouped as &$g) {
            $g['ips'] = $g['sks'] > 0 ? round($g['mutu'] / $g['sks'], 2) : 0.00;
        }
        unset($g);

        $ipk = $totalSks > 0 ? round($totalMutu / $totalSks, 2) : 0.00;

        return view('transkrip/show', [
            'title'       => 'Transkrip ' . $mahasiswa['nama'] . ' - SIAKAD ITS',
            'active_menu' => 'transkrip',
            'mahasiswa'   => $mahasiswa,
            'grouped'     => $grouped,
            'totalSks'    => $totalSks,
            'ipk'         => $ipk,
        ]);
    }
}
