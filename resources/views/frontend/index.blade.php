@extends('layouts.frontend')

@section('title', 'Shop everyday favorites | E-Commerce')

@section('content')
    <section class="store-hero">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6">
                    <span class="store-eyebrow"><i class="fa fa-star-o me-2" aria-hidden="true"></i>Welcome to E-Commerce</span>
                    <h1 class="store-hero__title">A little easier to find what you love.</h1>
                    <p class="store-hero__text">
                        Explore a growing collection of everyday products, discover popular categories,
                        and find your next favorite in just a few clicks.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a class="btn btn-success btn-lg" href="#products">Explore products</a>
                        <a class="btn btn-outline-success btn-lg" href="#categories">Browse categories</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="store-hero__visual">
                        <img src="{{ asset('assets/images/ecomm1.jpeg') }}"
                            alt="A couple enjoying a shopping trip"
                            class="store-hero__image">
                        <div class="store-hero__note">
                            <i class="fa fa-heart-o" aria-hidden="true"></i>
                            <span>Discover something new</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="store-benefits" aria-label="Shopping highlights">
        <div class="container">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="store-benefit">
                        <span class="store-benefit__icon"><i class="fa fa-th-large" aria-hidden="true"></i></span>
                        <div>
                            <h2>Browse by category</h2>
                            <p>Explore the catalog in a way that feels simple.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="store-benefit">
                        <span class="store-benefit__icon"><i class="fa fa-star-o" aria-hidden="true"></i></span>
                        <div>
                            <h2>Find popular picks</h2>
                            <p>See trending products alongside the latest additions.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="store-benefit">
                        <span class="store-benefit__icon"><i class="fa fa-tag" aria-hidden="true"></i></span>
                        <div>
                            <h2>Clear product details</h2>
                            <p>Compare descriptions and prices before you choose.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="categories" class="store-section">
        <div class="container">
            <div class="store-section__heading">
                <div>
                    <span class="store-eyebrow">Explore the store</span>
                    <h2 class="store-section__title">Shop by category</h2>
                    <p class="store-section__intro">Start with a category and find products that fit your day.</p>
                </div>
                <a class="store-text-link" href="#products">View products <i class="fa fa-arrow-right ms-1" aria-hidden="true"></i></a>
            </div>

            @if ($categories->isNotEmpty())
                <div class="row g-3 g-lg-4">
                    @foreach ($categories as $category)
                        <div class="col-6 col-md-4 col-xl-2">
                            <article class="category-card h-100">
                                @if ($category->image)
                                    <img class="category-card__image"
                                        src="{{ asset('uploads/category/' . $category->image) }}"
                                        alt="{{ $category->name }}" loading="lazy">
                                @else
                                    <div class="category-card__placeholder" aria-hidden="true">
                                        <i class="fa fa-th-large"></i>
                                    </div>
                                @endif
                                <div class="category-card__body">
                                    @if ($category->popular)
                                        <span class="category-card__badge">Popular</span>
                                    @endif
                                    <h3>{{ $category->name }}</h3>
                                    @if ($category->description)
                                        <p>{{ \Illuminate\Support\Str::limit($category->description, 72) }}</p>
                                    @endif
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="store-empty-state">
                    <i class="fa fa-th-large" aria-hidden="true"></i>
                    <p>Categories are being updated. Please check back soon.</p>
                </div>
            @endif
        </div>
    </section>

    <section id="products" class="store-section store-section--soft">
        <div class="container">
            <div class="store-section__heading">
                <div>
                    <span class="store-eyebrow">A few things to get you started</span>
                    <h2 class="store-section__title">Explore our products</h2>
                    <p class="store-section__intro">Browse current listings, including trending and recently added items.</p>
                </div>
            </div>

            @if ($products->isNotEmpty())
                <div class="row g-3 g-md-4">
                    @foreach ($products as $product)
                        <div class="col-6 col-md-4 col-lg-3">
                            <article class="product-card h-100">
                                <div class="product-card__media">
                                    @if ($product->image)
                                        <img src="{{ asset('uploads/product/' . $product->image) }}"
                                            alt="{{ $product->name }}" loading="lazy">
                                    @elseif ($product->images->isNotEmpty() && $product->images->first()->image)
                                        <img src="{{ asset('uploads/product-images/' . $product->images->first()->image) }}"
                                            alt="{{ $product->name }}" loading="lazy">
                                    @else
                                        <div class="product-card__placeholder" aria-hidden="true">
                                            <i class="fa fa-picture-o"></i>
                                        </div>
                                    @endif
                                    @if ($product->is_trending)
                                        <span class="product-card__badge">Trending</span>
                                    @endif
                                </div>
                                <div class="product-card__body">
                                    @if ($product->category)
                                        <span class="product-card__category">{{ $product->category->name }}</span>
                                    @endif
                                    <h3>{{ $product->name }}</h3>
                                    @if ($product->small_description)
                                        <p class="product-card__description">
                                            {{ \Illuminate\Support\Str::limit($product->small_description, 88) }}
                                        </p>
                                    @endif
                                    <div class="product-card__prices">
                                        <span class="product-card__price">₹{{ number_format($product->selling_price, 2) }}</span>
                                        @if ($product->original_price > $product->selling_price)
                                            <span class="product-card__original-price">
                                                ₹{{ number_format($product->original_price, 2) }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="store-empty-state">
                    <i class="fa fa-shopping-bag" aria-hidden="true"></i>
                    <p>There are no products to display yet. New listings will appear here.</p>
                </div>
            @endif
        </div>
    </section>

    <section id="about" class="store-about">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-5">
                    <span class="store-eyebrow">A simpler way to discover</span>
                    <h2 class="store-section__title">Shopping starts with finding the right thing.</h2>
                </div>
                <div class="col-lg-7">
                    <p>
                        E-Commerce brings categories and product details together in one place. Browse at your own pace,
                        compare listed prices, and keep an eye on products marked as trending.
                    </p>
                    <a class="store-text-link" href="#categories">Start exploring <i class="fa fa-arrow-right ms-1" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
    </section>

    <section id="help" class="store-help">
        <div class="container">
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <span class="store-eyebrow">Need an account?</span>
                    <h2 class="store-section__title">Ready to discover something new?</h2>
                    <p class="mb-lg-0">Sign in to your account or create one to get started with E-Commerce.</p>
                </div>
                <div class="col-lg-4 d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a class="btn btn-outline-success" href="{{ route('login') }}">Log in</a>
                    @if (Route::has('register'))
                        <a class="btn btn-success" href="{{ route('register') }}">Create account</a>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
