@extends('layouts.app')
@section('title', 'Editar Doença')

@section('content')
    <div class="max-w-xl mx-auto">
        <h1 class="text-2xl font-bold mb-6 text-gray-800">Editar Doença</h1>
        <form action="{{ route('doencas.update', $doenca) }}" method="POST">
            @csrf
            @method('PUT')
            @include('doencas._form')
        </form>
    </div>
@endsection
