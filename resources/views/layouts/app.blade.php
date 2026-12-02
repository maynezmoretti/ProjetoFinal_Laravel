<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Villa Prime')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f6f6f6; color: #222; }
        header { background: #2f3b2f; color: #fff; padding: 16px 24px; }
        header a { color: #fff; margin-right: 12px; text-decoration: none; font-weight: 600; }
        main { max-width: 1100px; margin: 24px auto; background: #fff; padding: 24px; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border-bottom: 1px solid #ddd; padding: 8px; text-align: left; vertical-align: top; }
        .actions { display: flex; gap: 8px; }
        .btn { display: inline-block; padding: 6px 10px; border: 1px solid #444; background: #eee; color: #222; text-decoration: none; border-radius: 4px; cursor: pointer; }
        .btn-primary { background: #2f3b2f; color: #fff; border-color: #2f3b2f; }
        .alert { padding: 10px 12px; background: #e7f5e7; border: 1px solid #9ac59a; margin-bottom: 16px; }
        .error { color: #b00020; font-size: 0.9rem; }
        label { display: block; margin-top: 10px; font-weight: 600; }
        input, select, textarea { width: 100%; padding: 8px; box-sizing: border-box; margin-top: 4px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px; }
        .muted { color: #666; }
    </style>
</head>
<body>
<header>
    <nav>
        <a href="{{ route('catalogo.index') }}">Catálogo</a>
        <a href="{{ route('contratantes.index') }}">Contratantes</a>
        <a href="{{ route('produtos.index') }}">Produtos</a>
        <a href="{{ route('servicos.index') }}">Serviços</a>
        <a href="{{ route('agendamentos.index') }}">Agendamentos</a>
    </nav>
</header>
<main>
    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert" style="background:#fdecea;border-color:#f5c2c7;">
            <strong>Corrija os erros abaixo.</strong>
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>
