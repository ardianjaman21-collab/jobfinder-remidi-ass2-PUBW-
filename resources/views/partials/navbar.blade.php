<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ route('dashboard') }}">JobFinder</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                @auth
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-semibold' : '' }}" href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('lowongan.*') ? 'active fw-semibold' : '' }}" href="{{ route('lowongan.index') }}">Lowongan</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('lamaran.*') ? 'active fw-semibold' : '' }}" href="{{ route('lamaran.index') }}">Lamaran</a></li>
                    @if (auth()->user()->role === 'admin')
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('lowongan.create') ? 'active fw-semibold' : '' }}" href="{{ route('lowongan.create') }}">+ Tambah Lowongan</a></li>
                    @endif
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('profile*') ? 'active fw-semibold' : '' }}" href="{{ route('profile') }}">Profile</a></li>
                @endauth
            </ul>
            <div class="d-flex align-items-center gap-2">
                <button type="button" id="theme-toggle" class="btn btn-sm btn-outline-secondary"></button>
                @auth
                    <span class="small text-body-secondary d-none d-lg-inline">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button class="btn btn-sm btn-danger"><i class="bi bi-box-arrow-right"></i> Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-primary">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-outline-primary">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>