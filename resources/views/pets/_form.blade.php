@php $input = 'w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500'; @endphp

<div class="mb-4">
    <label class="block text-gray-700 font-bold mb-2">Tutor (Dono):</label>
    <select name="tutor_id" class="{{ $input }}" required>
        <option value="">Selecione um Tutor</option>
        @foreach ($tutors as $tutor)
            <option value="{{ $tutor->id }}" @selected(old('tutor_id', $pet->tutor_id ?? '') == $tutor->id)>
                {{ $tutor->nome }} (Tel: {{ $tutor->telefone }})
            </option>
        @endforeach
    </select>
    @if ($tutors->isEmpty())
        <p class="text-sm text-amber-600 mt-1">Nenhum tutor cadastrado. <a class="underline" href="{{ route('tutors.create') }}">Cadastre um tutor primeiro</a>.</p>
    @endif
</div>
<div class="mb-4">
    <label class="block text-gray-700 font-bold mb-2">Nome do Pet:</label>
    <input type="text" name="nome" value="{{ old('nome', $pet->nome ?? '') }}" class="{{ $input }}" required>
</div>
<div class="mb-4">
    <label class="block text-gray-700 font-bold mb-2">Espécie:</label>
    <input type="text" name="especie" value="{{ old('especie', $pet->especie ?? '') }}" placeholder="Ex: Cachorro, Gato..." class="{{ $input }}" required>
</div>
<div class="mb-4">
    <label class="block text-gray-700 font-bold mb-2">Raça:</label>
    <input type="text" name="raca" value="{{ old('raca', $pet->raca ?? '') }}" placeholder="Ex: Poodle, SRD..." class="{{ $input }}">
</div>
<div class="grid grid-cols-2 gap-4 mb-4">
    <div>
        <label class="block text-gray-700 font-bold mb-2">Idade (anos):</label>
        <input type="number" min="0" name="idade" value="{{ old('idade', $pet->idade ?? '') }}" class="{{ $input }}">
    </div>
    <div>
        <label class="block text-gray-700 font-bold mb-2">Peso (kg):</label>
        <input type="number" step="0.01" min="0" name="peso" value="{{ old('peso', $pet->peso ?? '') }}" placeholder="Ex: 5.40" class="{{ $input }}">
    </div>
</div>
<div class="flex justify-between items-center mt-6">
    <a href="{{ route('pets.index') }}" class="text-gray-600 hover:underline">Voltar</a>
    <button type="submit" class="bg-blue-600 text-white font-bold px-4 py-2 rounded-lg hover:bg-blue-700 transition">Salvar Pet</button>
</div>
