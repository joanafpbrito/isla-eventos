@if($errors->any())
    <x-alerta tipo="erro">
        <strong>Corrige os seguintes erros:</strong>

        <ul>
            @foreach ($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    </x-alerta>
@endif

<form method="POST" action="{{ 
    $evento->exists
        ? route('eventos.update', $evento)
        : route('eventos.store')}}" 
    class="formulario" novalidate>
    @csrf
    @if ($evento->exists)
        @method('PUT')
    @endif
    <label for="titulo">Título:</label>
    <input type="text" id="titulo" name="titulo" value="{{ old('titulo'), $evento->titulo }}">
    @error('titulo') <p class="erro">{{ $message }}</p>@enderror

    <label for="tipo_id">Tipo</label>
    <select id="tipo_id" name="tipo_id">
        <option value="">Escolhe um tipo</option>
            @foreach ($tipos as $tipo)
                <option value="{{ $tipo->id }}"
                    @selected(old('tipo_id', $evento->tipo_id) == $tipo->id)>
                    {{ $tipo->nome }}
                </option>
            @endforeach
    </select>
    @error('tipo_id')
        <p class="erro">{{ $message }}</p>
    @enderror

    <label for="data">Data:</label>
    <input type="date" id="data" name="data" value="{{ old('data', $evento->data?->format('Y-m-d')) }}">
    @error('data')
        <p class="erro">{{ $message }}</p>
    @enderror

    <label for="local">Local:</label>
    <input type="text" id="local" name="local" value="{{ old('local', $evento->local) }}">
    @error('local')
        <p class="erro">{{ $message }}</p>
    @enderror

    <label for="vagas">Vagas:</label>
    <input type="number" id="vagas" name="vagas" value="{{ old('vagas', $evento->vagas) }}">
    @error('vagas')
        <p class="erro">{{ $message }}</p>
    @enderror

    <label for="descricao">Descrição:</label>
    <textarea id="descricao" name="descricao" rows="5">{{ old('descricao', $evento->descricao) }}</textarea>
    @error('descricao')
        <p class="erro">{{ $message }}</p>
    @enderror

    
    <button type="submit" class="botao">
        {{ $evento->exists ? 'Guardar Alterações' : 'Criar evento' }}
    </button>
    <button type="reset" class="botao">Limpar</button>
</form>