@extends('layouts.app')
@section('title', 'Editar Veterinário')

@section('content')
    <div class="max-w-xl mx-auto">
        <h1 class="text-2xl font-bold mb-6 text-gray-800">Editar Veterinário</h1>
        <form action="{{ route('veterinarios.update', $veterinario) }}" method="POST">
            @csrf
            @method('PUT')
            @include('veterinarios._form')
        </form>
    </div>
@endsection
