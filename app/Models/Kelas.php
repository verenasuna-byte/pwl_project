<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model

    public function ListJam(){
        return $this->belongsTo(MataKuliah::class, 'kode_mata_kuliah');
    }
    
    public function matakuliah(){
        return $this->belongsTo(MataKuliah::class, 'kode_mata_kuliah');
    }

    public function dosen(){
        return $this->belongsTo(Dosen::class, '(kode_dosen');
    }
