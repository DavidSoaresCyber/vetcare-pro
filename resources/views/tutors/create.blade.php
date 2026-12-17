@extends('layouts.app')
@section('title', 'Cadastrar Tutor - Clínica Veterinária')

@section('content')
    <div class="max-w-xl mx-auto">
        <h1 class="text-2xl font-bold mb-6 text-gray-800">Cadastrar Novo Tutor</h1>
        <form action="{{ route('tutors.store') }}" method="POST">
            @csrf
            @include('tutors._form')
        </form>
    </div>
@endsection
