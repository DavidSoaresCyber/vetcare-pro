@php $input = 'w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500'; @endphp

<div class="mb-4">
    <label class="block text-gray-700 font-bold mb-2">Pet (Paciente):</label>
    <select name="pet_id" class="{{ $input }}" required>
        <option value="">Selecione o Pet</option>
        @foreach ($pets as $pet)
            <option value="{{ $pet->id }}" @selected(old('pet_id', $consulta->pet_id ?? '') == $pet->id)>
                {{ $pet->nome }} (Tutor: {{ $pet->tutor->nome ?? 'N/A' }})
            </option>
        @endforeach
    </select>
    @if ($pets->isEmpty())
        <p class="text-sm text-amber-600 mt-1">Nenhum pet cadastrado. <a class="underline" href="{{ route('pets.create') }}">Cadastre um pet primeiro</a>.</p>
    @endif
</div>
<div class="mb-4">
    <label class="block text-gray-700 font-bold mb-2">Veterinário Responsável:</label>
    <select name="veterinario_id" class="{{ $input }}" required>
        <option value="">Selecione o Veterinário</option>
        @foreach ($veterinarios as $vet)
            <option value="{{ $vet->id }}" @selected(old('veterinario_id', $consulta->veterinario_id ?? '') == $vet->id)>
                {{ $vet->nome }} (CRMV: {{ $vet->crmv }})
            </option>
        @endforeach
    </select>
    @if ($veterinarios->isEmpty())
        <p class="text-sm text-amber-600 mt-1">Nenhum veterinário cadastrado. <a class="underline" href="{{ route('veterinarios.create') }}">Cadastre um veterinário primeiro</a>.</p>
    @endif
</div>
<div class="mb-4">
    <label class="block text-gray-700 font-bold mb-2">Data e Hora:</label>
    <input type="datetime-local" name="data_hora"
           value="{{ old('data_hora', isset($consulta) ? $consulta->data_hora->format('Y-m-d\TH:i') : '') }}"
           class="{{ $input }}" required>
</div>
<div class="mb-4">
    <label class="block text-gray-700 font-bold mb-2">Motivo da Consulta:</label>
    <textarea name="motivo" rows="2" class="{{ $input }}" required>{{ old('motivo', $consulta->motivo ?? '') }}</textarea>
</div>
<div class="mb-4">
    <label class="block text-gray-700 font-bold mb-2">Doença (Opcional):</label>
    <select name="doenca_id" class="{{ $input }}">
        <option value="">Nenhuma / a definir</option>
        @foreach ($doencas as $doenca)
            <option value="{{ $doenca->id }}" @selected(old('doenca_id', $consulta->doenca_id ?? '') == $doenca->id)>{{ $doenca->nome }}</option>
        @endforeach
    </select>
</div>
<div class="mb-4">
    <label class="block text-gray-700 font-bold mb-2">Diagnóstico (Opcional):</label>
    <textarea name="diagnostico" rows="2" class="{{ $input }}">{{ old('diagnostico', $consulta->diagnostico ?? '') }}</textarea>
</div>
<div class="mb-4">
    <label class="block text-gray-700 font-bold mb-2">Valor (R$):</label>
    <input type="number" step="0.01" min="0" name="valor" value="{{ old('valor', $consulta->valor ?? '') }}" placeholder="Ex: 150.00" class="{{ $input }}" required>
</div>
<div class="flex justify-between items-center mt-6">
    <a href="{{ route('consultas.index') }}" class="text-gray-600 hover:underline">Voltar</a>
    <button type="submit" class="bg-blue-600 text-white font-bold px-4 py-2 rounded-lg hover:bg-blue-700 transition">Salvar Consulta</button>
</div>
