<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DextakUsers extends Model
{
    protected $fillable = [
        'nome',
        'data_nascimento',
        'cep',
        'endereco',
        'rua',
        'bairro',
        'cidade',
        'estado'
    ];
}
