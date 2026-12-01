<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login E-Perpustakaan</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            background: #edf8f4;
            color: #123b32;
            font-family: Arial, sans-serif;
        }

        .card {
            width: min(100%, 440px);
            padding: 36px;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 18px 50px #14532d1a;
        }

        h1 {
            margin: 0 0 8px;
            font-size: 28px;
        }

        .muted {
            margin: 0 0 24px;
            color: #64748b;
        }

        label {
            display: block;
            margin: 16px 0 7px;
            font-weight: 700;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font: inherit;
        }

        button {
            width: 100%;
            margin-top: 24px;
            padding: 13px;
            border: 0;
            border-radius: 10px;
            background: #059669;
            color: white;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        .alert {
            margin-bottom: 18px;
            padding: 12px 16px;
            border-radius: 10px;
        }

        .success {
            background: #ecfdf5;
            color: #047857;
        }

        .error {
            background: #fef2f2;
            color: #b91c1c;
        }

        .footer {
            margin: 20px 0 0;
            text-align: center;
            color: #64748b;
        }

        a {
            color: #047857;
            font-weight: 700;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <main class="card">
        <h1>Login Perpustakaan</h1>
        <p class="muted">Masuk untuk mengakses layanan E-Perpustakaan.</p>
        @if (session('sukses'))
        <div class="alert success">{{ session('sukses') }}</div>@endif
        @if ($errors->first())
        <div class="alert error">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ url('/perpus/login') }}">
            @csrf
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password">
            <button type="submit">Login</button>
        </form>
        <p class="footer">Belum memiliki akun? <a href="{{ url('/perpus/register') }}">Daftar sekarang</a></p>
    </main>
</body>

</html>