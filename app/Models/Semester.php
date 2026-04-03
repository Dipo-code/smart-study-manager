<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'is_active',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function mataKuliahs(){
        return $this->hasMany(MataKuliah::class);
    }

}
