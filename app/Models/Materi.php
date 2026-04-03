<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    protected $fillable = [
        'mata_kuliah_id',
        'nama',
        'file',
    ];

    public function mataKuliah(){
        return $this->belongsTo(MataKuliah::class);
    }

}
