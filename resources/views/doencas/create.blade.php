@extends('layouts.app')
@section('title', 'Cadastrar Doença')

@section('content')
    <div class="max-w-xl mx-auto">
        <h1 class="text-2xl font-bold mb-6 text-gray-800">Cadastrar Nova Doença</h1>
        <form action="{{ route('doencas.store') }}" method="POST">
            @csrf
            @include('doencas._form')
        </form>
    </div>
@endsection
