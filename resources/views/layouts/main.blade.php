<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'POS System' }}</title>

    @vite(['resources/css/app.css', 'resources/css/pos.css', 'resources/js/app.js'])

    <style>
        :root {
            --sidebar-bg: #fff;
            --sidebar-hover: #374151;
            --navbar-bg: #fff;
            --text-dark: #0000;
            --text-light: #fff;
            --text-title: #16d1f1;
        }

        body {
            background: #f7f7f7;
            padding-top: 56px;
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar-custom {
            background: var(--navbar-bg);
            z-index: 1050;

        }

        .navbar-custom .right-corner {
            display: flex;
        }


        #sidebar {
            width: 240px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 56px;
            /* height of navbar */
            background: var(--sidebar-bg);
            color: #374151;
            transition: 0.3s;
            overflow-y: auto;
            z-index: 1040;
        }

        #sidebar.hidden {
            left: -240px;
        }

        #sidebar a {
            color: #374151;
            padding: 14px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            font-size: 15px;
        }

        #sidebar a:hover {
            background: var(--sidebar-hover);
            color: #fff;
        }

        #content {
            margin-left: 240px;
            transition: 0.3s;
            padding: 25px;
        }

        #content.full {
            margin-left: 0;
        }

        #toggleSidebar {
            z-index: 1100;
            position: relative;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-custom fixed-top shadow-sm">
        <div class="container-fluid">
            <div>
                <button id="toggleSidebar" class="btn btn-outline-dark">
                    <i class="bi bi-list"></i>
                </button>
                <span class="navbar-brand ms-2">POS SYSTEM</span>
                <span class="navbar-brand ms-2">Sherpaw Plywoods Wholesale Dealer</span>
            </div>

            <div class="right-corner">
                <button id="toggleTheme" class="btn btn-sm btn-secondary ms-2 me-2">Dark/Light</button>
                @auth
                    <h6 class="pt-2"><a class="nav-link dropdown-toggle" href="#" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#">Role: {{ Auth::user()->role }}</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger" type="submit">
                                        Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </h6>
                @endauth
            </div>
        </div>

    </nav>

    <div id="sidebar">
        <a href="{{ url('/') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="{{ route('categories.index') }}"><i class="bi bi-grid-fill"></i>Categories</a>
        <a href="{{ route('products.index') }}"><i class="bi bi-box-seam"></i> Products</a>
        <a href="{{ route('stock.index') }}"><i class="bi bi-stack"></i> Stock Entries</a>
        <a href="{{ route('customers.index') }}"><i class="bi bi-people"></i> Customers</a>
        <a href="{{ route('sales.index') }}"><i class="bi bi-receipt"></i> Sales</a>
        <a href="{{ route('payments.index') }}"><i class="bi bi-wallet2"></i> Payments</a>
        @can('manage users')
            <a href="{{ route('users.index') }}"><i class="bi bi-people-fill"></i>Users</a>
        @endcan
        @can('manage roles')
            <a href="{{ route('roles.index') }}"><i class="bi bi-person-lines-fill"></i>Roles</a>
        @endcan

    </div>

    <div id="content">
        @yield('content')
    </div>

    <script>
        document.getElementById('toggleSidebar').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('hidden');
            document.getElementById('content').classList.toggle('full');
        });

        const toggleTheme = document.getElementById('toggleTheme');
        toggleTheme.addEventListener('click', () => {
            document.body.classList.toggle('bg-dark');
            document.body.classList.toggle('text-light');
            document.getElementById('sidebar').classList.toggle('bg-dark');
        });
    </script>

</body>

</html>
