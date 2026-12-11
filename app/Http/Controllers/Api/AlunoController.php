<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAlunoRequest;
use App\Http\Requests\UpdateAlunoRequest;
use App\Http\Resources\AlunoResource;
use App\Models\Aluno;
use Illuminate\Http\Request;

class AlunoController extends Controller
{
    public function index(Request $request)
    {
        $alunos = Aluno::query()
            ->when($request->nome, function ($query, $nome) {
                $query->where('nome', 'like', "%{$nome}%");
            })
            ->orderBy('nome')
            ->paginate(10);

        return AlunoResource::collection($alunos);
    }

    public function store(StoreAlunoRequest $request)
    {
        $aluno = Aluno::create($request->validated());

        return (new AlunoResource($aluno))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Aluno $aluno)
    {
        return new AlunoResource($aluno);
    }

    public function update(UpdateAlunoRequest $request, Aluno $aluno)
    {
        $aluno->update($request->validated());

        return new AlunoResource($aluno);
    }

    public function destroy(Aluno $aluno)
    {
        $aluno->delete();

        return response()->noContent();
    }
}
