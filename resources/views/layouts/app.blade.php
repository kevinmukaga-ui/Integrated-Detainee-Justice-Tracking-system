<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Integrated Detainee Justice Tracking System (Luzira)</title>
    <!-- Standalone Institutional Styles (Zero NPM Dependency) -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>

    <!-- Demo Role-Switcher Bar (Crucial for Project Defenses & Examiner Testing) -->
    <div class="demo-role-bar">
        <div class="role-pill-group">
            <span style="font-weight: 700; color: #94a3b8; margin-right: 4px;">TEST USER ROLE:</span>
            @php
                $allDemoUsers = \App\Models\User::orderBy('id')->get();
            @endphp
            @foreach($allDemoUsers as $u)
                <form action="{{ route('quick.login') }}" method="POST">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ $u->id }}">
                    <button type="submit" class="demo-role-btn {{ auth()->id() === $u->id ? 'active' : '' }}" title="{{ $u->email }} ({{ $u->institution }})">
                        {{ $u->name }} ({{ $u->role_label }})
                    </button>
                </form>
            @endforeach
        </div>
        <div style="color: #64748b; font-size: 11px;">
            Luzira Complex Justice Node | Makerere University Business School
        </div>
    </div>

    <div class="app-container">
        <!-- Sidebar Navigation -->
        <aside class="app-sidebar">
            <div class="sidebar-header">
                <a href="{{ route('dashboard') }}" class="sidebar-brand">
                    <div class="brand-badge">UG</div>
                    <div class="brand-text">
                        <h1>IDJTS LUZIRA</h1>
                        <span>Detainee Justice System</span>
                    </div>
                </a>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-section-title">Core Operations</div>
                
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <div class="nav-link-content">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span>Dashboard</span>
                    </div>
                </a>

                <a href="{{ route('detainees.index') }}" class="nav-link {{ request()->routeIs('detainees.*') ? 'active' : '' }}">
                    <div class="nav-link-content">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span>Detainee Register</span>
                    </div>
                    <span class="nav-count-badge">{{ \App\Models\Detainee::whereIn('custody_status', ['Remand', 'Convicted'])->count() }}</span>
                </a>

                <a href="{{ route('remand-watch.index') }}" class="nav-link {{ request()->routeIs('remand-watch.*') ? 'active' : '' }}">
                    <div class="nav-link-content">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Remand Limit Watch</span>
                    </div>
                    @php
                        $overdueCount = \App\Models\Detainee::where('custody_status', 'Remand')->get()->filter(fn($d) => $d->remand_alert_level['level'] === 'overdue')->count();
                    @endphp
                    @if($overdueCount > 0)
                        <span class="nav-count-badge badge-alert">{{ $overdueCount }} Alert</span>
                    @endif
                </a>

                <a href="{{ route('cases.index') }}" class="nav-link {{ request()->routeIs('cases.*') ? 'active' : '' }}">
                    <div class="nav-link-content">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Court Cases & Charges</span>
                    </div>
                </a>

                <a href="{{ route('appearances.index') }}" class="nav-link {{ request()->routeIs('appearances.*') ? 'active' : '' }}">
                    <div class="nav-link-content">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>Court Calendar & Escort</span>
                    </div>
                </a>

                <div class="nav-section-title">Movements & Custody</div>

                <a href="{{ route('transfers.index') }}" class="nav-link {{ request()->routeIs('transfers.*') ? 'active' : '' }}">
                    <div class="nav-link-content">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                        <span>Inter-Station Transfers</span>
                    </div>
                </a>

                <a href="{{ route('releases.index') }}" class="nav-link {{ request()->routeIs('releases.*') ? 'active' : '' }}">
                    <div class="nav-link-content">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Discharge & Releases</span>
                    </div>
                </a>

                <div class="nav-section-title">Interoperability & Audits</div>

                <a href="{{ route('interop.index') }}" class="nav-link {{ request()->routeIs('interop.*') ? 'active' : '' }}">
                    <div class="nav-link-content">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        <span>Interoperability Bridge</span>
                    </div>
                    <span class="nav-count-badge" style="background:#0284c7;">PMIS/ECCMIS</span>
                </a>

                <a href="{{ route('audit-logs.index') }}" class="nav-link {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}">
                    <div class="nav-link-content">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                        <span>System Audit Trail</span>
                    </div>
                </a>
            </nav>

            <div class="sidebar-footer">
                <div class="user-snippet">
                    <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                    <div class="user-meta" style="flex: 1; min-width: 0;">
                        <h4 style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ auth()->user()->name }}</h4>
                        <p style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ auth()->user()->role_label }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Body -->
        <div class="app-main">
            <!-- Header -->
            <header class="app-header">
                <div class="header-left">
                    <h2>@yield('header_title', 'Luzira Detainee Justice Tracking Dashboard')</h2>
                    <p>@yield('header_subtitle', 'Real-time inter-agency monitoring across Uganda Prisons, Judiciary & ODPP')</p>
                </div>

                <div class="header-actions">
                    <!-- Notification Bell -->
                    @php
                        $unreadNotificationsCount = \App\Models\Notification::where(function($q) {
                            $q->where('user_id', auth()->id())
                              ->orWhere('target_role', auth()->user()->role)
                              ->orWhereNull('target_role');
                        })->where('is_read', false)->count();
                    @endphp
                    <a href="{{ route('notifications.index') }}" class="btn btn-secondary btn-icon" title="Notifications" style="position: relative;">
                        <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        @if($unreadNotificationsCount > 0)
                            <span style="position: absolute; top: -5px; right: -5px; background: #dc2626; color: #fff; font-size: 10px; font-weight: 700; width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                {{ $unreadNotificationsCount }}
                            </span>
                        @endif
                    </a>

                    <!-- Admission Shortcut -->
                    <a href="{{ route('detainees.create') }}" class="btn btn-primary">
                        <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span>Admit Detainee</span>
                    </a>

                    <!-- Logout Button -->
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm" title="Sign out of system">
                            Logout
                        </button>
                    </form>
                </div>
            </header>

            <!-- Content Area -->
            <main class="content-wrapper">
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="alert alert-success">
                        <span>✓ {{ session('success') }}</span>
                    </div>
                @endif

                @if(session('danger'))
                    <div class="alert alert-danger">
                        <span>✕ {{ session('danger') }}</span>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="alert alert-warning">
                        <span>⚠ {{ session('warning') }}</span>
                    </div>
                @endif

                @if(session('info'))
                    <div class="alert alert-info">
                        <span>ℹ {{ session('info') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Standalone Vanilla JS -->
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
