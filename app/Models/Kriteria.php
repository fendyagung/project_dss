<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kriteria extends Model
{
    protected $table = 'kriteria';

    protected $fillable = ['kode', 'nama', 'jenis', 'bobot'];

    public function parameter(): HasMany
    {
        return $this->hasMany(Parameter::class, 'kriteria_id');
    }
}
