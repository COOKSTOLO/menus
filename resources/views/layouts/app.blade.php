<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestión Financiera') — Menus App</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            color: #333;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ── NAVBAR ── */
        nav {
            background-color: #1e3a5f;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 6px rgba(0,0,0,0.3);
        }

        nav .brand {
            color: #fff;
            font-size: 1.4rem;
            font-weight: 700;
            padding: 1rem 0;
            text-decoration: none;
            letter-spacing: 1px;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 0.25rem;
        }

        nav ul li a {
            display: block;
            color: #cdd5e0;
            text-decoration: none;
            padding: 1.1rem 1.25rem;
            font-size: 0.95rem;
            transition: background 0.2s, color 0.2s;
            border-bottom: 3px solid transparent;
        }

        nav ul li a:hover {
            background-color: #27496d;
            color: #fff;
        }

        /* Active link highlight */
        nav ul li a.active {
            color: #ffd166;
            border-bottom: 3px solid #ffd166;
            font-weight: 600;
        }

        /* ── MAIN CONTENT ── */
        main {
            flex: 1;
            padding: 2.5rem 3rem;
            max-width: 1100px;
            width: 100%;
            margin: 0 auto;
        }

        /* ── FOOTER ── */
        footer {
            background-color: #1e3a5f;
            color: #cdd5e0;
            text-align: center;
            padding: 1.2rem 2rem;
            font-size: 0.85rem;
        }

        footer span {
            color: #ffd166;
            font-weight: 600;
        }
    </style>
    @stack('styles')
</head>
<body>

    <nav>
        <a href="{{ route('home') }}" class="brand">&#9632; FinanzApp</a>
        <ul>
            <li>
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
                    Inicio
                </a>
            </li>
            <li>
                <a href="{{ route('income') }}" class="{{ request()->routeIs('income') ? 'active' : '' }}">
                    Ingresos
                </a>
            </li>
            <li>
                <a href="{{ route('expenses') }}" class="{{ request()->routeIs('expenses') ? 'active' : '' }}">
                    Gastos
                </a>
            </li>
            <li>
                <a href="{{ route('reports') }}" class="{{ request()->routeIs('reports') ? 'active' : '' }}">
                    Reportes
                </a>
            </li>
        </ul>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>
            Actividad 11 &mdash; Diseño de Aplicaciones Web &mdash;
            Realizado por: <span>Aleksei Habid Torruco Montesino</span>
            &mdash; &copy; {{ date('Y') }}
        </p>
    </footer>

</body>
</html>
