@extends('layouts.app')
@section('title', 'Editar Consulta')

@section('content')
    <div class="max-w-xl mx-auto">
        <h1 class="text-2xl font-bold mb-6 text-gray-800">Editar Consulta</h1>
        <form action="{{ route('consultas.update', $consulta) }}" method="POST">
            @csrf
            @method('PUT')
            @include('consultas._form')
        </form>
    </div>
@endsection
