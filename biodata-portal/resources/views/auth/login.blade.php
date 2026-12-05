<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — {{ config('app.name') }}</title>
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --ink: #1e293b;
            --muted: #64748b;
            --line: #e2e8f0;
            --danger: #dc2626;
            --danger-soft: #fee2e2;
            --success-soft: #dcfce7;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 1.5rem;
            font-family: "Segoe UI", system-ui, -apple-system, Roboto, Arial, sans-serif;
            color: var(--ink);
            background: radial-gradient(circle at 15% 15%, #e0e7ff 0%, transparent 45%),
                        radial-gradient(circle at 85% 85%, #ede9fe 0%, transparent 45%),
                        #f8fafc;
        }
        .login-card {
            width: 100%;
            max-width: 920px;
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(30, 41, 59, 0.12);
        }
        .login-hero {
            background: linear-gradient(145deg, #4f46e5 0%, #6d28d9 55%, #7c3aed 100%);
            color: #fff;
            padding: 3rem 2.4rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 2rem;
        }
        .hero-badge {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.18);
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: 1.15rem;
            letter-spacing: 0.03em;
        }
        .login-hero h1 { font-size: 1.7rem; line-height: 1.25; margin: 0 0 0.6rem; }
        .login-hero p { margin: 0; color: rgba(255, 255, 255, 0.85); font-size: 0.92rem; }
        .hero-points { display: grid; gap: 0.55rem; font-size: 0.86rem; color: rgba(255, 255, 255, 0.9); }
        .hero-points span::before { content: "✓"; margin-right: 0.5rem; font-weight: 700; }
        .login-form { padding: 2.6rem 2.4rem; display: flex; flex-direction: column; justify-content: center; }
        .login-form h2 { margin: 0 0 0.3rem; font-size: 1.4rem; }
        .login-form .sub { margin: 0 0 1.5rem; color: var(--muted); font-size: 0.9rem; }
        .field { display: flex; flex-direction: column; gap: 0.35rem; margin-bottom: 1.05rem; }
        label { font-weight: 600; font-size: 0.86rem; }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 0.7rem 0.8rem;
            border: 1px solid var(--line);
            border-radius: 10px;
            font-size: 0.93rem;
            font-family: inherit;
            transition: 0.15s ease;
        }
        input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
        }
        .row-between { display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
        .remember { display: flex; align-items: center; gap: 0.45rem; font-size: 0.85rem; color: var(--muted); }
        .btn {
            width: 100%;
            border: 0;
            border-radius: 10px;
            padding: 0.78rem 1rem;
            font-size: 0.95rem;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            background: var(--primary);
            color: #fff;
            margin-top: 0.4rem;
            transition: 0.15s ease;
        }
        .btn:hover { background: var(--primary-dark); }
        .alert { padding: 0.7rem 0.9rem; border-radius: 9px; font-size: 0.85rem; margin-bottom: 1.1rem; }
        .alert-danger { background: var(--danger-soft); color: #991b1b; }
        .alert-success { background: var(--success-soft); color: #166534; }
        .error-text { color: var(--danger); font-size: 0.78rem; }
        .demo {
            margin-top: 1.3rem;
            padding: 0.7rem 0.9rem;
            border-radius: 9px;
            background: #f1f5f9;
            color: var(--muted);
            font-size: 0.8rem;
            line-height: 1.5;
        }
        .demo strong { color: var(--ink); }
        @media (max-width: 760px) {
            .login-card { grid-template-columns: 1fr; }
            .login-hero { display: none; }
            .login-form { padding: 2rem 1.5rem; }
        }
    </style>
</head>
<body>
    <div class="login-card">
        <aside class="login-hero">
            <div class="hero-badge">PM</div>
            <div>
                <h1>Portal Profil &amp; Biodata Mahasiswa</h1>
                <p>Program Diploma III — kelola data mahasiswa dalam satu tempat.</p>
            </div>
            <div class="hero-points">
                <span>Autentikasi aman dengan hashing password</span>
                <span>Kelola biodata lengkap &amp; foto profil</span>
                <span>Validasi data sisi server</span>
            </div>
        </aside>

        <section class="login-form">
            <h2>Masuk ke Akun</h2>
            <p class="sub">Gunakan Email atau NIM beserta password Anda.</p>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}">
                @csrf

                <div class="field">
                    <label for="login">Email atau NIM</label>
                    <input id="login" type="text" name="login" value="{{ old('login') }}"
                           placeholder="contoh: admin@example.com / 21300001" autofocus autocomplete="username">
                    @error('login')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" placeholder="Masukkan password" autocomplete="current-password">
                    @error('password')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="row-between">
                    <label class="remember">
                        <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                        Ingat saya
                    </label>
                </div>

                <button type="submit" class="btn">Masuk</button>
            </form>

            <div class="demo">
                <strong>Akun demo:</strong><br>
                Email: admin@example.com &nbsp;|&nbsp; NIM: 21300001<br>
                Password: <strong>password</strong>
            </div>
        </section>
    </div>
</body>
</html>
