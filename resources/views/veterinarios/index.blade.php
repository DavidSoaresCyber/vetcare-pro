@extends('layouts.app')
@section('title', 'Lista de Veterinários')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Lista de Veterinários</h1>
        <a href="{{ route('veterinarios.create') }}" class="bg-blue-600 text-white font-bold px-4 py-2 rounded-lg hover:bg-blue-700 transition">Novo Veterinário</a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="py-2 px-4 border-b">ID</th>
                    <th class="py-2 px-4 border-b text-left">Nome</th>
                    <th class="py-2 px-4 border-b">CRMV</th>
                    <th class="py-2 px-4 border-b">Especialidade</th>
                    <th class="py-2 px-4 border-b">Telefone</th>
                    <th class="py-2 px-4 border-b">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($veterinarios as $vet)
                    <tr>
                        <td class="py-2 px-4 border-b text-center">{{ $vet->id }}</td>
                        <td class="py-2 px-4 border-b font-semibold">{{ $vet->nome }}</td>
                        <td class="py-2 px-4 border-b text-center">{{ $vet->crmv }}</td>
                        <td class="py-2 px-4 border-b text-center">{{ $vet->especialidade ?? '-' }}</td>
                        <td class="py-2 px-4 border-b text-center">{{ $vet->telefone ?? '-' }}</td>
                        <td class="py-2 px-4 border-b">@include('partials.row-actions', ['resource' => 'veterinarios', 'model' => $vet])</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-4 text-center text-gray-500">Nenhum veterinário cadastrado ainda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
