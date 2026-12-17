<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\Tutor;
use Illuminate\Http\Request;

class PetController extends Controller
{
    public function index()
    {
        $pets = Pet::with('tutor')->orderBy('nome')->get();

        return view('pets.index', compact('pets'));
    }

    public function create()
    {
        $tutors = Tutor::orderBy('nome')->get();

        return view('pets.create', compact('tutors'));
    }

    public function store(Request $request)
    {
        Pet::create($this->validated($request));

        return redirect()->route('pets.index')->with('success', 'Pet cadastrado com sucesso!');
    }

    public function edit(Pet $pet)
    {
        $tutors = Tutor::orderBy('nome')->get();

        return view('pets.edit', compact('pet', 'tutors'));
    }

    public function update(Request $request, Pet $pet)
    {
        $pet->update($this->validated($request));

        return redirect()->route('pets.index')->with('success', 'Pet atualizado com sucesso!');
    }

    public function destroy(Pet $pet)
    {
        if ($pet->consultas()->exists()) {
            return redirect()->route('pets.index')
                ->with('error', 'Não é possível excluir: este pet possui consultas registradas.');
        }

        $pet->delete();

        return redirect()->route('pets.index')->with('success', 'Pet excluído com sucesso!');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'tutor_id' => 'required|exists:tutors,id',
            'nome' => 'required|string|max:255',
            'especie' => 'required|string|max:255',
            'raca' => 'nullable|string|max:255',
            'idade' => 'nullable|integer|min:0|max:100',
            'peso' => 'nullable|numeric|min:0|max:9999',
        ]);
    }
}
