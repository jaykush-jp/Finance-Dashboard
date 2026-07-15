<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} · Take control of your money</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <div class="bg-decor"><span></span><span></span><span></span></div>

    <div style="position:relative;z-index:1;max-width:1100px;margin:0 auto;padding:24px;">
        <nav class="d-flex justify-between align-center" style="padding:14px 0;">
            <div class="brand" style="padding:0;">
                <div class="brand-logo"><i class="bi bi-wallet2"></i></div>
                <div class="brand-text">{{ config('app.name') }}</div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('login') }}" class="btn-soft">Sign in</a>
                <a href="{{ route('register') }}" class="btn-grad">Get started</a>
            </div>
        </nav>

        <header class="text-center" style="padding:90px 0 60px;">
            <span class="pill pill-blue mb-3" style="display:inline-flex;">💸 Your money, beautifully organised</span>
            <h1 style="font-size:3.2rem;font-weight:800;letter-spacing:-.03em;line-height:1.1;margin:16px 0;">
                Take full control of your<br><span style="background:var(--gradient);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;">personal finances</span>
            </h1>
            <p class="muted" style="font-size:1.15rem;max-width:640px;margin:0 auto 30px;">
                Track income and expenses, manage bank accounts and cash, set budgets and goals, watch investments grow — all with automatic balance syncing and gorgeous analytics.
            </p>
            <div class="d-flex gap-3 justify-center" style="justify-content:center;">
                <a href="{{ route('register') }}" class="btn-grad" style="padding:14px 28px;font-size:1.05rem;">Create free account <i class="bi bi-arrow-right"></i></a>
                <a href="{{ route('login') }}" class="btn-soft" style="padding:14px 28px;font-size:1.05rem;">I have an account</a>
            </div>
        </header>

        <section class="stat-grid" style="margin-top:20px;">
            @php
                $features = [
                    ['bi-bank','Bank & Cash','Manage unlimited accounts with live balances','bg-grad-blue'],
                    ['bi-arrow-left-right','Auto-Balancing','Every transaction updates balances instantly','bg-grad-green'],
                    ['bi-pie-chart','Budgets & Goals','Plan spending and hit savings targets','bg-grad-violet'],
                    ['bi-graph-up-arrow','Investments','Track returns across all asset classes','bg-grad-pink'],
                    ['bi-receipt','Bills & EMIs','Never miss a payment with reminders','bg-grad-amber'],
                    ['bi-shield-check','Secure','Roles, policies and full activity logging','bg-grad-indigo'],
                ];
            @endphp
            @foreach($features as $f)
                <div class="card-glass stat-card">
                    <div class="stat-icon {{ $f[3] }}"><i class="bi {{ $f[0] }}"></i></div>
                    <div class="fw-bold" style="font-size:1.05rem;margin-bottom:4px;">{{ $f[1] }}</div>
                    <div class="muted" style="font-size:.9rem;">{{ $f[2] }}</div>
                </div>
            @endforeach
        </section>

        <footer class="text-center muted" style="padding:60px 0 30px;font-size:.85rem;">
            © {{ date('Y') }} {{ config('app.name') }}. Built with Laravel.
        </footer>
    </div>
</body>
</html>
