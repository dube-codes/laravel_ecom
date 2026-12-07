@extends('layouts.admin')

@section('title', 'Products | Admin')

@section('content')
    <div class="admin-page-header d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mt-4 mb-4">
        <div>
            <h1 class="admin-page-title">Products</h1>
            <p class="admin-page-subtitle">Review and manage the products in your store.</p>
        </div>
        <a href="{{ route('products.create') }}" class="btn btn-primary admin-page-actions">
            <i class="fas fa-plus me-1" aria-hidden="true"></i>Add product
        </a>
    </div>

    <section class="card">
        <div class="card-header">Product catalog</div>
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
                            <th scope="col">Product</th>
                            <th scope="col">Original price</th>
                            <th scope="col">Selling price</th>
                            <th scope="col">Quantity</th>
                            <th scope="col">Status</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>
                                    @if ($item->image)
                                        <img src="{{ asset('uploads/product/' . $item->image) }}"
                                            alt="{{ $item->name }}" loading="lazy">
                                    @else
                                        <span class="text-muted">No image</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $item->name }}</div>
                                    <div class="small text-muted">
                                        {{ $item->category?->name ?? 'Uncategorized' }}
                                        @if ($item->brand)
                                            <span aria-hidden="true"> · </span>{{ $item->brand->name }}
                                        @endif
                                    </div>
                                </td>
                                <td>₹{{ number_format($item->original_price, 2) }}</td>
                                <td class="fw-semibold">₹{{ number_format($item->selling_price, 2) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>
                                    <span class="badge {{ $item->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                        {{ $item->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a class="btn btn-sm btn-outline-primary"
                                            href="{{ route('products.edit', $item->id) }}"
                                            aria-label="Edit {{ $item->name }}" title="Edit product">
                                            <i class="fas fa-pen" aria-hidden="true"></i>
                                        </a>
                                        <a class="btn btn-sm btn-outline-secondary"
                                            href="{{ url('admin/products/' . $item->id . '/images') }}"
                                            aria-label="Manage images for {{ $item->name }}" title="Manage images">
                                            <i class="fas fa-images" aria-hidden="true"></i>
                                        </a>
                                        <a class="btn btn-sm btn-outline-danger"
                                            href="{{ route('products.delete', ['id' => $item->id]) }}"
                                            onclick="return confirm('Delete this product?')"
                                            aria-label="Delete {{ $item->name }}" title="Delete product">
                                            <i class="fas fa-trash" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-4 text-center text-muted">No products have been added yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
