<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Professor extends Model{

    protected $fillable = [
        'nome',
        'email',
        'registro',
        'telefone',
    ];
}