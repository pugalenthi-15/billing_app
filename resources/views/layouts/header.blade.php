<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing App</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            overflow-x: hidden;
        }

        /* Sidebar */
        #sidebar {
            min-height: 100vh;
            background: #343a40;
            color: white;
        }

        #sidebar a {
            color: #ddd;
            padding: 10px 15px;
            display: block;
            text-decoration: none;
        }

        #sidebar a:hover {
            background: #495057;
        }

        /* Content area */
        #content {
            padding: 20px;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">

            <!-- Sidebar -->
            <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <h4 class="p-3">Admin</h4>
                <a href="{{route('home')}}">Dashboard</a>
                <a href="{{route('customer.index')}}">Customer</a>
                <a href="{{route('products.index')}}">Products</a>
                <a href="{{route('bill.index')}}">Billing Management</a>
                <a href="#"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Logout
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                    @csrf
                </form>
            </nav>