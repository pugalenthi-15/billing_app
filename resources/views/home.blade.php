@extends('layouts.app')
@section('content')
<!-- Main content -->
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

    <!-- Top Navbar -->
    <nav class="navbar navbar-light bg-light mt-2 mb-4 p-3 rounded shadow-sm">
        <span class="navbar-brand mb-0 h1">Dashboard</span>
    </nav>

    <div id="content">

        <!-- Dashboard Cards -->
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Products</h5>
                        <p class="card-text display-6">{{$tot_product}}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Customers</h5>
                        <p class="card-text display-6">{{$tot_customer}}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Total Bills</h5>
                        <p class="card-text display-6">{{$tot_bill}}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection