@extends('layouts.app')
@section('title', 'Editar Tutor - Clínica Veterinária')

@section('content')
    <div class="max-w-xl mx-auto">
        <h1 class="text-2xl font-bold mb-6 text-gray-800">Editar Tutor</h1>
        <form action="{{ route('tutors.update', $tutor) }}" method="POST">
            @csrf
            @method('PUT')
            @include('tutors._form')
        </form>
    </div>
@endsection
