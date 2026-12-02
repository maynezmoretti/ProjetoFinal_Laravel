<div class="grid">
    <div><label for="nome">Nome</label><input id="nome" name="nome" value="{{ old('nome', $servico->nome ?? '') }}" required>@error('nome')<div class="error">{{ $message }}</div>@enderror</div>
    <div><label for="tipo">Tipo</label><select id="tipo" name="tipo"><option value="servico" @selected(old('tipo', $servico->tipo ?? 'servico') === 'servico')>Serviço</option></select>@error('tipo')<div class="error">{{ $message }}</div>@enderror</div>
    <div><label for="categoria_id">Categoria</label><select id="categoria_id" name="categoria_id" required>@foreach($categorias as $categoria)<option value="{{ $categoria->id }}" @selected((int) old('categoria_id', $servico->categoria_id ?? 0) === $categoria->id)>{{ $categoria->nome }}</option>@endforeach</select>@error('categoria_id')<div class="error">{{ $message }}</div>@enderror</div>
    <div><label for="preco">Preço</label><input id="preco" name="preco" type="number" step="0.01" min="0" value="{{ old('preco', $servico->preco ?? 0) }}" required>@error('preco')<div class="error">{{ $message }}</div>@enderror</div>
    <div><label for="status">Status</label><select id="status" name="status"><option value="disponivel" @selected(old('status', $servico->status ?? '') === 'disponivel')>Disponível</option><option value="indisponivel" @selected(old('status', $servico->status ?? '') === 'indisponivel')>Indisponível</option></select>@error('status')<div class="error">{{ $message }}</div>@enderror</div>
    <div><label for="duracao_minutos">Duração (min)</label><input id="duracao_minutos" name="duracao_minutos" type="number" min="0" value="{{ old('duracao_minutos', $servico->duracao_minutos ?? 0) }}" required>@error('duracao_minutos')<div class="error">{{ $message }}</div>@enderror</div>
</div>
<label for="descricao">Descrição</label>
<textarea id="descricao" name="descricao" rows="4" required>{{ old('descricao', $servico->descricao ?? '') }}</textarea>
@error('descricao')<div class="error">{{ $message }}</div>@enderror
