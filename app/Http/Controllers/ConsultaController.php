<?php

namespace App\Http\Controllers;

use App\Models\Consulta;
use App\Models\Doenca;
use App\Models\Pet;
use App\Models\Veterinario;
use Illuminate\Http\Request;

class ConsultaController extends Controller
{
    public function index()
    {
        $consultas = Consulta::with(['pet.tutor', 'veterinario', 'doenca'])
            ->orderByDesc('data_hora')
            ->get();

        return view('consultas.index', compact('consultas'));
    }

    public function create()
    {
        return view('consultas.create', $this->formData());
    }

    public function store(Request $request)
    {
        Consulta::create($this->validated($request));

        return redirect()->route('consultas.index')->with('success', 'Consulta agendada com sucesso!');
    }

    public function edit(Consulta $consulta)
    {
        return view('consultas.edit', $this->formData() + ['consulta' => $consulta]);
    }

    public function update(Request $request, Consulta $consulta)
    {
        $consulta->update($this->validated($request));

        return redirect()->route('consultas.index')->with('success', 'Consulta atualizada com sucesso!');
    }

    public function destroy(Consulta $consulta)
    {
        $consulta->delete();

        return redirect()->route('consultas.index')->with('success', 'Consulta excluída com sucesso!');
    }

    private function formData(): array
    {
        return [
            'pets' => Pet::with('tutor')->orderBy('nome')->get(),
            'veterinarios' => Veterinario::orderBy('nome')->get(),
            'doencas' => Doenca::orderBy('nome')->get(),
        ];
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'veterinario_id' => 'required|exists:veterinarios,id',
            'doenca_id' => 'nullable|exists:doencas,id',
            'data_hora' => 'required|date',
            'motivo' => 'required|string',
            'diagnostico' => 'nullable|string',
            'valor' => 'required|numeric|min:0|max:99999999',
        ]);
    }
}
