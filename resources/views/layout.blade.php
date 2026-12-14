<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bibliothèque')</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f4f6fb;
            color: #2d3748;
        }

        /* Barre de navigation */
        nav {
            background: #1e3a8a;
            padding: 16px 40px;
            display: flex;
            align-items: center;
            gap: 30px;
        }
        nav .logo {
            color: white;
            font-size: 20px;
            font-weight: bold;
            margin-right: auto;
        }
        nav a {
            color: #cbd5e1;
            text-decoration: none;
            font-weight: 500;
        }
        nav a:hover { color: white; }

        /* Contenu */
        .container {
            max-width: 1000px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }
        h1 {
            color: #1e3a8a;
            margin-bottom: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .header h1 { margin-bottom: 0; }

        /* Messages */
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-error   { background: #fee2e2; color: #991b1b; }
        .alert ul { margin-left: 20px; }

        /* Tableau */
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background: #1e3a8a;
            color: white;
            text-align: left;
            padding: 12px;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
        }
        tr:hover td { background: #f8fafc; }
        .empty {
            text-align: center;
            color: #94a3b8;
            font-style: italic;
        }

        /* Boutons */
        .btn {
            display: inline-block;
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
            color: white;
        }
        .btn-add    { background: #16a34a; }
        .btn-edit   { background: #f59e0b; }
        .btn-delete { background: #dc2626; }
        .btn:hover  { opacity: 0.85; }
        .actions { display: flex; gap: 8px; }
        .actions form { display: inline; }

        /* Formulaires */
        form label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
        }
        form input,
        form textarea,
        form select {
            width: 100%;
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
            margin-bottom: 4px;
        }
        form textarea { min-height: 100px; }
        form input:focus,
        form textarea:focus,
        form select:focus {
            outline: none;
            border-color: #1e3a8a;
        }
        form button[type="submit"] {
            background: #1e3a8a;
            color: white;
            padding: 10px 24px;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
        }
        form button[type="submit"]:hover { background: #1e40af; }
        .actions form button[type="submit"] {
            background: #dc2626;
            padding: 8px 16px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <nav>
        <span class="logo">📚 Bibliothèque</span>
        <a href="{{ route('auteurs.index') }}">Auteurs</a>
        <a href="{{ route('livres.index') }}">Livres</a>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>