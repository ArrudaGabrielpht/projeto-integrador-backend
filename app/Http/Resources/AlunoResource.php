<?php

declare(strict_types=1);

namespace App\Http\Requests;

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AlunoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'idade' => $this->idade,
            'instrumento_interesse' => $this->instrumento_interesse,
            'nivel' => $this->nivel,
            'responsavel' => $this->responsavel,
            'contato' => $this->contato,
            'criado_em' => $this->created_at,
        ];
    }
}
