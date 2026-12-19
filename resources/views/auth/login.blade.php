<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - DuitKu</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.25rem;
            background: #f8fafc;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: #0f172a;
        }
        .auth-card {
            width: 100%;
            max-width: 25rem;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            padding: 1.75rem;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        }
        .auth-title {
            margin: 0 0 0.25rem;
            font-size: 1.35rem;
            font-weight: 800;
        }
        .auth-sub {
            margin: 0 0 1.35rem;
            font-size: 0.875rem;
            color: #64748b;
        }
        .auth-field {
            margin-bottom: 1rem;
        }
        .auth-label {
            display: block;
            margin-bottom: 0.35rem;
            font-size: 0.8125rem;
            font-weight: 600;
            color: #334155;
        }
        .auth-input {
            width: 100%;
            padding: 0.65rem 0.8rem;
            border: 1px solid #cbd5e1;
            border-radius: 0.65rem;
            font-size: 0.9rem;
            color: #0f172a;
            background: #ffffff;
        }
        .auth-input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }
        .auth-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            margin-bottom: 1.25rem;
            font-size: 0.8125rem;
            color: #475569;
        }
        .auth-btn {
            width: 100%;
            padding: 0.72rem 1rem;
            border: 0;
            border-radius: 0.7rem;
            background: #2563eb;
            color: #ffffff;
            font-size: 0.925rem;
            font-weight: 700;
            cursor: pointer;
        }
        .auth-btn:hover { background: #1d4ed8; }
        .auth-error {
            margin-bottom: 1rem;
            padding: 0.7rem 0.85rem;
            border-radius: 0.65rem;
            background: #fff1f2;
            border: 1px solid #fecdd3;
            color: #be123c;
            font-size: 0.8125rem;
        }
        .auth-link {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }
        .auth-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    @include('partials.login-preloader')

    <div class="auth-card">
        <h1 class="auth-title">Masuk ke DuitKu</h1>
        <p class="auth-sub">Kelola kas, kategori, dan pengingat tugas kamu.</p>

        @if ($errors->any())
            <div class="auth-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="auth-field">
                <label for="email" class="auth-label">Email</label>
                <input id="email"
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autofocus
                       autocomplete="username"
                       class="auth-input">
            </div>

            <div class="auth-field">
                <label for="password" class="auth-label">Password</label>
                <input id="password"
                       type="password"
                       name="password"
                       required
                       autocomplete="current-password"
                       class="auth-input">
            </div>

            <div class="auth-row">
                <label style="display:inline-flex;align-items:center;gap:0.4rem;cursor:pointer;">
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span>Ingat saya</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="auth-link">Lupa password?</a>
                @endif
            </div>

            <button type="submit" class="auth-btn">Masuk</button>
        </form>

        @if (Route::has('register'))
            <p style="margin:1.15rem 0 0;text-align:center;font-size:0.8125rem;color:#64748b;">
                Belum punya akun? <a href="{{ route('register') }}" class="auth-link">Daftar</a>
            </p>
        @endif
    </div>
</body>
</html>