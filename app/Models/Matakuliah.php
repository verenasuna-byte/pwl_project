<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matakuliah extends Model
{
    protected $table = 'mata_kuliah';

    protected $fillable = [
        'jurusan',
        'kode_mk',
        'nama_mk',
        'sks',
        'dosen_id'
    ];
}