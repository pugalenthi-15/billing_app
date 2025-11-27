@extends('layouts.app')
@section('content')
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

    <!-- Top Navbar -->
    <nav class="navbar navbar-light bg-light mt-2 mb-4 p-3 rounded shadow-sm">
        <span class="navbar-brand mb-0 h1">{{$page_title}}</span>
    </nav>

    <div class="container mt-5">

        <h1 class="mb-4">Form Example</h1>

        <form class="row g-3" method="POST" action="{{ $method === 'post' ? route('products.store') : route('products.update', $data->id) }}"> @csrf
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

            <div class="col-md-6">
                <label for="name" class="form-label">Product Name</label>
                <input type="text"
                    class="form-control"
                    id="name"
                    name="name"
                    value="{{ old('name', $data->name) }}"
                    placeholder="Enter product name">
            </div>

            <div class="col-md-6">
                <label for="price" class="form-label">Price</label>
                <input type="text"
                    class="form-control"
                    id="price"
                    name="price"
                    value="{{ old('price', $data->price) }}"
                    placeholder="enter price">
            </div>
            <div class="col-md-6">
                <label for="discount" class="form-label">Discount(%)</label>
                <input type="text"
                    class="form-control"
                    id="discount"
                    name="discount"
                    value="{{ old('discount', $data->discount) }}"
                    placeholder="enter discount">
            </div>
            <div class="col-md-6">
                <label for="description" class="form-label">Description</label>
                <textarea
                    class="form-control"
                    id="description"
                    name="description"
                    placeholder="Enter description"
                    rows="4">{{ old('description', $data->description) }}</textarea>
            </div>



            <div class="col-12 d-flex justify-content-between mt-3">
                <a href="{{ route('products.index') }}" class="btn btn-secondary px-4">Back</a>
                <button type="submit" class="btn btn-primary px-4">
                    {{ $method === 'post' ? 'Create' : 'Update' }}
                </button>
            </div>
        </form>


</main>
@endsection