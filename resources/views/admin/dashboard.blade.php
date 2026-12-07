@extends('layouts.admin')

@section('title', 'Dashboard | ' . config('app.name', 'E-Commerce'))

@section('content')
    <div class="admin-page-header d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mt-4 mb-4">
        <div>
            <h1 class="admin-page-title">Dashboard</h1>
            <p class="admin-page-subtitle">A quick overview of your store catalog.</p>
        </div>
        <span class="text-muted small">Welcome back, {{ Auth::user()->name }}</span>
    </div>

    <nav aria-label="Breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
        </ol>
    </nav>

    <div class="row g-3 g-xl-4 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <section class="card admin-stat admin-stat--products h-100">
                <div class="card-body">
                    <div>
                        <div class="admin-stat__label">Products</div>
                        <p class="admin-stat__value">{{ number_format($stats['products']) }}</p>
                    </div>
                    <i class="fas fa-box-open admin-stat__icon" aria-hidden="true"></i>
                </div>
                <div class="card-footer border-0 bg-transparent pt-0">
                    <a class="small text-white stretched-link" href="{{ route('products.index') }}">Manage products</a>
                </div>
            </section>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <section class="card admin-stat admin-stat--categories h-100">
                <div class="card-body">
                    <div>
                        <div class="admin-stat__label">Categories</div>
                        <p class="admin-stat__value">{{ number_format($stats['categories']) }}</p>
                    </div>
                    <i class="fas fa-layer-group admin-stat__icon" aria-hidden="true"></i>
                </div>
                <div class="card-footer border-0 bg-transparent pt-0">
                    <a class="small text-white stretched-link" href="{{ route('categories.index') }}">Manage categories</a>
                </div>
            </section>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <section class="card admin-stat admin-stat--brands h-100">
                <div class="card-body">
                    <div>
                        <div class="admin-stat__label">Brands</div>
                        <p class="admin-stat__value">{{ number_format($stats['brands']) }}</p>
                    </div>
                    <i class="fas fa-copyright admin-stat__icon" aria-hidden="true"></i>
                </div>
                <div class="card-footer border-0 bg-transparent pt-0">
                    <a class="small text-white stretched-link" href="{{ route('brands.index') }}">Manage brands</a>
                </div>
            </section>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <section class="card admin-stat admin-stat--trending h-100">
                <div class="card-body">
                    <div>
                        <div class="admin-stat__label">Trending products</div>
                        <p class="admin-stat__value">{{ number_format($stats['trending']) }}</p>
                    </div>
                    <i class="fas fa-arrow-trend-up admin-stat__icon" aria-hidden="true"></i>
                </div>
                <div class="card-footer border-0 bg-transparent pt-0">
                    <a class="small text-white stretched-link" href="{{ route('products.index') }}">View catalog</a>
                </div>
            </section>
        </div>
    </div>

    <section class="card">
        <div class="card-header">Quick actions</div>
        <div class="card-body d-flex flex-wrap gap-2">
            <a class="btn btn-primary" href="{{ route('products.create') }}">
                <i class="fas fa-plus me-1" aria-hidden="true"></i>Add product
            </a>
            <a class="btn btn-outline-primary" href="{{ route('categories.create') }}">
                <i class="fas fa-plus me-1" aria-hidden="true"></i>Add category
            </a>
            <a class="btn btn-outline-primary" href="{{ route('brands.create') }}">
                <i class="fas fa-plus me-1" aria-hidden="true"></i>Add brand
            </a>
        </div>
    </section>
@endsection
