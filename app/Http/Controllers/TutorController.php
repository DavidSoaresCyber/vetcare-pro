<?php

namespace App\Http\Controllers;

use App\Models\Tutor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TutorController extends Controller
{
    public function index()
    {
        $tutors = Tutor::withCount('pets')->orderBy('nome')->get();

        return view('tutors.index', compact('tutors'));
    }

    public function create()
    {
        return view('tutors.create');
    }

    public function store(Request $request)
    {
        Tutor::create($this->validated($request));

        return redirect()->route('tutors.index')->with('success', 'Tutor cadastrado com sucesso!');
    }

    public function edit(Tutor $tutor)
    {
        return view('tutors.edit', compact('tutor'));
    }

    public function update(Request $request, Tutor $tutor)
    {
        $tutor->update($this->validated($request, $tutor));

        return redirect()->route('tutors.index')->with('success', 'Tutor atualizado com sucesso!');
    }

    public function destroy(Tutor $tutor)
    {
        if ($tutor->pets()->exists()) {
            return redirect()->route('tutors.index')
                ->with('error', 'Não é possível excluir: este tutor possui pets cadastrados. Remova os pets primeiro.');
        }

        $tutor->delete();

        return redirect()->route('tutors.index')->with('success', 'Tutor excluído com sucesso!');
    }

    private function validated(Request $request, ?Tutor $tutor = null): array
    {
        return $request->validate([
            'nome' => 'required|string|max:255',
            'telefone' => 'required|string|max:20',
            'email' => ['required', 'email', 'max:255', Rule::unique('tutors', 'email')->ignore($tutor?->id)],
            'endereco' => 'nullable|string',
        ]);
    }
}
