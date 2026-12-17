@extends('layouts.app')
@section('title', 'Lista de Consultas')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Histórico de Consultas</h1>
        <a href="{{ route('consultas.create') }}" class="bg-blue-600 text-white font-bold px-4 py-2 rounded-lg hover:bg-blue-700 transition">Nova Consulta</a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="py-2 px-4 border-b">ID</th>
                    <th class="py-2 px-4 border-b">Data/Hora</th>
                    <th class="py-2 px-4 border-b text-left">Pet (Tutor)</th>
                    <th class="py-2 px-4 border-b text-left">Veterinário</th>
                    <th class="py-2 px-4 border-b text-left">Motivo</th>
                    <th class="py-2 px-4 border-b text-left">Doença</th>
                    <th class="py-2 px-4 border-b">Valor</th>
                    <th class="py-2 px-4 border-b">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($consultas as $consulta)
                    <tr>
                        <td class="py-2 px-4 border-b text-center">{{ $consulta->id }}</td>
                        <td class="py-2 px-4 border-b text-center">{{ $consulta->data_hora->format('d/m/Y H:i') }}</td>
                        <td class="py-2 px-4 border-b">{{ $consulta->pet->nome ?? 'N/A' }} <span class="text-xs text-gray-500">({{ $consulta->pet->tutor->nome ?? '' }})</span></td>
                        <td class="py-2 px-4 border-b">{{ $consulta->veterinario->nome ?? 'N/A' }}</td>
                        <td class="py-2 px-4 border-b">{{ $consulta->motivo }}</td>
                        <td class="py-2 px-4 border-b">{{ $consulta->doenca->nome ?? '-' }}</td>
                        <td class="py-2 px-4 border-b text-center">R$ {{ number_format($consulta->valor, 2, ',', '.') }}</td>
                        <td class="py-2 px-4 border-b">@include('partials.row-actions', ['resource' => 'consultas', 'model' => $consulta])</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="py-4 text-center text-gray-500">Nenhuma consulta cadastrada ainda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
