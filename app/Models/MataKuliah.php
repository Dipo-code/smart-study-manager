<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MataKuliah extends Model
{
    protected $fillable = [
        'semester_id',
        'name',
    ];

    public function semester(){
        return $this->BelongsTo(Semester::class);
    }

    public function tugas(){
        return $this->hasMany(Tugas::class);
    }

    public function materi(){
        return $this->hasMany(Materi::class);
    }

    public function project(){
        return $this->hasMany(Project::class);
    }

}
