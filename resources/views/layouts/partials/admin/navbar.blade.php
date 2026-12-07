<nav class="sb-topnav navbar navbar-expand navbar-dark">
    <a class="navbar-brand ps-3" href="{{ route('admin.dashboard') }}">
        <i class="fas fa-store me-2" aria-hidden="true"></i>E-Commerce
    </a>

    <button class="btn btn-link btn-sm order-1 order-lg-0 me-2 me-lg-0" id="sidebarToggle"
        type="button" aria-label="Toggle sidebar">
        <i class="fas fa-bars" aria-hidden="true"></i>
    </button>

    <ul class="navbar-nav ms-auto me-3 me-lg-4">
        <li class="nav-item dropdown">
            <button class="nav-link dropdown-toggle border-0 bg-transparent" id="adminAccountMenu"
                type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-user-circle me-1" aria-hidden="true"></i>
                {{ Auth::user()->name }}
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminAccountMenu">
                <li>
                    <span class="dropdown-item-text small text-muted">Administrator</span>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item" type="submit">
                            <i class="fas fa-sign-out-alt me-2" aria-hidden="true"></i>{{ __('Log Out') }}
                        </button>
                    </form>
                </li>
            </ul>
        </li>
    </ul>
</nav>
