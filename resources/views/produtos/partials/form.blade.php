<div class="grid">
    <div><label for="nome">Nome</label><input id="nome" name="nome" value="{{ old('nome', $produto->nome ?? '') }}" required>@error('nome')<div class="error">{{ $message }}</div>@enderror</div>
    <div><label for="tipo">Tipo</label><select id="tipo" name="tipo"><option value="produto" @selected(old('tipo', $produto->tipo ?? 'produto') === 'produto')>Produto</option></select>@error('tipo')<div class="error">{{ $message }}</div>@enderror</div>
    <div><label for="categoria_id">Categoria</label><select id="categoria_id" name="categoria_id" required>@foreach($categorias as $categoria)<option value="{{ $categoria->id }}" @selected((int) old('categoria_id', $produto->categoria_id ?? 0) === $categoria->id)>{{ $categoria->nome }}</option>@endforeach</select>@error('categoria_id')<div class="error">{{ $message }}</div>@enderror</div>
    <div><label for="preco">Preço</label><input id="preco" name="preco" type="number" step="0.01" min="0" value="{{ old('preco', $produto->preco ?? 0) }}" required>@error('preco')<div class="error">{{ $message }}</div>@enderror</div>
    <div><label for="status">Status</label><select id="status" name="status"><option value="disponivel" @selected(old('status', $produto->status ?? '') === 'disponivel')>Disponível</option><option value="indisponivel" @selected(old('status', $produto->status ?? '') === 'indisponivel')>Indisponível</option></select>@error('status')<div class="error">{{ $message }}</div>@enderror</div>
    <div><label for="estoque">Estoque</label><input id="estoque" name="estoque" type="number" min="0" value="{{ old('estoque', $produto->estoque ?? 0) }}" required>@error('estoque')<div class="error">{{ $message }}</div>@enderror</div>
</div>
<label for="descricao">Descrição</label>
<textarea id="descricao" name="descricao" rows="4" required>{{ old('descricao', $produto->descricao ?? '') }}</textarea>
@error('descricao')<div class="error">{{ $message }}</div>@enderror
