<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Akademik</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 48px 20px;
            background: #eef3ff;
            color: #172554;
            font-family: Arial, sans-serif;
        }

        main {
            max-width: 760px;
            margin: auto;
            padding: 36px;
            border-radius: 20px;
            background: white;
            box-shadow: 0 18px 50px #1e3a8a1a;
        }

        h1 {
            margin-top: 0;
        }

        .info {
            color: #475569;
            line-height: 1.8;
        }

        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            background:
                {{ Auth::user()->role === 'admin' ? '#dbeafe' : '#dcfce7' }}
            ;
            color:
                {{ Auth::user()->role === 'admin' ? '#1d4ed8' : '#15803d' }}
            ;
            font-weight: 700;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 26px;
        }

        .button {
            display: inline-block;
            padding: 12px 16px;
            border: 0;
            border-radius: 10px;
            background: #2563eb;
            color: white;
            font: inherit;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .secondary {
            background: #475569;
        }
    </style>
</head>

<body>
    <main>
        <h1>Dashboard Portal Akademik</h1>
        <p>Selamat datang, <strong>{{ Auth::user()->name }}</strong>.</p>
        <div class="info">
            <div>Email: {{ Auth::user()->email }}</div>
            <div>Role: <span class="badge">{{ ucfirst(Auth::user()->role) }}</span></div>
        </div>
        <nav class="actions">
            <a class="button" href="{{ url('/panel-admin') }}">Panel Admin</a>
            <a class="button" href="{{ url('/krs-mahasiswa') }}">KRS Mahasiswa</a>
            <form method="POST" action="{{ url('/logout') }}">
                @csrf
                <button class="button secondary" type="submit">Logout</button>
            </form>
        </nav>
    </main>
</body>

</html>