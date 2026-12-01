<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Akademik</title>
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
            background: #eef3ff;
            color: #172554;
            font-family: Arial, sans-serif;
        }

        .card {
            width: min(100%, 440px);
            padding: 36px;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 18px 50px #1e3a8a1a;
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

        input,
        select {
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
            background: #2563eb;
            color: white;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        .errors {
            margin-bottom: 18px;
            padding: 12px 16px;
            border-radius: 10px;
            background: #fef2f2;
            color: #b91c1c;
        }

        .errors ul {
            margin: 0;
            padding-left: 20px;
        }

        .footer {
            margin: 20px 0 0;
            text-align: center;
            color: #64748b;
        }

        a {
            color: #2563eb;
            font-weight: 700;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <main class="card">
        <h1>Buat Akun Akademik</h1>
        <p class="muted">Daftar untuk mengakses Portal Akademik Kampus.</p>
        @if ($errors->any())
            <div class="errors">
                <ul>@foreach ($errors->all() as $error)
                <li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif
        <form method="POST" action="{{ url('/register') }}">
            @csrf
            <label for="name">Nama</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" maxlength="100" required
                autocomplete="name">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required autocomplete="new-password">
            <label for="role">Daftar sebagai</label>
            <select id="role" name="role" required>
                <option value="mahasiswa" @selected(old('role', 'mahasiswa') === 'mahasiswa')>Mahasiswa</option>
                <option value="admin" @selected(old('role') === 'admin')>Admin</option>
            </select>
            <button type="submit">Daftar</button>
        </form>
        <p class="footer">Sudah memiliki akun? <a href="{{ url('/login') }}">Login</a></p>
    </main>
</body>

</html>