<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAlunoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => 'required|string|max:255',
            'idade' => 'required|integer|min:1',
            'instrumento_interesse' => 'required|string|max:255',
            'nivel' => 'required|string|max:100',
            'responsavel' => 'required|string|max:255',
            'contato' => 'required|string|max:255',
        ];
    }
}

