<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $fillable = [
        'mata_kuliah_id',
        'judul',
        'deskripsi',
        'deadline',
        'status',
    ];

    public function mataKuliah(){
        return $this->belongsTo(MataKuliah::class);
    }

    public function catatan(){
        return $this->hasOne(Catatan::class);
    }
}
