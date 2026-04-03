<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'mata_kuliah_id',
        'nama',
        'deskripsi',
        'link',
        'file',
    ];

    public function mataKuliah(){
        return $this->belongsTo(MataKuliah::class);
    }

}
