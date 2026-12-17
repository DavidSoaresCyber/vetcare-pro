@extends('layouts.app')
@section('title', 'Lista de Doenças')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Lista de Doenças</h1>
        <a href="{{ route('doencas.create') }}" class="bg-blue-600 text-white font-bold px-4 py-2 rounded-lg hover:bg-blue-700 transition">Nova Doença</a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="py-2 px-4 border-b">ID</th>
                    <th class="py-2 px-4 border-b text-left">Nome</th>
                    <th class="py-2 px-4 border-b text-left">Descrição</th>
                    <th class="py-2 px-4 border-b">Consultas</th>
                    <th class="py-2 px-4 border-b">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($doencas as $doenca)
                    <tr>
                        <td class="py-2 px-4 border-b text-center">{{ $doenca->id }}</td>
                        <td class="py-2 px-4 border-b font-semibold">{{ $doenca->nome }}</td>
                        <td class="py-2 px-4 border-b">{{ $doenca->descricao ?? '-' }}</td>
                        <td class="py-2 px-4 border-b text-center">{{ $doenca->consultas_count }}</td>
                        <td class="py-2 px-4 border-b">@include('partials.row-actions', ['resource' => 'doencas', 'model' => $doenca])</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-4 text-center text-gray-500">Nenhuma doença cadastrada ainda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
