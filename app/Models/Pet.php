<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    use HasFactory;

    protected $fillable = ['tutor_id', 'nome', 'especie', 'raca', 'idade', 'peso'];

    public function tutor()
    {
        return $this->belongsTo(Tutor::class);
    }

    public function consultas()
    {
        return $this->hasMany(Consulta::class);
    }
}
