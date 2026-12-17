@extends('layouts.app')
@section('title', 'Editar Pet - Clínica Veterinária')

@section('content')
    <div class="max-w-xl mx-auto">
        <h1 class="text-2xl font-bold mb-6 text-gray-800">Editar Pet</h1>
        <form action="{{ route('pets.update', $pet) }}" method="POST">
            @csrf
            @method('PUT')
            @include('pets._form')
        </form>
    </div>
@endsection
