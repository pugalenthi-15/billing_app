@extends('layouts.app')
@section('content')
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

    <!-- Top Navbar -->
    <nav class="navbar navbar-light bg-light mt-2 mb-4 p-3 rounded shadow-sm">
        <span class="navbar-brand mb-0 h1">{{$page_title}}</span>
    </nav>

    <div class="container mt-5">

        <!-- Page Title + Create Button -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">{{$page_title}}</h2>
            <a href="{{route('bill.create')}}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Add New Bill
            </a>
        </div>

        <!-- Table -->
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Invoice Number</th>
                            <th>Customer Name</th>
                            <th>Total Items</th>
                            <th>Price</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(!empty($data) && count($data) > 0)
                        @foreach($data as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $item->inv_no }}</td>
                            <td>{{ $item->customer->name ?? 'NA' }}</td>
                            <td>{{ $item->total_items ?? 'NA' }}</td>
                            <td>{{ $item->price ?? 'NA' }}</td>
                            <td class="text-center">
                                <!-- <a href="{{ url('show?id=' . $item->id) }}" class="btn btn-sm btn-info text-white">View</a> -->
                                <a href="{{ route('bill.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('bill.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this customer?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                                <a href="{{ route('download-pdf', $item->id) }}" class="btn btn-sm btn-success">Download Pdf</a>
                            </td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td colspan="5" class="text-center text-danger py-3">No Data Found</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
                <div class="d-flex justify-content-between align-items-center mt-3 px-2">
                    <div>
                        {{ $data->links() }}
                    </div>

                    <div class="text-muted small">
                        Showing {{ $data->firstItem() }} to {{ $data->lastItem() }} of {{ $data->total() }} results
                    </div>
                </div>
            </div>
        </div>

    </div>
</main>
@endsection