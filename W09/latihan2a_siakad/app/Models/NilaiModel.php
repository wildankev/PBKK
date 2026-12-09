<?php

namespace App\Models;

use CodeIgniter\Model;

class NilaiModel extends Model
{
    protected $table         = 'nilai';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['krs_id', 'nilai_angka', 'nilai_huruf', 'bobot'];

    public function getAllDetailed()
    {
        return $this->select('nilai.*, krs.tahun_akademik, krs.semester, mahasiswa.nim, mahasiswa.nama AS nama_mahasiswa, mata_kuliah.kode_mk, mata_kuliah.nama_mk, mata_kuliah.sks')
            ->join('krs', 'krs.id = nilai.krs_id')
            ->join('mahasiswa', 'mahasiswa.id = krs.mahasiswa_id')
            ->join('mata_kuliah', 'mata_kuliah.id = krs.mata_kuliah_id')
            ->orderBy('mahasiswa.nim', 'ASC')
            ->orderBy('mata_kuliah.kode_mk', 'ASC')
            ->findAll();
    }

    public function getDetailedById($id)
    {
        return $this->select('nilai.*, krs.tahun_akademik, krs.semester, mahasiswa.nim, mahasiswa.nama AS nama_mahasiswa, mata_kuliah.kode_mk, mata_kuliah.nama_mk, mata_kuliah.sks')
            ->join('krs', 'krs.id = nilai.krs_id')
            ->join('mahasiswa', 'mahasiswa.id = krs.mahasiswa_id')
            ->join('mata_kuliah', 'mata_kuliah.id = krs.mata_kuliah_id')
            ->where('nilai.id', $id)
            ->first();
    }

    public function getTranskripByMahasiswa($mahasiswaId)
    {
        return $this->select('nilai.*, krs.tahun_akademik, krs.semester, mata_kuliah.kode_mk, mata_kuliah.nama_mk, mata_kuliah.sks')
            ->join('krs', 'krs.id = nilai.krs_id')
            ->join('mata_kuliah', 'mata_kuliah.id = krs.mata_kuliah_id')
            ->where('krs.mahasiswa_id', $mahasiswaId)
            ->orderBy('krs.tahun_akademik', 'ASC')
            ->orderBy('krs.semester', 'ASC')
            ->orderBy('mata_kuliah.kode_mk', 'ASC')
            ->findAll();
    }

    public static function konversiNilai(float $angka): array
    {
        if ($angka >= 86) {
            return ['A', 4.00];
        }
        if ($angka >= 76) {
            return ['AB', 3.50];
        }
        if ($angka >= 66) {
            return ['B', 3.00];
        }
        if ($angka >= 61) {
            return ['BC', 2.50];
        }
        if ($angka >= 56) {
            return ['C', 2.00];
        }
        if ($angka >= 41) {
            return ['D', 1.00];
        }
        return ['E', 0.00];
    }
}
