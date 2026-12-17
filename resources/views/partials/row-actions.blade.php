<div class="flex items-center justify-center gap-3">
    <a href="{{ route($resource . '.edit', $model) }}" class="text-blue-600 hover:underline">Editar</a>
    <form action="{{ route($resource . '.destroy', $model) }}" method="POST"
          onsubmit="return confirm('Tem certeza que deseja excluir este registro?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="text-red-600 hover:underline">Excluir</button>
    </form>
</div>
