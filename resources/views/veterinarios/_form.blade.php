@php $input = 'w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500'; @endphp

<div class="mb-4">
    <label class="block text-gray-700 font-bold mb-2">Nome:</label>
    <input type="text" name="nome" value="{{ old('nome', $veterinario->nome ?? '') }}" class="{{ $input }}" required>
</div>
<div class="mb-4">
    <label class="block text-gray-700 font-bold mb-2">CRMV:</label>
    <input type="text" name="crmv" value="{{ old('crmv', $veterinario->crmv ?? '') }}" placeholder="Ex: CRMV-PE 1234" class="{{ $input }}" required>
</div>
<div class="mb-4">
    <label class="block text-gray-700 font-bold mb-2">Especialidade:</label>
    <input type="text" name="especialidade" value="{{ old('especialidade', $veterinario->especialidade ?? '') }}" placeholder="Ex: Cirurgia, Clínica Geral..." class="{{ $input }}">
</div>
<div class="mb-4">
    <label class="block text-gray-700 font-bold mb-2">Telefone:</label>
    <input type="text" name="telefone" value="{{ old('telefone', $veterinario->telefone ?? '') }}" class="{{ $input }}">
</div>
<div class="flex justify-between items-center mt-6">
    <a href="{{ route('veterinarios.index') }}" class="text-gray-600 hover:underline">Voltar</a>
    <button type="submit" class="bg-blue-600 text-white font-bold px-4 py-2 rounded-lg hover:bg-blue-700 transition">Salvar Veterinário</button>
</div>
