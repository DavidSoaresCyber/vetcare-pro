@extends('layouts.app')
@section('title', 'Cadastrar Veterinário')

@section('content')
    <div class="max-w-xl mx-auto">
        <h1 class="text-2xl font-bold mb-6 text-gray-800">Cadastrar Novo Veterinário</h1>
        <form action="{{ route('veterinarios.store') }}" method="POST">
            @csrf
            @include('veterinarios._form')
        </form>
    </div>
@endsection
