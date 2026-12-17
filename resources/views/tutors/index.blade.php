@extends('layouts.app')
@section('title', 'Lista de Tutores - Clínica Veterinária')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Lista de Tutores</h1>
        <a href="{{ route('tutors.create') }}" class="bg-blue-600 text-white font-bold px-4 py-2 rounded-lg hover:bg-blue-700 transition">Novo Tutor</a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="py-2 px-4 border-b">ID</th>
                    <th class="py-2 px-4 border-b text-left">Nome</th>
                    <th class="py-2 px-4 border-b">Telefone</th>
                    <th class="py-2 px-4 border-b text-left">E-mail</th>
                    <th class="py-2 px-4 border-b text-left">Endereço</th>
                    <th class="py-2 px-4 border-b">Pets</th>
                    <th class="py-2 px-4 border-b">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tutors as $tutor)
                    <tr>
                        <td class="py-2 px-4 border-b text-center">{{ $tutor->id }}</td>
                        <td class="py-2 px-4 border-b">{{ $tutor->nome }}</td>
                        <td class="py-2 px-4 border-b text-center">{{ $tutor->telefone }}</td>
                        <td class="py-2 px-4 border-b">{{ $tutor->email }}</td>
                        <td class="py-2 px-4 border-b">{{ $tutor->endereco ?? '-' }}</td>
                        <td class="py-2 px-4 border-b text-center">{{ $tutor->pets_count }}</td>
                        <td class="py-2 px-4 border-b">@include('partials.row-actions', ['resource' => 'tutors', 'model' => $tutor])</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-4 text-center text-gray-500">Nenhum tutor cadastrado ainda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
