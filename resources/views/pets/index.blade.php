@extends('layouts.app')
@section('title', 'Lista de Pets - Clínica Veterinária')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Lista de Pets</h1>
        <a href="{{ route('pets.create') }}" class="bg-blue-600 text-white font-bold px-4 py-2 rounded-lg hover:bg-blue-700 transition">Novo Pet</a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="py-2 px-4 border-b">ID</th>
                    <th class="py-2 px-4 border-b text-left">Nome do Pet</th>
                    <th class="py-2 px-4 border-b text-left">Tutor</th>
                    <th class="py-2 px-4 border-b">Espécie</th>
                    <th class="py-2 px-4 border-b">Raça</th>
                    <th class="py-2 px-4 border-b">Idade</th>
                    <th class="py-2 px-4 border-b">Peso</th>
                    <th class="py-2 px-4 border-b">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pets as $pet)
                    <tr>
                        <td class="py-2 px-4 border-b text-center">{{ $pet->id }}</td>
                        <td class="py-2 px-4 border-b font-semibold text-gray-800">{{ $pet->nome }}</td>
                        <td class="py-2 px-4 border-b">{{ $pet->tutor->nome ?? 'Sem Tutor' }}</td>
                        <td class="py-2 px-4 border-b text-center">{{ $pet->especie }}</td>
                        <td class="py-2 px-4 border-b text-center">{{ $pet->raca ?? '-' }}</td>
                        <td class="py-2 px-4 border-b text-center">{{ !is_null($pet->idade) ? $pet->idade . ' anos' : '-' }}</td>
                        <td class="py-2 px-4 border-b text-center">{{ !is_null($pet->peso) ? rtrim(rtrim(number_format($pet->peso, 2, ',', ''), '0'), ',') . ' kg' : '-' }}</td>
                        <td class="py-2 px-4 border-b">@include('partials.row-actions', ['resource' => 'pets', 'model' => $pet])</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="py-4 text-center text-gray-500">Nenhum pet cadastrado ainda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
