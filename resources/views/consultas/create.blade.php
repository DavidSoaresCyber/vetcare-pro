@extends('layouts.app')
@section('title', 'Agendar Consulta')

@section('content')
    <div class="max-w-xl mx-auto">
        <h1 class="text-2xl font-bold mb-6 text-gray-800">Nova Consulta / Atendimento</h1>
        <form action="{{ route('consultas.store') }}" method="POST">
            @csrf
            @include('consultas._form')
        </form>
    </div>
@endsection
