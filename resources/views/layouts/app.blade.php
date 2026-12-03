
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Soope Food')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f8f9fa;
            color: #222;
        }

        /* NAVBAR */
        .navbar {
            width: 100%;
            background: #ffffff;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #e63946;
        }

        .logo span {
            color: #222;
        }

        .nav-menu {
            display: flex;
            gap: 30px;
            list-style: none;
        }

        .nav-menu a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: 0.3s;
        }

        .nav-menu a:hover {
            color: #e63946;
        }

        .nav-menu a.active {
            color: #e63946;
            font-weight: bold;
        }

        /* CONTENT */
        .content {
            min-height: 80vh;
        }

        /* FOOTER */
        footer {
            background: #222;
            color: white;
            text-align: center;
            padding: 25px;
            margin-top: 50px;
        }

        /* MOBILE */
        @media (max-width: 768px) {
            .navbar {
                padding: 18px 25px;
                flex-direction: column;
                gap: 15px;
            }

            .nav-menu {
                gap: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">

    <div class="container">

        <a class="navbar-brand fw-bold text-danger fs-4"
           href="{{ route('home') }}">
            Soope Food
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarSoope"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSoope">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('home') ? 'active fw-bold text-danger' : '' }}"
                        href="{{ route('home') }}">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('food', 'food.detail') ? 'active fw-bold text-danger' : '' }}"
                        href="{{ route('food') }}">
                        Menu Food
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('about') ? 'active fw-bold text-danger' : '' }}"
                        href="{{ route('about') }}">
                        About
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('contact') ? 'active fw-bold text-danger' : '' }}"
                        href="{{ route('contact') }}">
                        Contact
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('admin.*', 'login') ? 'active fw-bold text-danger' : '' }}"
                        href="{{ route('admin.dashboard') }}">
                        Admin
                    </a>
                </li>

            </ul>

        </div>

    </div>

</nav>

<div class="content">

    @yield('content')

</div>

<footer>

    <p>© {{ date('Y') }} Soope Food.</p>

</footer>

</body>
</html>
