<footer class="py-3 bg-white mt-auto">
    <div
        class="container-fluid px-4 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 small">
        <span class="text-muted">&copy; {{ date('Y') }} {{ config('app.name', 'E-Commerce') }} Admin</span>
        <a class="admin-quick-link" href="{{ route('admin.dashboard') }}">Back to dashboard</a>
    </div>
</footer>