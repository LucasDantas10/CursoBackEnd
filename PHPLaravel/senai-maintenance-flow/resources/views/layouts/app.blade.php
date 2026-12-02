
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Maintenance Flow')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --background: #080e1c;
            --sidebar: #0b1222;
            --surface: #111c30;
            --surface-light: #17243b;
            --border: #24334d;
            --primary: #3b82f6;
            --primary-light: #60a5fa;
            --text: #f1f5f9;
            --muted: #94a3b8;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--sidebar);
            border-right: 1px solid var(--border);
            padding: 30px 20px;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 55px;
            padding: 0 10px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            background: linear-gradient(135deg, #2563eb, #0ea5e9);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            box-shadow: 0 5px 20px rgba(37, 99, 235, .25);
        }

        .brand h2 {
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .brand span {
            color: var(--primary-light);
        }

        .menu-label {
            color: #64748b;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 0 12px;
            margin-bottom: 15px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #94a3b8;
            text-decoration: none;
            padding: 14px 13px;
            border-radius: 10px;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 600;
            transition: .25s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: linear-gradient(90deg, rgba(59,130,246,.18), rgba(59,130,246,.04));
            color: #60a5fa;
        }

        .sidebar a.active {
            border-left: 3px solid var(--primary);
        }

        .nav-icon {
            font-size: 18px;
            width: 23px;
            text-align: center;
        }

        .sidebar-footer {
            position: absolute;
            bottom: 25px;
            left: 20px;
            right: 20px;
            padding: 15px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--surface);
        }

        .sidebar-footer p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
        }

        /* MAIN */

        .main {
            margin-left: 260px;
            padding: 38px 45px;
            min-height: 100vh;
        }

        .header {
            margin-bottom: 32px;
            padding-bottom: 25px;
            border-bottom: 1px solid var(--border);
        }

        .header h1 {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.8px;
            margin-bottom: 9px;
        }

        .header p {
            color: var(--muted);
            font-size: 13px;
        }

        .content {
            background: transparent;
            width: 100%;
        }

        /* TEXTOS */

        h2 {
            font-size: 21px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        p {
            line-height: 1.6;
        }

        /* CARDS E CONTAINERS */

        .form-container,
        .content > div[style*="background: white"],
        .content > div[style*="background:white"] {
            background: var(--surface) !important;
            color: var(--text);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 28px !important;
            box-shadow: 0 10px 30px rgba(0,0,0,.12);
        }

        /* FORMULÁRIOS */

        .form-container {
            max-width: 850px;
        }

        .form-container p {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 15px;
        }

        label {
            display: block;
            color: #cbd5e1;
            font-size: 12px;
            font-weight: 600;
            margin: 20px 0 8px;
        }

        input,
        select,
        textarea {
            width: 100%;
            background: #0b1528;
            color: #f1f5f9;
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 13px 14px;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            transition: .2s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59,130,246,.12);
        }

        select option {
            background: #111c30;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        /* BOTÕES */

        button,
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #2563eb, #3b82f6);
            color: white;
            border: none;
            padding: 12px 19px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            text-decoration: none;
            transition: .25s;
        }

        button:hover,
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(37,99,235,.25);
        }

        .form-container button {
            margin-top: 22px;
            margin-right: 12px;
        }

        a {
            transition: .2s;
        }

        .form-container a {
            color: var(--primary-light);
            font-size: 13px;
            text-decoration: none;
            margin-right: 12px;
        }

        .form-container a:hover {
            color: white;
        }

        /* TABELAS */

        table {
            width: 100%;
            border-collapse: collapse;
            color: #cbd5e1;
            font-size: 12px;
        }

        thead {
            background: #17243b;
        }

        th {
            color: #94a3b8;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .7px;
            font-weight: 700;
        }

        th, td {
            padding: 16px 13px !important;
            border-bottom: 1px solid var(--border);
        }

        tbody tr {
            transition: .2s;
        }

        tbody tr:hover {
            background: rgba(59,130,246,.06);
        }

        td a {
            color: #60a5fa;
            text-decoration: none;
            font-weight: 600;
        }

        td a:hover {
            color: white;
        }

        /* ALERTAS */

        .content [style*="background: #dcfce7"],
        .content [style*="background:#dcfce7"] {
            background: rgba(34,197,94,.12) !important;
            color: #86efac !important;
            border: 1px solid rgba(34,197,94,.25);
        }

        /* RESPONSIVIDADE */

        @media (max-width: 900px) {
            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
                padding: 25px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 20px;
            }

            .brand {
                margin-bottom: 20px;
            }

            .sidebar-footer {
                display: none;
            }

            .sidebar a {
                display: inline-flex;
                margin-right: 5px;
                padding: 10px;
            }

            .main {
                margin-left: 0;
                padding: 22px 15px;
            }

            .header h1 {
                font-size: 22px;
            }

            .content {
                overflow-x: auto;
            }

            .form-container {
                min-width: 0;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">⚙</div>

            <h2>Maintenance <span>Flow</span></h2>
        </div>

        <div class="menu-label">MENU PRINCIPAL</div>

        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="nav-icon">▦</span>
            Dashboard
        </a>

        <a href="{{ route('equipamentos.index') }}"
           class="{{ request()->routeIs('equipamentos.*') ? 'active' : '' }}">
            <span class="nav-icon">⚙</span>
            Equipamentos
        </a>

        <a href="{{ route('ordens-servico.index') }}"
           class="{{ request()->routeIs('ordens-servico.*') ? 'active' : '' }}">
            <span class="nav-icon">▤</span>
            Ordens de Serviço
        </a>

        <div class="sidebar-footer">
            <strong style="font-size: 12px;">Maintenance Flow</strong>
            <p>Sistema de manutenção industrial</p>
            <p>Versão 1.0.0</p>
        </div>

    </aside>

    <main class="main">

        <header class="header">
            <h1>@yield('page-title', 'Dashboard')</h1>
            <p>Gerenciamento inteligente de manutenção industrial</p>
        </header>

        <section class="content">
            @yield('content')
        </section>

    </main>

</body>
</html>
