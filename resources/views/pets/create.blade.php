@extends('layouts.app')
@section('title', 'Cadastrar Pet - Clínica Veterinária')

@section('content')
    <div class="max-w-xl mx-auto">
        <h1 class="text-2xl font-bold mb-6 text-gray-800">Cadastrar Novo Pet</h1>
        <form action="{{ route('pets.store') }}" method="POST">
            @csrf
            @include('pets._form')
        </form>
    </div>
@endsection
