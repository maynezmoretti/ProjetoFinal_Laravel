@php
    $selectedProdutos = collect(old('produtos', isset($agendamento) ? $agendamento->produtos->map(fn($p) => ['id' => $p->id, 'quantidade' => $p->pivot->quantidade])->all() : []))->keyBy('id');
    $selectedServicos = collect(old('servicos', isset($agendamento) ? $agendamento->servicos->map(fn($s) => ['id' => $s->id, 'quantidade' => $s->pivot->quantidade])->all() : []))->keyBy('id');
@endphp
<div class="grid">
    <div>
        <label for="contratante_id">Contratante</label>
        <select id="contratante_id" name="contratante_id" required>
            <option value="">Selecione</option>
            @foreach($contratantes as $contratante)
                <option value="{{ $contratante->id }}" @selected((int) old('contratante_id', $agendamento->contratante_id ?? 0) === $contratante->id)>{{ $contratante->nome }}</option>
            @endforeach
        </select>
        @error('contratante_id')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div>
        <label for="data_evento">Data do evento</label>
        <input id="data_evento" name="data_evento" type="date" value="{{ old('data_evento', isset($agendamento) ? $agendamento->data_evento?->format('Y-m-d') : '') }}" required>
        @error('data_evento')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div>
        <label for="horario">Horário</label>
        <input id="horario" name="horario" type="time" value="{{ old('horario', isset($agendamento) ? \Illuminate\Support\Str::of($agendamento->horario)->substr(0,5) : '') }}" required>
        @error('horario')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div>
        <label for="status">Status</label>
        <select id="status" name="status" required>
            @foreach($statusOptions as $status)
                <option value="{{ $status->value }}" @selected(old('status', isset($agendamento) ? $agendamento->status->value : 'pendente') === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </select>
        @error('status')<div class="error">{{ $message }}</div>@enderror
    </div>
</div>

<h2>Produtos</h2>
<table>
    <thead><tr><th>Selecionar</th><th>Produto</th><th>Preço</th><th>Qtd</th></tr></thead>
    <tbody>
    @foreach($produtos as $i => $produto)
        @php $sel = $selectedProdutos->get($produto->id); @endphp
        <tr>
            <td><input type="checkbox" class="item-check" data-target="produto-qtd-{{ $produto->id }}" @checked((bool) $sel)></td>
            <td>{{ $produto->nome }} <span class="muted">({{ $produto->categoria?->nome }})</span>
                <input type="hidden" name="produtos[{{ $i }}][id]" value="{{ $produto->id }}" @disabled(! $sel) class="produto-id-{{ $produto->id }}">
            </td>
            <td data-price="{{ $produto->preco }}">R$ {{ number_format((float) $produto->preco, 2, ',', '.') }}</td>
            <td><input id="produto-qtd-{{ $produto->id }}" class="item-qtd" type="number" min="1" name="produtos[{{ $i }}][quantidade]" value="{{ $sel['quantidade'] ?? 1 }}" @disabled(! $sel)></td>
        </tr>
    @endforeach
    </tbody>
</table>

<h2>Serviços</h2>
<table>
    <thead><tr><th>Selecionar</th><th>Serviço</th><th>Preço</th><th>Qtd</th></tr></thead>
    <tbody>
    @foreach($servicos as $i => $servico)
        @php $sel = $selectedServicos->get($servico->id); @endphp
        <tr>
            <td><input type="checkbox" class="item-check" data-target="servico-qtd-{{ $servico->id }}" @checked((bool) $sel)></td>
            <td>{{ $servico->nome }} <span class="muted">({{ $servico->categoria?->nome }})</span>
                <input type="hidden" name="servicos[{{ $i }}][id]" value="{{ $servico->id }}" @disabled(! $sel) class="servico-id-{{ $servico->id }}">
            </td>
            <td data-price="{{ $servico->preco }}">R$ {{ number_format((float) $servico->preco, 2, ',', '.') }}</td>
            <td><input id="servico-qtd-{{ $servico->id }}" class="item-qtd" type="number" min="1" name="servicos[{{ $i }}][quantidade]" value="{{ $sel['quantidade'] ?? 1 }}" @disabled(! $sel)></td>
        </tr>
    @endforeach
    </tbody>
</table>

<p><strong>Valor total estimado:</strong> R$ <span id="valor-total">0,00</span></p>

<script>
function atualizarTotal() {
    let total = 0;
    document.querySelectorAll('tr').forEach(function (row) {
        const check = row.querySelector('.item-check');
        const qty = row.querySelector('.item-qtd');
        const priceCell = row.querySelector('[data-price]');
        if (!check || !qty || !priceCell || !check.checked) return;
        total += parseFloat(priceCell.dataset.price || '0') * parseInt(qty.value || '1', 10);
    });
    document.getElementById('valor-total').textContent = total.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
}

document.querySelectorAll('.item-check').forEach(function (check) {
    check.addEventListener('change', function () {
        const row = check.closest('tr');
        const qty = row.querySelector('.item-qtd');
        const hiddenId = row.querySelector('input[type="hidden"]');
        qty.disabled = !check.checked;
        hiddenId.disabled = !check.checked;
        atualizarTotal();
    });
});
document.querySelectorAll('.item-qtd').forEach(function (qty) {
    qty.addEventListener('input', atualizarTotal);
});
atualizarTotal();
</script>
