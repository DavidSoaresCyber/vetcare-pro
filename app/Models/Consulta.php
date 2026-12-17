<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consulta extends Model
{
    use HasFactory;

    protected $fillable = [
        'pet_id',
        'veterinario_id',
        'doenca_id',
        'data_hora',
        'motivo',
        'diagnostico',
        'valor',
    ];

    protected $casts = [
        'data_hora' => 'datetime',
        'valor' => 'decimal:2',
    ];

    public function pet()
    {
        return $this->belongsTo(Pet::class);
    }

    public function veterinario()
    {
        return $this->belongsTo(Veterinario::class);
    }

    public function doenca()
    {
        return $this->belongsTo(Doenca::class);
    }
}
