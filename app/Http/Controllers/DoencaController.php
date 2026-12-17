<?php

namespace App\Http\Controllers;

use App\Models\Doenca;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DoencaController extends Controller
{
    public function index()
    {
        $doencas = Doenca::withCount('consultas')->orderBy('nome')->get();

        return view('doencas.index', compact('doencas'));
    }

    public function create()
    {
        return view('doencas.create');
    }

    public function store(Request $request)
    {
        Doenca::create($this->validated($request));

        return redirect()->route('doencas.index')->with('success', 'Doença cadastrada com sucesso!');
    }

    public function edit(Doenca $doenca)
    {
        return view('doencas.edit', compact('doenca'));
    }

    public function update(Request $request, Doenca $doenca)
    {
        $doenca->update($this->validated($request, $doenca));

        return redirect()->route('doencas.index')->with('success', 'Doença atualizada com sucesso!');
    }

    public function destroy(Doenca $doenca)
    {
        // As consultas ligadas a ela ficam com doença em branco (nullOnDelete)
        $doenca->delete();

        return redirect()->route('doencas.index')->with('success', 'Doença excluída com sucesso!');
    }

    private function validated(Request $request, ?Doenca $doenca = null): array
    {
        return $request->validate([
            'nome' => ['required', 'string', 'max:255', Rule::unique('doencas', 'nome')->ignore($doenca?->id)],
            'descricao' => 'nullable|string',
        ]);
    }
}
