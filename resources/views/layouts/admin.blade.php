<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | ErebusGear Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>

        body{
            overflow-x:hidden;
            background:#f5f7fa;
        }

        #sidebar{
            width:250px;
            min-height:100vh;
            background:#1A1D29;
            transition:.3s;
        }

        #sidebar.collapsed{
            width:70px;
        }

        #sidebar.collapsed .menu-text,
        #sidebar.collapsed .logo-text{
            display:none;
        }

        #content{
            width:100%;
        }

        .nav-link{
            color:#fff;
            padding:.8rem 1rem;
            border-radius:8px;
            margin-bottom:5px;
        }

        .nav-link:hover{
            background:#2A2F42;
            color:white;
        }

    </style>

</head>

<body>

<div class="d-flex">

    <!-- Sidebar -->

    <aside id="sidebar" class="p-3">

        <h4 class="text-white mb-4">

            <i class="bi bi-lightning-charge-fill text-primary"></i>

            <span class="logo-text">ErebusGear</span>

        </h4>

        <ul class="nav flex-column">

            <li class="nav-item">

                <a href="/admin/dashboard" class="nav-link">

                    <i class="bi bi-grid"></i>

                    <span class="menu-text ms-2">Dashboard</span>

                </a>

            </li>

            <li class="nav-item">

                <a href="/admin/products" class="nav-link">

                    <i class="bi bi-box-seam"></i>

                    <span class="menu-text ms-2">Products</span>

                </a>

            </li>

            <li class="nav-item">

                <a href="/admin/orders" class="nav-link">

                    <i class="bi bi-bag"></i>

                    <span class="menu-text ms-2">Orders</span>

                </a>

            </li>

            <li class="nav-item">

                <a href="/admin/users" class="nav-link">

                    <i class="bi bi-gear"></i>

                    <span class="menu-text ms-2">Settings</span>

                </a>

            </li>

        </ul>

    </aside>

    <!-- Content -->

    <div id="content">

        <!-- Navbar -->

        <nav class="navbar bg-white shadow-sm px-4">

            <button class="btn btn-outline-primary" id="toggleSidebar">

                <i class="bi bi-list"></i>

            </button>

            <span class="ms-auto fw-bold">

                ErebusGear Admin

            </span>

        </nav>

        <!-- Page -->

        <main class="p-4">

            @yield('content')

        </main>

        <!-- Footer -->

        {{-- <footer class="bg-white text-center border-top py-3">

            ErebusGear © {{ date('Y') }}

        </footer> --}}

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script>

    document
        .getElementById('toggleSidebar')
        .addEventListener('click',function(){

            document
                .getElementById('sidebar')
                .classList.toggle('collapsed');

        });


</script>
@yield('scripts')

</body>
</html>
