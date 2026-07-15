@php $notifications = auth()->user()->unreadNotifications ?? collect(); @endphp
<header class="topbar">
    <button class="icon-btn menu-toggle" id="menuToggle" type="button"><i class="bi bi-list"></i></button>
    <button class="icon-btn" id="sidebarCollapse" type="button"><i class="bi bi-layout-sidebar"></i></button>

    <div class="search-box">
        <i class="bi bi-search"></i>
        <input type="text" placeholder="Search transactions, accounts…" id="globalSearch">
    </div>

    <div class="topbar-spacer"></div>

    <button class="icon-btn" id="themeToggle" type="button" title="Toggle theme"><i class="bi bi-moon-stars"></i></button>

    <div style="position:relative;">
        <button class="icon-btn" id="notifToggle" type="button">
            <i class="bi bi-bell"></i>
            @if($notifications->count())
                <span style="position:absolute;top:6px;right:6px;width:9px;height:9px;background:var(--accent-red);border-radius:50%;"></span>
            @endif
        </button>
        <div class="dropdown-panel" id="notifPanel">
            <div style="padding:12px 14px;font-weight:700;border-bottom:1px solid var(--border);">Notifications</div>
            @forelse($notifications->take(6) as $n)
                <div style="padding:12px 14px;display:flex;gap:11px;align-items:flex-start;">
                    <div class="tx-ico bg-grad-indigo" style="width:34px;height:34px;font-size:.9rem;"><i class="bi {{ $n->data['icon'] ?? 'bi-info-circle' }}"></i></div>
                    <div style="flex:1;">
                        <div style="font-weight:600;font-size:.85rem;">{{ $n->data['title'] ?? 'Notification' }}</div>
                        <div class="muted" style="font-size:.78rem;">{{ $n->data['message'] ?? '' }}</div>
                    </div>
                </div>
            @empty
                <div class="muted text-center" style="padding:26px 14px;">You're all caught up 🎉</div>
            @endforelse
        </div>
    </div>

    <a href="{{ route('profile.edit') }}" class="d-flex align-center gap-2" style="margin-left:6px;">
        <img src="{{ auth()->user()->avatar_url }}" alt="avatar" class="avatar">
        <div style="line-height:1.1;">
            <div class="fw-bold" style="font-size:.88rem;">{{ auth()->user()->name }}</div>
            <div class="muted" style="font-size:.74rem;">{{ auth()->user()->email }}</div>
        </div>
    </a>
</header>
