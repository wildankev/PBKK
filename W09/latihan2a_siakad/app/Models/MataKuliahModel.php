<?php

namespace App\Models;

use CodeIgniter\Model;

class MataKuliahModel extends Model
{
    protected $table         = 'mata_kuliah';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['kode_mk', 'nama_mk', 'sks', 'semester', 'dosen_id'];

    public function getWithDosen()
    {
        return $this->select('mata_kuliah.*, dosen.nama AS nama_dosen')
            ->join('dosen', 'dosen.id = mata_kuliah.dosen_id', 'left')
            ->orderBy('mata_kuliah.kode_mk', 'ASC')
            ->findAll();
    }
}
