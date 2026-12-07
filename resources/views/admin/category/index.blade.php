@extends('layouts.admin')

@section('title', 'Categories | Admin')

@section('content')
    <div class="admin-page-header d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mt-4 mb-4">
        <div>
            <h1 class="admin-page-title">Categories</h1>
            <p class="admin-page-subtitle">Organize the products in your store.</p>
        </div>
        <a href="{{ route('categories.create') }}" class="btn btn-primary admin-page-actions">
            <i class="fas fa-plus me-1" aria-hidden="true"></i>Add category
        </a>
    </div>

    <section class="card">
        <div class="card-header">All categories</div>
        <div class="card-body">
            @session('status')
                <div class="alert alert-success" role="status">{{ session('status') }}</div>
            @endsession

            <div class="table-responsive">
                <table class="table table-hover admin-table">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Category</th>
                            <th scope="col">Visibility</th>
                            <th scope="col">Popular</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td class="fw-semibold">{{ $item->name }}</td>
                                <td>
                                    <span class="badge {{ $item->status == 0 ? 'text-bg-success' : 'text-bg-secondary' }}">
                                        {{ $item->status == 0 ? 'Visible' : 'Hidden' }}
                                    </span>
                                </td>
                                <td>{{ $item->popular ? 'Yes' : 'No' }}</td>
                                <td>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="{{ route('categories.show', $item->id) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                        <a href="{{ route('categories.edit', $item->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                        <a href="{{ route('categories.delete', ['id' => $item->id]) }}"
                                            onclick="return confirm('Delete this category?')"
                                            class="btn btn-sm btn-outline-danger">Delete</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 text-center text-muted">No categories have been added yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
