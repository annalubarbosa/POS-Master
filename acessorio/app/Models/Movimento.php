<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Acessorio;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Movimento extends Model
{
     protected $fillable = [
        'acessorio_id', 'tipo', 'quantidade', 'data_movimentacao' 
    ];

    public function acessorio(): BelongsTo
    {
        return $this->belongsTo(Acessorio::class);
    }
}