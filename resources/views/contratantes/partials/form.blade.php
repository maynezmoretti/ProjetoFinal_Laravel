<div class="grid">
    <div>
        <label for="nome">Nome</label>
        <input id="nome" name="nome" type="text" value="{{ old('nome', $contratante->nome ?? '') }}" required>
        @error('nome') <div class="error">{{ $message }}</div> @enderror
    </div>
    <div>
        <label for="cpf_cnpj">CPF/CNPJ</label>
        <input id="cpf_cnpj" name="cpf_cnpj" type="text" value="{{ old('cpf_cnpj', $contratante->cpf_cnpj ?? '') }}" required>
        @error('cpf_cnpj') <div class="error">{{ $message }}</div> @enderror
    </div>
    <div>
        <label for="telefone">Telefone</label>
        <input id="telefone" name="telefone" type="text" value="{{ old('telefone', $contratante->telefone ?? '') }}" required>
        @error('telefone') <div class="error">{{ $message }}</div> @enderror
    </div>
    <div>
        <label for="email">E-mail</label>
        <input id="email" name="email" type="email" value="{{ old('email', $contratante->email ?? '') }}" required>
        @error('email') <div class="error">{{ $message }}</div> @enderror
    </div>
    <div>
        <label for="numero_convidados">Número de convidados</label>
        <input id="numero_convidados" name="numero_convidados" type="number" min="1" value="{{ old('numero_convidados', $contratante->numero_convidados ?? 1) }}" required>
        @error('numero_convidados') <div class="error">{{ $message }}</div> @enderror
    </div>
</div>
