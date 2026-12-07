<nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion" aria-label="Admin navigation">
    <div class="sb-sidenav-menu">
        <div class="nav">
            <div class="sb-sidenav-menu-heading">Workspace</div>
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                href="{{ route('admin.dashboard') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-gauge-high" aria-hidden="true"></i></div>
                Dashboard
            </a>

            <div class="sb-sidenav-menu-heading">Catalog</div>

            <a class="nav-link {{ request()->routeIs('categories.*') ? '' : 'collapsed' }}"
                href="#categoryMenu" data-bs-toggle="collapse" data-bs-target="#categoryMenu"
                aria-expanded="{{ request()->routeIs('categories.*') ? 'true' : 'false' }}"
                aria-controls="categoryMenu">
                <div class="sb-nav-link-icon"><i class="fas fa-layer-group" aria-hidden="true"></i></div>
                Categories
                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down" aria-hidden="true"></i></div>
            </a>
            <div class="collapse {{ request()->routeIs('categories.*') ? 'show' : '' }}"
                id="categoryMenu" data-bs-parent="#sidenavAccordion">
                <nav class="sb-sidenav-menu-nested nav" aria-label="Category pages">
                    <a class="nav-link {{ request()->routeIs('categories.index') ? 'active' : '' }}"
                        href="{{ route('categories.index') }}">All categories</a>
                    <a class="nav-link {{ request()->routeIs('categories.create') ? 'active' : '' }}"
                        href="{{ route('categories.create') }}">Add category</a>
                </nav>
            </div>

            <a class="nav-link {{ request()->routeIs('brands.*') ? '' : 'collapsed' }}"
                href="#brandMenu" data-bs-toggle="collapse" data-bs-target="#brandMenu"
                aria-expanded="{{ request()->routeIs('brands.*') ? 'true' : 'false' }}"
                aria-controls="brandMenu">
                <div class="sb-nav-link-icon"><i class="fas fa-copyright" aria-hidden="true"></i></div>
                Brands
                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down" aria-hidden="true"></i></div>
            </a>
            <div class="collapse {{ request()->routeIs('brands.*') ? 'show' : '' }}"
                id="brandMenu" data-bs-parent="#sidenavAccordion">
                <nav class="sb-sidenav-menu-nested nav" aria-label="Brand pages">
                    <a class="nav-link {{ request()->routeIs('brands.index') ? 'active' : '' }}"
                        href="{{ route('brands.index') }}">All brands</a>
                    <a class="nav-link {{ request()->routeIs('brands.create') ? 'active' : '' }}"
                        href="{{ route('brands.create') }}">Add brand</a>
                </nav>
            </div>

            <a class="nav-link {{ request()->routeIs('products.*') ? '' : 'collapsed' }}"
                href="#productMenu" data-bs-toggle="collapse" data-bs-target="#productMenu"
                aria-expanded="{{ request()->routeIs('products.*') ? 'true' : 'false' }}"
                aria-controls="productMenu">
                <div class="sb-nav-link-icon"><i class="fas fa-box-open" aria-hidden="true"></i></div>
                Products
                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down" aria-hidden="true"></i></div>
            </a>
            <div class="collapse {{ request()->routeIs('products.*') ? 'show' : '' }}"
                id="productMenu" data-bs-parent="#sidenavAccordion">
                <nav class="sb-sidenav-menu-nested nav" aria-label="Product pages">
                    <a class="nav-link {{ request()->routeIs('products.index') ? 'active' : '' }}"
                        href="{{ route('products.index') }}">All products</a>
                    <a class="nav-link {{ request()->routeIs('products.create') ? 'active' : '' }}"
                        href="{{ route('products.create') }}">Add product</a>
                </nav>
            </div>
        </div>
    </div>

    <div class="sb-sidenav-footer">
        <div class="small text-white-50">Signed in as</div>
        <strong>{{ Auth::user()->name }}</strong>
    </div>
</nav>
