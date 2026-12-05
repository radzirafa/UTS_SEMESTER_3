<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Biodata') — {{ config('app.name') }}</title>
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --primary-soft: #eef2ff;
            --ink: #1e293b;
            --muted: #64748b;
            --line: #e2e8f0;
            --bg: #f8fafc;
            --success: #16a34a;
            --success-soft: #dcfce7;
            --danger: #dc2626;
            --danger-soft: #fee2e2;
            --radius: 14px;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", system-ui, -apple-system, Roboto, Arial, sans-serif;
            background: var(--bg);
            color: var(--ink);
            line-height: 1.55;
        }
        a { color: var(--primary); text-decoration: none; }
        a:hover { text-decoration: underline; }
        .navbar {
            background: #fff;
            border-bottom: 1px solid var(--line);
            position: sticky;
            top: 0;
            z-index: 20;
        }
        .navbar-inner {
            max-width: 1120px;
            margin: 0 auto;
            padding: 0.85rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-weight: 700;
            font-size: 1.05rem;
            color: var(--ink);
        }
        .brand:hover { text-decoration: none; }
        .brand-badge {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary), #7c3aed);
            color: #fff;
            display: grid;
            place-items: center;
            font-size: 0.95rem;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .nav-links a { color: var(--muted); font-weight: 600; font-size: 0.92rem; }
        .nav-links a.active, .nav-links a:hover { color: var(--primary); text-decoration: none; }
        .user-chip {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--primary-soft);
            color: var(--primary-dark);
            padding: 0.35rem 0.7rem;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .container {
            max-width: 1120px;
            margin: 0 auto;
            padding: 1.75rem 1.25rem 3rem;
        }
        .page-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.4rem;
        }
        .page-head h1 { margin: 0; font-size: 1.6rem; }
        .page-head p { margin: 0.25rem 0 0; color: var(--muted); font-size: 0.92rem; }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            border: 1px solid transparent;
            border-radius: 10px;
            padding: 0.62rem 1.1rem;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
            transition: 0.15s ease;
            text-decoration: none;
            white-space: nowrap;
        }
        .btn:hover { text-decoration: none; }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-light { background: #fff; color: var(--ink); border-color: var(--line); }
        .btn-light:hover { background: #f1f5f9; }
        .btn-danger { background: var(--danger); color: #fff; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-sm { padding: 0.4rem 0.75rem; font-size: 0.82rem; border-radius: 8px; }
        .alert {
            padding: 0.85rem 1.1rem;
            border-radius: 10px;
            font-size: 0.9rem;
            margin-bottom: 1.2rem;
            border: 1px solid transparent;
        }
        .alert-success { background: var(--success-soft); color: #166534; border-color: #bbf7d0; }
        .alert-danger { background: var(--danger-soft); color: #991b1b; border-color: #fecaca; }
        .alert ul { margin: 0.4rem 0 0; padding-left: 1.2rem; }
        .card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .card-body { padding: 1.4rem; }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(255px, 1fr));
            gap: 1.1rem;
        }
        .biodata-card { display: flex; flex-direction: column; overflow: hidden; }
        .biodata-card .photo {
            height: 150px;
            background: linear-gradient(135deg, #eef2ff, #e0e7ff);
            display: grid;
            place-items: center;
            overflow: hidden;
        }
        .biodata-card .photo img { width: 100%; height: 100%; object-fit: cover; }
        .avatar {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: var(--primary);
            color: #fff;
            display: grid;
            place-items: center;
            font-size: 1.4rem;
            font-weight: 700;
        }
        .biodata-card .content { padding: 1rem 1.1rem 1.1rem; flex: 1; display: flex; flex-direction: column; }
        .biodata-card h3 { margin: 0 0 0.15rem; font-size: 1.02rem; }
        .meta { color: var(--muted); font-size: 0.82rem; margin-bottom: 0.5rem; }
        .badge {
            display: inline-block;
            background: var(--primary-soft);
            color: var(--primary-dark);
            border-radius: 999px;
            padding: 0.2rem 0.6rem;
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.02em;
        }
        .actions { display: flex; gap: 0.45rem; margin-top: 0.9rem; flex-wrap: wrap; }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1.1rem;
        }
        .field { display: flex; flex-direction: column; gap: 0.35rem; }
        .field.full { grid-column: 1 / -1; }
        label { font-weight: 600; font-size: 0.87rem; }
        .req { color: var(--danger); }
        input[type="text"], input[type="password"], input[type="date"], input[type="file"], select, textarea {
            width: 100%;
            padding: 0.62rem 0.75rem;
            border: 1px solid var(--line);
            border-radius: 9px;
            font-size: 0.92rem;
            font-family: inherit;
            background: #fff;
            color: var(--ink);
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.14);
        }
        textarea { resize: vertical; min-height: 90px; }
        .radio-row { display: flex; gap: 1.25rem; padding-top: 0.35rem; }
        .radio-row label { font-weight: 500; display: flex; align-items: center; gap: 0.4rem; }
        .error-text { color: var(--danger); font-size: 0.8rem; }
        .hint { color: var(--muted); font-size: 0.78rem; }
        .photo-preview {
            width: 110px;
            height: 110px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid var(--line);
            margin-top: 0.5rem;
        }
        .form-actions {
            display: flex;
            gap: 0.6rem;
            margin-top: 1.5rem;
            padding-top: 1.25rem;
            border-top: 1px solid var(--line);
            flex-wrap: wrap;
        }
        .detail-grid {
            display: grid;
            grid-template-columns: 240px 1fr;
            gap: 1.8rem;
        }
        .detail-photo {
            width: 100%;
            aspect-ratio: 1;
            border-radius: 14px;
            object-fit: cover;
            border: 1px solid var(--line);
        }
        .detail-photo-empty {
            width: 100%;
            aspect-ratio: 1;
            border-radius: 14px;
            background: linear-gradient(135deg, #eef2ff, #e0e7ff);
            display: grid;
            place-items: center;
        }
        .detail-list { display: grid; gap: 0.9rem; }
        .detail-item { border-bottom: 1px dashed var(--line); padding-bottom: 0.75rem; }
        .detail-item:last-child { border-bottom: 0; }
        .detail-item .label { font-size: 0.76rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--muted); font-weight: 700; }
        .detail-item .value { font-size: 0.98rem; margin-top: 0.15rem; }
        .empty {
            text-align: center;
            padding: 3rem 1.5rem;
            color: var(--muted);
        }
        .empty h3 { color: var(--ink); margin-bottom: 0.35rem; }
        .pagination { margin-top: 1.5rem; }
        .pagination svg { width: 16px; height: 16px; }
        .pagination nav { display: flex; justify-content: center; }
        .pagination span, .pagination a {
            display: inline-block;
            padding: 0.35rem 0.7rem;
            margin: 0 0.15rem;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #fff;
            font-size: 0.85rem;
        }
        .pagination span[aria-current="page"] { background: var(--primary); color: #fff; border-color: var(--primary); }
        @media (max-width: 720px) {
            .form-grid, .detail-grid { grid-template-columns: 1fr; }
            .page-head { align-items: flex-start; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar">
        <div class="navbar-inner">
            <a href="{{ route('biodata.index') }}" class="brand">
                <span class="brand-badge">PM</span>
                <span>{{ config('app.name') }}</span>
            </a>
            <div class="nav-links">
                <a href="{{ route('biodata.index') }}" class="{{ request()->routeIs('biodata.*') ? 'active' : '' }}">Daftar Biodata</a>
                <a href="{{ route('biodata.create') }}" class="{{ request()->routeIs('biodata.create') ? 'active' : '' }}">Tambah</a>
                <span class="user-chip">
                    <span>{{ auth()->user()->name }}</span>
                </span>
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali isian Anda.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
