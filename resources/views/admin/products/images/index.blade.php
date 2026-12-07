@extends('layouts.admin')

@section('title', 'Product images | Admin')

@section('content')
    <div class="admin-page-header d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mt-4 mb-4">
        <div>
            <h1 class="admin-page-title">Product images</h1>
            <p class="admin-page-subtitle">Manage the gallery for <strong>{{ $product->name }}</strong>.</p>
        </div>
        <div class="d-flex flex-wrap gap-2 admin-page-actions">
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1" aria-hidden="true"></i>Back to products
            </a>
            <a href="{{ url('/admin/products/' . $product->id . '/images/create') }}" class="btn btn-primary">
                <i class="fas fa-upload me-1" aria-hidden="true"></i>Upload images
            </a>
        </div>
    </div>

    <section class="card">
        <div class="card-header">Image gallery</div>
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
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($productImages as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>
                                    @if ($item->image)
                                        <img src="{{ asset('uploads/product-images/' . $item->image) }}"
                                            alt="{{ $product->name }} image" loading="lazy">
                                    @else
                                        <span class="text-muted">No image</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ url('admin/products/' . $product->id . '/images/' . $item->id . '/delete') }}"
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Delete this image?')">
                                        <i class="fas fa-trash me-1" aria-hidden="true"></i>Delete
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-4 text-center text-muted">No images have been uploaded for this product.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
