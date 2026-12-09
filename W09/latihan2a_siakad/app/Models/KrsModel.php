<?php

namespace App\Models;

use CodeIgniter\Model;

class KrsModel extends Model
{
    protected $table         = 'krs';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['mahasiswa_id', 'mata_kuliah_id', 'tahun_akademik', 'semester'];

    public function getAllDetailed()
    {
        return $this->select('krs.*, mahasiswa.nim, mahasiswa.nama AS nama_mahasiswa, mata_kuliah.kode_mk, mata_kuliah.nama_mk, mata_kuliah.sks')
            ->join('mahasiswa', 'mahasiswa.id = krs.mahasiswa_id')
            ->join('mata_kuliah', 'mata_kuliah.id = krs.mata_kuliah_id')
            ->orderBy('krs.id', 'DESC')
            ->findAll();
    }

    public function getAvailableForNilai()
    {
        return $this->select('krs.id, krs.tahun_akademik, krs.semester, mahasiswa.nim, mahasiswa.nama AS nama_mahasiswa, mata_kuliah.kode_mk, mata_kuliah.nama_mk, mata_kuliah.sks')
            ->join('mahasiswa', 'mahasiswa.id = krs.mahasiswa_id')
            ->join('mata_kuliah', 'mata_kuliah.id = krs.mata_kuliah_id')
            ->join('nilai', 'nilai.krs_id = krs.id', 'left')
            ->where('nilai.id IS NULL')
            ->orderBy('mahasiswa.nim', 'ASC')
            ->findAll();
    }
}
