<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAlunoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => 'sometimes|required|string|max:255',
            'idade' => 'sometimes|required|integer|min:1',
            'instrumento_interesse' => 'sometimes|required|string|max:255',
            'nivel' => 'sometimes|required|string|max:100',
            'responsavel' => 'sometimes|required|string|max:255',
            'contato' => 'sometimes|required|string|max:255',
        ];
    }
}
