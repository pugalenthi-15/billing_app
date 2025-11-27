@extends('layouts.app')
@section('content')
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

    <!-- Top Navbar -->
    <nav class="navbar navbar-light bg-light mt-2 mb-4 p-3 rounded shadow-sm">
        <span class="navbar-brand mb-0 h1">{{$page_title}}</span>
    </nav>

    <div class="container mt-5">

        <h1 class="mb-4">Form Example</h1>

        <form class="row g-3" method="POST" action="{{ $method === 'post' ? route('customer.store') : route('customer.update', $data->id) }}"> @csrf
            @if($method === 'put' || $method === 'patch')
            @method($method)
            @endif
            @if ($errors->any())
            <div class="alert alert-danger">
                <strong>There are some errors:</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Name -->
            <div class="col-md-6">
                <label for="name" class="form-label">Full Name</label>
                <input type="text"
                    class="form-control"
                    id="name"
                    name="name"
                    value="{{ old('name', $data->name) }}"
                    placeholder="Enter your name">
            </div>

            <!-- Email -->
            <div class="col-md-6">
                <label for="email" class="form-label">Email Address</label>
                <input type="email"
                    class="form-control"
                    id="email"
                    name="email"
                    value="{{ old('email', $data->email) }}"
                    placeholder="name@example.com">
            </div>

            <!-- Phone -->
            <div class="col-md-6">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="tel"
                    class="form-control"
                    id="phone"
                    name="phone"
                    value="{{ old('phone', $data->phone) }}"
                    placeholder="+1 234 567 890">
            </div>

            <div class="col-12 d-flex justify-content-between mt-3">
                <a href="{{ route('customer.index') }}" class="btn btn-secondary px-4">Back</a>
                <button type="submit" class="btn btn-primary px-4">
                    {{ $method === 'post' ? 'Create' : 'Update' }}
                </button>
            </div>
        </form>


</main>
@endsection