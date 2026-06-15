<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Movimento;

class Acessorio extends Model
{
    protected $fillable = [
        'acessorio_id', 'nome', 'fabricante', 'preco', 'quantidade', 'estoque_minimo', 'compatibilidade', 'material', 'cor', 'garantia'
    ];

    public function movimentos()
    {
        return $this->hasMany(Movimento::class);
    }
}
