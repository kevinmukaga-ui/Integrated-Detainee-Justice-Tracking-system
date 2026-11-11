<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - IDJTS Luzira Prison</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>

    <div class="app-wrapper">
        <!-- 1. System Utility Top Bar (Unified Scroll Flow) -->
        <header class="system-topbar">
            <div class="system-topbar-meta">
                <span class="system-node-tag">UG-JUSTICE-LUP-NODE</span>
                <span style="color: #64748b;">|</span>
                <span>Makerere University Business School • Bachelor of Business Computing</span>
            </div>

            <!-- Role Switcher (For Evaluation & Supervisor Testing) -->
            <div class="system-topbar-roles">
                <span class="label">ACTING USER ROLE:</span>
                @php
                    $allDemoUsers = \App\Models\User::orderBy('id')->get();
                @endphp
                @foreach($allDemoUsers as $u)
                    <form action="{{ route('quick.login') }}" method="POST" style="display: inline;">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $u->id }}">
                        <button type="submit" class="role-switcher-btn {{ auth()->id() === $u->id ? 'active' : '' }}" title="{{ $u->institution }} ({{ $u->email }})">
                            {{ $u->name }} ({{ $u->role_label }})
                        </button>
                    </form>
                @endforeach
            </div>
        </header>

        <!-- 2. Primary Navigation Header (Moves naturally with document scroll) -->
        <header class="main-header">
            <a href="{{ route('dashboard') }}" class="main-header-brand">
                <div class="brand-crest">UG</div>
                <div class="brand-titles">
                    <h1>IDJTS LUZIRA PRISON</h1>
                    <span>Integrated Detainee Justice Tracking System (Uganda)</span>
                </div>
            </a>

            <div class="main-header-actions">
                <div class="station-badge">
                    <svg style="width: 14px; height: 14px; color: #0284c7;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span>{{ auth()->user()->station?->name ?? 'Luzira Prison Complex' }}</span>
                </div>

                <!-- Notifications Pill -->
                @php
                    $unreadCount = \App\Models\Notification::where(function($q) {
                        $q->where('user_id', auth()->id())
                          ->orWhere('target_role', auth()->user()->role)
                          ->orWhereNull('target_role');
                    })->where('is_read', false)->count();
                @endphp
                <a href="{{ route('notifications.index') }}" class="btn btn-secondary btn-icon" title="View Notifications" style="position: relative;">
                    <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    @if($unreadCount > 0)
                        <span style="position: absolute; top: -4px; right: -4px; background: #dc2626; color: #ffffff; font-size: 10px; font-weight: 700; width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            {{ $unreadCount }}
                        </span>
                    @endif
                </a>

                <!-- User Profile Chip -->
                <div class="user-profile-chip">
                    <div class="user-avatar-chip">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <div class="user-info-chip">
                        <strong>{{ auth()->user()->name }}</strong>
                        <span>{{ auth()->user()->role_label }}</span>
                    </div>
                </div>

                <!-- Logout -->
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-sm" title="Sign out">
                        Logout
                    </button>
                </form>
            </div>
        </header>

        <!-- 3. Workspace Layout (Sidebar and Content flow together naturally down the page) -->
        <div class="workspace-layout">
            <!-- Left Sidebar Navigation -->
            <aside class="workspace-sidebar">
                <div class="sidebar-panel">
                    <div class="sidebar-category-title">Core Modules</div>
                    <ul class="sidebar-nav-list">
                        <li class="sidebar-nav-item">
                            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                <div class="nav-item-content">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                    </svg>
                                    <span>Dashboard Overview</span>
                                </div>
                            </a>
                        </li>

                        <li class="sidebar-nav-item">
                            <a href="{{ route('detainees.index') }}" class="{{ request()->routeIs('detainees.*') ? 'active' : '' }}">
                                <div class="nav-item-content">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    <span>Detainee Register</span>
                                </div>
                                <span class="nav-counter">{{ \App\Models\Detainee::whereIn('custody_status', ['Remand', 'Convicted'])->count() }}</span>
                            </a>
                        </li>

                        <li class="sidebar-nav-item">
                            <a href="{{ route('remand-watch.index') }}" class="{{ request()->routeIs('remand-watch.*') ? 'active' : '' }}">
                                <div class="nav-item-content">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Remand Watch (Art. 23)</span>
                                </div>
                                @php
                                    $overdueCount = \App\Models\Detainee::where('custody_status', 'Remand')->get()->filter(fn($d) => $d->remand_alert_level['level'] === 'overdue')->count();
                                @endphp
                                @if($overdueCount > 0)
                                    <span class="nav-counter alert">{{ $overdueCount }} Alert</span>
                                @endif
                            </a>
                        </li>

                        <li class="sidebar-nav-item">
                            <a href="{{ route('cases.index') }}" class="{{ request()->routeIs('cases.*') ? 'active' : '' }}">
                                <div class="nav-item-content">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <span>Court Cases & Charges</span>
                                </div>
                            </a>
                        </li>

                        <li class="sidebar-nav-item">
                            <a href="{{ route('appearances.index') }}" class="{{ request()->routeIs('appearances.*') ? 'active' : '' }}">
                                <div class="nav-item-content">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span>Court Calendar & Escort</span>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="sidebar-panel">
                    <div class="sidebar-category-title">Custody Movements</div>
                    <ul class="sidebar-nav-list">
                        <li class="sidebar-nav-item">
                            <a href="{{ route('transfers.index') }}" class="{{ request()->routeIs('transfers.*') ? 'active' : '' }}">
                                <div class="nav-item-content">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                    </svg>
                                    <span>Inter-Station Transfers</span>
                                </div>
                            </a>
                        </li>

                        <li class="sidebar-nav-item">
                            <a href="{{ route('releases.index') }}" class="{{ request()->routeIs('releases.*') ? 'active' : '' }}">
                                <div class="nav-item-content">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Discharge & Releases</span>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="sidebar-panel">
                    <div class="sidebar-category-title">Inter-Agency & Audits</div>
                    <ul class="sidebar-nav-list">
                        <li class="sidebar-nav-item">
                            <a href="{{ route('interop.index') }}" class="{{ request()->routeIs('interop.*') ? 'active' : '' }}">
                                <div class="nav-item-content">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                    <span>Interoperability Hub</span>
                                </div>
                                <span class="nav-counter" style="background: #e0f2fe; color: #0284c7;">ECCMIS</span>
                            </a>
                        </li>

                        <li class="sidebar-nav-item">
                            <a href="{{ route('audit-logs.index') }}" class="{{ request()->routeIs('audit-logs.*') ? 'active' : '' }}">
                                <div class="nav-item-content">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                                    </svg>
                                    <span>System Audit Trail</span>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
            </aside>

            <!-- Main Content Container -->
            <main class="workspace-content">
                <!-- Content Header Block -->
                <div class="content-header">
                    <div class="content-header-titles">
                        <h2>@yield('header_title', 'Luzira Detainee Justice Tracking Dashboard')</h2>
                        <p>@yield('header_subtitle', 'Real-time justice coordination across Uganda Prisons, Judiciary & ODPP')</p>
                    </div>

                    <div class="content-header-actions">
                        <a href="{{ route('detainees.create') }}" class="btn btn-primary">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Admit Detainee</span>
                        </a>
                        <a href="{{ route('appearances.sheet', ['date' => date('Y-m-d')]) }}" target="_blank" class="btn btn-secondary">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                            </svg>
                            <span>Escort Sheet</span>
                        </a>
                    </div>
                </div>

                <!-- Flash Notifications -->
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

                <!-- Yielded View Content -->
                @yield('content')
            </main>
        </div>

        <!-- 4. System Footer -->
        <footer class="system-footer">
            <div>
                <strong>IDJTS Luzira</strong> — Integrated Detainee Justice Tracking System | Faculty of Computing & Informatics, Makerere University Business School (2026)
            </div>
            <div>
                Compliant with <em>Uganda Constitution (Art. 23)</em> & <em>Data Protection and Privacy Act (2019)</em>
            </div>
        </footer>
    </div>

    <!-- Standalone Vanilla JS -->
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
