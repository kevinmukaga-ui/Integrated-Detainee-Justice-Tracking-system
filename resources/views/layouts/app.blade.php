<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - IDJTS Luzira Prison</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon.png') }}?v={{ file_exists(public_path('images/favicon.png')) ? filemtime(public_path('images/favicon.png')) : 1 }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v={{ file_exists(public_path('favicon.ico')) ? filemtime(public_path('favicon.ico')) : 1 }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ file_exists(public_path('css/app.css')) ? filemtime(public_path('css/app.css')) : 1 }}">
    @stack('styles')
</head>
<body>

    <div class="app-shell">
        <!-- 1. Fixed Pinned Sidebar -->
        <aside class="app-sidebar" id="appSidebar">
            <div class="sidebar-header">
                <a href="{{ route('dashboard') }}" class="brand-link" title="The Judiciary of Uganda - IDJTS Luzira Complex">
                    <img src="{{ asset('images/judiciary-logo.png') }}" alt="Judiciary of Uganda" class="brand-judiciary-logo">
                    <div class="brand-info">
                        <h1>IDJTS LUZIRA</h1>
                        <span>The Judiciary</span>
                    </div>
                </a>
                <button type="button" class="sidebar-close-btn" onclick="toggleSidebar(false)" aria-label="Close Navigation">✕</button>
            </div>

            @php
                $u = auth()->user();
                $role = $u->role;

                // Enterprise Role-Based Access Scopes:
                $canSeeDetainees = in_array($role, ['admin', 'records_officer', 'court_liaison', 'it_officer', 'state_attorney']);
                $canSeeRemandWatch = true; // Fundamental human rights watchdog across all stakeholders (Prisons, Judiciary, ODPP, Legal Aid)
                $canSeeCases = in_array($role, ['admin', 'court_registry', 'state_attorney', 'legal_aid', 'court_liaison']);
                $canSeeCalendar = in_array($role, ['admin', 'court_liaison', 'court_registry', 'state_attorney', 'legal_aid']);
                $canSeeTransfers = in_array($role, ['admin', 'records_officer', 'court_liaison']);
                $canSeeReleases = in_array($role, ['admin', 'records_officer', 'legal_aid']);
                $canSeeInterop = in_array($role, ['admin', 'it_officer', 'court_registry']);
                $canSeeAuditLogs = in_array($role, ['admin', 'it_officer']);

                $scopeLabels = [
                    'admin' => 'Full Administrative Oversight',
                    'records_officer' => 'Custodial Admissions & Muster Roll',
                    'court_liaison' => 'Court Escort & Production Schedules',
                    'court_registry' => 'Judicial Filings & Cause Lists',
                    'state_attorney' => 'Prosecution & Remand Limitation',
                    'legal_aid' => 'Defense & Article 23(6) Bail Watch',
                    'it_officer' => 'ICT & Interoperability Bus',
                ];
            @endphp

            <div class="sidebar-scroll">
                <!-- Group 1: Core Operations -->
                <div>
                    <div class="nav-group-title">
                        @if($role === 'court_registry')
                            Judicial Registry
                        @elseif($role === 'state_attorney')
                            Prosecution Desk
                        @elseif($role === 'legal_aid')
                            Defense Advocacy
                        @elseif($role === 'records_officer')
                            Inmate Custody
                        @elseif($role === 'court_liaison')
                            Court Escort Unit
                        @else
                            Core Operations
                        @endif
                    </div>
                    <ul class="nav-list">
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                <div class="nav-link-left">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                    </svg>
                                    <span>Dashboard</span>
                                </div>
                            </a>
                        </li>

                        @if($canSeeDetainees)
                            <li class="nav-item">
                                <a href="{{ route('detainees.index') }}" class="{{ request()->routeIs('detainees.*') ? 'active' : '' }}">
                                    <div class="nav-link-left">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                        <span>Detainees</span>
                                    </div>
                                    <span class="nav-pill">{{ \App\Models\Detainee::whereIn('custody_status', ['Remand', 'Convicted'])->count() }}</span>
                                </a>
                            </li>
                        @endif

                        @if($canSeeRemandWatch)
                            <li class="nav-item">
                                <a href="{{ route('remand-watch.index') }}" class="{{ request()->routeIs('remand-watch.*') ? 'active' : '' }}">
                                    <div class="nav-link-left">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span>Remand Watch (Art. 23)</span>
                                    </div>
                                    @php
                                        $overdueCount = \App\Models\Detainee::where('custody_status', 'Remand')->get()->filter(fn($d) => $d->remand_alert_level['level'] === 'overdue')->count();
                                    @endphp
                                    @if($overdueCount > 0)
                                        <span class="nav-pill pill-alert" title="{{ $overdueCount }} remand overstay alerts">{{ $overdueCount }}</span>
                                    @endif
                                </a>
                            </li>
                        @endif

                        @if($canSeeCases)
                            <li class="nav-item">
                                <a href="{{ route('cases.index') }}" class="{{ request()->routeIs('cases.*') ? 'active' : '' }}">
                                    <div class="nav-link-left">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        <span>Court Cases</span>
                                    </div>
                                </a>
                            </li>
                        @endif

                        @if($canSeeCalendar)
                            <li class="nav-item">
                                <a href="{{ route('appearances.index') }}" class="{{ request()->routeIs('appearances.*') ? 'active' : '' }}">
                                    <div class="nav-link-left">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <span>Court Calendar</span>
                                    </div>
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>

                <!-- Group 2: Custody Movements (Only displayed for roles handling movements/releases) -->
                @if($canSeeTransfers || $canSeeReleases)
                    <div>
                        <div class="nav-group-title">
                            @if($role === 'legal_aid')
                                Bail Releases
                            @else
                                Custody Movements
                            @endif
                        </div>
                        <ul class="nav-list">
                            @if($canSeeTransfers)
                                <li class="nav-item">
                                    <a href="{{ route('transfers.index') }}" class="{{ request()->routeIs('transfers.*') ? 'active' : '' }}">
                                        <div class="nav-link-left">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                            </svg>
                                            <span>Transfers</span>
                                        </div>
                                    </a>
                                </li>
                            @endif

                            @if($canSeeReleases)
                                <li class="nav-item">
                                    <a href="{{ route('releases.index') }}" class="{{ request()->routeIs('releases.*') ? 'active' : '' }}">
                                        <div class="nav-link-left">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            <span>Discharges</span>
                                        </div>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                @endif

                <!-- Group 3: Inter-Agency & Audits (Only displayed for roles handling IT/Judiciary sync/Audits) -->
                @if($canSeeInterop || $canSeeAuditLogs)
                    <div>
                        <div class="nav-group-title">Interoperability & Audits</div>
                        <ul class="nav-list">
                            @if($canSeeInterop)
                                <li class="nav-item">
                                    <a href="{{ route('interop.index') }}" class="{{ request()->routeIs('interop.*') ? 'active' : '' }}">
                                        <div class="nav-link-left">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                            </svg>
                                            <span>Interoperability</span>
                                        </div>
                                        <span class="nav-pill" style="background: rgba(250, 204, 21, 0.2); color: #facc15; border: 1px solid rgba(250, 204, 21, 0.5);">ECCMIS</span>
                                    </a>
                                </li>
                            @endif

                            @if($canSeeAuditLogs)
                                <li class="nav-item">
                                    <a href="{{ route('audit-logs.index') }}" class="{{ request()->routeIs('audit-logs.*') ? 'active' : '' }}">
                                        <div class="nav-link-left">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                                            </svg>
                                            <span>Audit Logs</span>
                                        </div>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                @endif
            </div>

            <div class="sidebar-footer">
                <div class="sidebar-officer-badge">
                    <div class="officer-badge-top">
                        <span class="officer-badge-role">{{ $u->role_label }}</span>
                        <span class="officer-badge-dot" title="Authorized System Node"></span>
                    </div>
                    <div class="officer-badge-agency">{{ $u->institution ?? 'Uganda Prisons Service' }}</div>
                    <div class="officer-badge-scope">{{ $scopeLabels[$role] ?? 'Operational Clearance' }}</div>
                </div>
                <div class="sidebar-footer-bottom">
                    <span>MUBS BBC 2026</span>
                    <span style="color: #10b981;">● Online</span>
                </div>
            </div>
        </aside>

        <!-- Mobile / Tablet Sidebar Backdrop -->
        <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar(false)"></div>

        <!-- 2. Main Viewport Area -->
        <div class="app-viewport">
            <!-- Pinned Topbar (Clean, Non-Colliding Layout) -->
            <header class="app-topbar">
                <div class="topbar-left">
                    <button type="button" class="sidebar-toggle-btn" id="sidebarToggleBtn" onclick="toggleSidebar()" aria-label="Toggle Navigation">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div class="topbar-title">
                        <h2>@yield('header_title', 'Luzira Complex Detainee Justice Dashboard')</h2>
                        <p>Uganda Prisons • Judiciary (ECCMIS) • ODPP (PROCAMIS)</p>
                    </div>
                </div>

                <div class="topbar-right">
                    <!-- Station Badge -->
                    <div class="station-tag" title="{{ auth()->user()->station?->name ?? 'Luzira Complex' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span>{{ auth()->user()->station?->code ?? 'LUP' }}</span>
                    </div>

                    <!-- Role Switcher Form (Clean & Concise Options) -->
                    <form action="{{ route('quick.login') }}" method="POST" id="roleSwitchForm" class="role-quick-select">
                        @csrf
                        <label for="persona_select">Role:</label>
                        <select name="user_id" id="persona_select" onchange="document.getElementById('roleSwitchForm').submit();" title="Switch acting role for project defense testing">
                            @php
                                $roleShortLabels = [
                                    'admin' => 'Admin (M. Kevin)',
                                    'records_officer' => 'Records (A. Mary)',
                                    'court_liaison' => 'Court Liaison (M. Susan)',
                                    'it_officer' => 'IT / PMIS (I. Patience)',
                                    'court_registry' => 'Judiciary (B. Tom)',
                                    'state_attorney' => 'ODPP (J. Kigozi)',
                                    'legal_aid' => 'Legal Aid (D. Namakula)',
                                ];
                                $allDemoUsers = \App\Models\User::orderBy('id')->get();
                            @endphp
                            @foreach($allDemoUsers as $u)
                                <option value="{{ $u->id }}" {{ auth()->id() === $u->id ? 'selected' : '' }}>
                                    {{ $roleShortLabels[$u->role] ?? $u->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>

                    <!-- Notifications Bell -->
                    @php
                        $unreadCount = \App\Models\Notification::where(function($q) {
                            $q->where('user_id', auth()->id())
                              ->orWhere('target_role', auth()->user()->role)
                              ->orWhereNull('target_role');
                        })->where('is_read', false)->count();
                    @endphp
                    <a href="{{ route('notifications.index') }}" class="notification-bell-btn" title="View Notifications ({{ $unreadCount }} unread)">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        @if($unreadCount > 0)
                            <span class="notification-badge-dot">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
                        @endif
                    </a>

                    <!-- Compact User Chip -->
                    <div class="user-chip">
                        <div class="user-avatar">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                        <span class="user-name" title="{{ auth()->user()->name }}">{{ auth()->user()->name }}</span>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm" title="Sign out">
                            Logout
                        </button>
                    </form>
                </div>
            </header>

            <!-- 3. Independent Scrollable Content Area -->
            <main class="app-content">
                <div class="content-inner">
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

                    <!-- Yielded Page Content -->
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- Standalone Vanilla JS -->
    <script src="{{ asset('js/app.js') }}?v={{ file_exists(public_path('js/app.js')) ? filemtime(public_path('js/app.js')) : 1 }}"></script>
    @stack('scripts')
</body>
</html>
