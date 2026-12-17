@php $input = 'w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500'; @endphp

<div class="mb-4">
    <label class="block text-gray-700 font-bold mb-2">Nome da Doença:</label>
    <input type="text" name="nome" value="{{ old('nome', $doenca->nome ?? '') }}" class="{{ $input }}" required>
</div>
<div class="mb-4">
    <label class="block text-gray-700 font-bold mb-2">Descrição:</label>
    <textarea name="descricao" rows="3" class="{{ $input }}">{{ old('descricao', $doenca->descricao ?? '') }}</textarea>
</div>
<div class="flex justify-between items-center mt-6">
    <a href="{{ route('doencas.index') }}" class="text-gray-600 hover:underline">Voltar</a>
    <button type="submit" class="bg-blue-600 text-white font-bold px-4 py-2 rounded-lg hover:bg-blue-700 transition">Salvar Doença</button>
</div>
