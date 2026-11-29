@extends('layouts.admin')

@section('content')

    <div class="card mt-5">
        <div class="card-header">
            <div class="mb-0">
                Products
                <a href="{{ url('/admin/products/create') }}" class="btn btn-primary float-end">Create Product</a>
            </div>
        </div>

        <div class="card-body">
            @session('status')
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endsession

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Brand Image</th>
                        <th>Brand Name</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $item)
                        <tr>
                            <td scope="row"> {{ $item->id }}</td>
                            <td>
                                @if ($item->image)
                                    <img src="{{ asset('uploads/brand/' . $item->image) }}" alt="{{ $item->name }}" width="50"
                                        height="50" style="border-radius: 20px;">
                                @else
                                    No Image
                                @endif
                            </td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->is_active == 1 ? 'Active' : 'In-Active' }}</td>
                            <td>
                                <a href="{{ route('products.show', $item->id) }}" class="btn btn-info btn-small">Show</a>
                                <a href="{{ route('products.edit', $item->id) }}" class="btn btn-info btn-warning">Edit</a>
                                <a href="{{ route('products.delete', ['id' => $item->id]) }}"
                                    onclick="return confirm('Are you sure.?')" class="btn btn-danger btn-small">Delete</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection