<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Desa extends Model
{
    protected $table = 'desa';

    protected $fillable = ['kode', 'kecamatan', 'nama', 'c1', 'c2', 'c3', 'c4', 'c5', 'c6'];
}
