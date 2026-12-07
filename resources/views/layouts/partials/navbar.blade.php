<header class="store-header sticky-top">
    <div class="store-topbar">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-1">
            <span>Find your next favorite thing.</span>
            <span>A growing collection of everyday products.</span>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg store-main-navbar" aria-label="Main navigation">
        <div class="container">
            <a class="navbar-brand store-brand" href="{{ url('/') }}">
                <span class="store-brand__mark" aria-hidden="true">E</span>
                <span>E-Commerce</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#storeNavigation" aria-controls="storeNavigation"
                aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="storeNavigation">
                <ul class="navbar-nav mx-auto my-3 my-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}"
                            @if (request()->path() === '/') aria-current="page" @endif>Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/#categories') }}">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/#products') }}">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/#about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/#help') }}">Help</a>
                    </li>
                </ul>

                <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2">
                    <button class="btn btn-outline-success store-cart-button" type="button"
                        aria-label="Shopping cart, 0 items">
                        <i class="fa fa-shopping-bag me-1" aria-hidden="true"></i>
                        Cart <span class="badge rounded-pill text-bg-success ms-1">0</span>
                    </button>

                    @auth
                        <span class="store-user-name">{{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-secondary w-100" type="submit">
                                {{ __('Log Out') }}
                            </button>
                        </form>
                    @else
                        <a class="btn btn-outline-secondary" href="{{ route('login') }}">Log in</a>
                        @if (Route::has('register'))
                            <a class="btn btn-success" href="{{ route('register') }}">Create account</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </nav>
</header>
