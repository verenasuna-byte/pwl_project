<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    protected $table = 'table_jurusan';

     protected $fillable = [
<<<<<<< HEAD:app/Models/Models/Jurusan.php
        'Nama_Jurusan',
        'Kode_Jurusan'
=======
        'Kode_Jurusan',
        'Nama_Jurusan'
>>>>>>> a8e1eb08b4c6edb67af3c03a1617c3df91fe5dde:app/Models/jurusan.php
    ];
}