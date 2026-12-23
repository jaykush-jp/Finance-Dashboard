<!DOCTYPE html>
<html lang="en" data-theme="{{ auth()->user()->theme ?? 'light' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <div class="bg-decor"><span></span><span></span><span></span></div>
    <div class="overlay"></div>

    <div class="app-shell">
        @include('partials.sidebar')

        <div class="main">
            @include('partials.topbar')

            <main class="content">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Quick-add floating button — one-tap daily entry on mobile --}}
    <a href="{{ route('expense.index') }}" class="fab-add" data-fab-add title="Add transaction" aria-label="Add transaction">
        <i class="bi bi-plus-lg"></i>
    </a>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        // Quick-add FAB: open the transaction modal if this page has one,
        // otherwise fall back to navigating to the Expense page (href).
        document.querySelector('[data-fab-add]')?.addEventListener('click', function (e) {
            var modal = document.getElementById('txModal');
            if (modal && window.bootstrap) {
                e.preventDefault();
                if (typeof resetTxForm === 'function') resetTxForm();
                bootstrap.Modal.getOrCreateInstance(modal).show();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
