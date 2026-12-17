<?php

namespace App\Http\Controllers;

use App\Models\Veterinario;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VeterinarioController extends Controller
{
    public function index()
    {
        $veterinarios = Veterinario::orderBy('nome')->get();

        return view('veterinarios.index', compact('veterinarios'));
    }

    public function create()
    {
        return view('veterinarios.create');
    }

    public function store(Request $request)
    {
        Veterinario::create($this->validated($request));

        return redirect()->route('veterinarios.index')->with('success', 'Veterinário cadastrado com sucesso!');
    }

    public function edit(Veterinario $veterinario)
    {
        return view('veterinarios.edit', compact('veterinario'));
    }

    public function update(Request $request, Veterinario $veterinario)
    {
        $veterinario->update($this->validated($request, $veterinario));

        return redirect()->route('veterinarios.index')->with('success', 'Veterinário atualizado com sucesso!');
    }

    public function destroy(Veterinario $veterinario)
    {
        if ($veterinario->consultas()->exists()) {
            return redirect()->route('veterinarios.index')
                ->with('error', 'Não é possível excluir: este veterinário possui consultas registradas.');
        }

        $veterinario->delete();

        return redirect()->route('veterinarios.index')->with('success', 'Veterinário excluído com sucesso!');
    }

    private function validated(Request $request, ?Veterinario $veterinario = null): array
    {
        return $request->validate([
            'nome' => 'required|string|max:255',
            'crmv' => ['required', 'string', 'max:50', Rule::unique('veterinarios', 'crmv')->ignore($veterinario?->id)],
            'especialidade' => 'nullable|string|max:255',
            'telefone' => 'nullable|string|max:20',
        ]);
    }
}
