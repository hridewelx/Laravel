<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Manager</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .sidebar {
            min-height: 100vh;
            background: #fff;
            border-right: 1px solid #e0e0e0;
        }

        .nav-link {
            color: #555;
            font-weight: 500;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: all 0.3s;
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: #e8f0fe;
            color: #0d6efd;
        }

        .nav-link i {
            width: 25px;
        }

        .main-content {
            padding: 30px;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
    </style>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#"><i class="fas fa-box-open me-2"></i>ProductManager</a>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 sidebar py-4 d-none d-md-block">
                <nav class="nav flex-column">
                    <a class="nav-link {{ request()->routeIs('client.index') ? 'active' : '' }}"
                        href="{{ route('client.index') }}">
                        <i class="fas fa-list"></i> Products List
                    </a>
                    <a class="nav-link {{ request()->routeIs('client.create') ? 'active' : '' }}"
                        href="{{ route('client.create') }}">
                        <i class="fas fa-plus-circle"></i> Add New
                    </a>
                    <a class="nav-link" href="{{ url('/') }}" target="_blank">
                        <i class="fas fa-book"></i> API Docs
                    </a>
                </nav>
            </div>

            <div class="col-md-10 main-content">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const API_URL = "{{ url('/api/products') }}";
    </script>
    @stack('scripts')
</body>

</html>