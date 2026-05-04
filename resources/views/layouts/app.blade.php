<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    <style>
        :root { color-scheme: light; --fg: #0f172a; --muted: #64748b; --border: #e2e8f0; --bg: #f8fafc; --card: #fff; --accent: #2563eb; --warn: #b45309; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; color: var(--fg); background: var(--bg); line-height: 1.5; }
        a { color: var(--accent); text-decoration: none; }
        a:hover { text-decoration: underline; }
        header { background: var(--card); border-bottom: 1px solid var(--border); padding: 1rem 1.25rem; display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; }
        header nav { display: flex; gap: 1rem; align-items: center; }
        main { max-width: 1120px; margin: 0 auto; padding: 1.5rem 1.25rem 3rem; }
        .flash { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 1rem; }
        .card { background: var(--card); border: 1px solid var(--border); border-radius: 10px; padding: 1.25rem; margin-bottom: 1.25rem; }
        h1 { font-size: 1.5rem; margin: 0 0 1rem; font-weight: 600; }
        h2 { font-size: 1.125rem; margin: 0 0 0.75rem; }
        table { width: 100%; border-collapse: collapse; font-size: 0.9375rem; }
        th, td { text-align: left; padding: 0.5rem 0.75rem; border-bottom: 1px solid var(--border); vertical-align: top; }
        .table-scroll { overflow-x: auto; margin: 0 -0.25rem; }
        .cell-clip { max-width: 11rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .cell-clip-wide { max-width: 14rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        th { font-weight: 600; color: var(--muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.02em; }
        .badge { display: inline-block; padding: 0.125rem 0.5rem; border-radius: 999px; font-size: 0.75rem; font-weight: 600; background: #e2e8f0; color: #334155; }
        .badge.high { background: #fee2e2; color: #991b1b; }
        .badge.escalation { background: #ffedd5; color: var(--warn); }
        .btn { display: inline-block; padding: 0.5rem 0.9rem; border-radius: 8px; font-size: 0.9375rem; font-weight: 600; border: 1px solid var(--border); background: var(--card); color: var(--fg); cursor: pointer; }
        .btn-primary { background: var(--accent); color: #fff; border-color: #1d4ed8; }
        .btn-primary:hover { filter: brightness(1.05); }
        label { display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.25rem; color: #334155; }
        input[type=text], input[type=datetime-local], select, textarea { width: 100%; max-width: 100%; padding: 0.5rem 0.65rem; border: 1px solid var(--border); border-radius: 8px; font: inherit; }
        textarea { min-height: 120px; resize: vertical; }
        .field { margin-bottom: 1rem; }
        .errors { color: #b91c1c; font-size: 0.875rem; margin-top: 0.25rem; }
        .error-summary { background: #fef2f2; border: 1px solid #fecaca; color: #7f1d1d; padding: 0.9rem 1rem; border-radius: 8px; margin-bottom: 1rem; font-size: 0.9375rem; }
        .error-summary ul { margin: 0.4rem 0 0; padding-left: 1.2rem; }
        .error-summary li { margin: 0.15rem 0; }
        .inline-form { display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: flex-end; }
        .inline-form .field { margin-bottom: 0; min-width: 200px; flex: 1; }
        .pagination { margin-top: 1rem; font-size: 0.9375rem; }
        .pagination .disabled { color: var(--muted); }
        .filters { display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: flex-end; margin-bottom: 1rem; }
        .filters .field { margin-bottom: 0; min-width: 140px; }
        .meta { color: var(--muted); font-size: 0.875rem; }
        dl { margin: 0; display: grid; grid-template-columns: 140px 1fr; gap: 0.35rem 1rem; font-size: 0.9375rem; }
        dt { color: var(--muted); font-weight: 600; }
        dd { margin: 0; }
    </style>
    @stack('head')
</head>
<body>
    <header>
        <strong><a href="{{ route('issues.index') }}" style="color:inherit;">Issues</a></strong>
        <nav>
            <a href="{{ route('issues.index') }}">List</a>
            <a href="{{ route('issues.create') }}" class="btn btn-primary" style="text-decoration:none;">New</a>
        </nav>
    </header>
    <main>
        @if (session('status'))
            <div class="flash">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
