@php $input = 'w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500'; @endphp

<div class="mb-4">
    <label class="block text-gray-700 font-bold mb-2">Nome Completo:</label>
    <input type="text" name="nome" value="{{ old('nome', $tutor->nome ?? '') }}" class="{{ $input }}" required>
</div>
<div class="mb-4">
    <label class="block text-gray-700 font-bold mb-2">Telefone:</label>
    <input type="text" name="telefone" value="{{ old('telefone', $tutor->telefone ?? '') }}" class="{{ $input }}" required>
</div>
<div class="mb-4">
    <label class="block text-gray-700 font-bold mb-2">E-mail:</label>
    <input type="email" name="email" value="{{ old('email', $tutor->email ?? '') }}" class="{{ $input }}" required>
</div>
<div class="mb-4">
    <label class="block text-gray-700 font-bold mb-2">Endereço:</label>
    <textarea name="endereco" rows="2" class="{{ $input }}">{{ old('endereco', $tutor->endereco ?? '') }}</textarea>
</div>
<div class="flex justify-between items-center mt-6">
    <a href="{{ route('tutors.index') }}" class="text-gray-600 hover:underline">Voltar</a>
    <button type="submit" class="bg-blue-600 text-white font-bold px-4 py-2 rounded-lg hover:bg-blue-700 transition">Salvar Tutor</button>
</div>
