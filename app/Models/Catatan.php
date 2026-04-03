<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Catatan extends Model
{
    protected $fillable = [
        'tugas_id',
        'isi',
    ];

    public function tugas(){
        return $this->belongsTo(Tugas::class);
    }
}
