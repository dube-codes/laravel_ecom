@extends('layouts.admin')

@section('title', 'Brands | Admin')

@section('content')
    <div class="admin-page-header d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mt-4 mb-4">
        <div>
            <h1 class="admin-page-title">Brands</h1>
            <p class="admin-page-subtitle">Manage the brands available in your catalog.</p>
        </div>
        <a href="{{ route('brands.create') }}" class="btn btn-primary admin-page-actions">
            <i class="fas fa-plus me-1" aria-hidden="true"></i>Add brand
        </a>
    </div>

    <section class="card">
        <div class="card-header">All brands</div>
        <div class="card-body">
            @session('status')
                <div class="alert alert-success" role="status">{{ session('status') }}</div>
            @endsession

            <div class="table-responsive">
                <table class="table table-hover admin-table">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Image</th>
                            <th scope="col">Brand</th>
                            <th scope="col">Status</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($brands as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>
                                    @if ($item->image)
                                        <img src="{{ asset('uploads/brand/' . $item->image) }}"
                                            alt="{{ $item->name }}" loading="lazy">
                                    @else
                                        <span class="text-muted">No image</span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $item->name }}</td>
                                <td>
                                    <span class="badge {{ $item->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                        {{ $item->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="{{ route('brands.show', $item->id) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                        <a href="{{ route('brands.edit', $item->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                        <a href="{{ route('brands.delete', ['id' => $item->id]) }}"
                                            onclick="return confirm('Delete this brand?')"
                                            class="btn btn-sm btn-outline-danger">Delete</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 text-center text-muted">No brands have been added yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
