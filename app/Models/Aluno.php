<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aluno extends Model
{
    protected $fillable = [
        'nome',
        'idade',
        'instrumento_interesse',
        'nivel',
        'responsavel',
        'contato'
    ];
}
