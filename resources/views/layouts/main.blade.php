<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'JobFinder') | JobFinder Bandung</title>
    <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light');</script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        #loading { position: fixed; inset: 0; background: rgba(0,0,0,.35); z-index: 2000; align-items: center; justify-content: center; }
        main { min-height: 65vh; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <header class="bg-primary text-white py-3">
        <div class="container">
            <h1 class="h5 mb-0"><i class="bi bi-briefcase-fill me-2"></i>JobFinder – Portal Lowongan Kerja Kabupaten Bandung</h1>
        </div>
    </header>

    @include('partials.navbar')

    <main class="container py-4 flex-grow-1">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-top py-3 text-center text-body-secondary">
        <div class="container">© 2025 JobFinder Bandung</div>
    </footer>

    <div id="loading" class="d-none">
        <div class="spinner-border text-light" style="width:3rem;height:3rem" role="status">
            <span class="visually-hidden">Memproses...</span>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'), 'Accept': 'application/json' } });

        function showLoading() { $('#loading').removeClass('d-none').addClass('d-flex'); }
        function hideLoading() { $('#loading').removeClass('d-flex').addClass('d-none'); }

        $(document).on('ajaxStart', showLoading).on('ajaxStop', hideLoading);

        $(document).on('submit', 'form:not(.ajax-form)', showLoading);
        $(window).on('pageshow', hideLoading);

        function syncThemeIcon() {
            const dark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
            $('#theme-toggle').html(dark ? '<i class="bi bi-sun-fill"></i> Terang' : '<i class="bi bi-moon-stars-fill"></i> Gelap');
        }
        $('#theme-toggle').on('click', function () {
            const next = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-bs-theme', next);
            localStorage.setItem('theme', next);
            syncThemeIcon();
        });
        syncThemeIcon();
    </script>
    @stack('scripts')
</body>
</html>