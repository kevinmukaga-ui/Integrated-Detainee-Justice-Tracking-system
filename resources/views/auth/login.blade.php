<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hi Officer • Welcome to IDJTS Luzira</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon.png') }}?v={{ file_exists(public_path('images/favicon.png')) ? filemtime(public_path('images/favicon.png')) : 1 }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v={{ file_exists(public_path('favicon.ico')) ? filemtime(public_path('favicon.ico')) : 1 }}">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            height: 100%;
            width: 100%;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 20px;
            background-color: #0c0814;
            /* Atmospheric cinematic cosmic backdrop with planetary glow matching the reference image */
            background-image: 
                radial-gradient(circle at 18% 22%, rgba(249, 115, 22, 0.28) 0%, transparent 40%),
                radial-gradient(circle at 35% 10%, rgba(217, 70, 239, 0.2) 0%, transparent 45%),
                radial-gradient(circle at 85% 85%, rgba(74, 14, 78, 0.6) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(12, 8, 20, 0.95) 0%, #08050e 100%);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            color: #111827;
            line-height: 1.5;
            overflow-y: auto;
        }

        /* Ambient cosmic particles on background */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: 
                radial-gradient(1.5px 1.5px at 40px 60px, rgba(255, 255, 255, 0.5), transparent),
                radial-gradient(2px 2px at 120px 240px, rgba(250, 204, 21, 0.4), transparent),
                radial-gradient(1.5px 1.5px at 280px 140px, rgba(255, 255, 255, 0.35), transparent),
                radial-gradient(2px 2px at 450px 320px, rgba(249, 115, 22, 0.4), transparent),
                radial-gradient(1px 1px at 700px 90px, rgba(255, 255, 255, 0.6), transparent),
                radial-gradient(1.5px 1.5px at 850px 400px, rgba(250, 204, 21, 0.3), transparent);
            background-size: 550px 550px;
            opacity: 0.65;
            pointer-events: none;
        }

        /* -------------------------------------------------------------
           MAIN FLOATING MASTER CARD (Exact Width & Proportions as Reference)
           ------------------------------------------------------------- */
        .auth-master-card {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 860px; /* Bounded width: covers that width not a lot, exactly like reference */
            min-height: 530px;
            background: #ffffff;
            border-radius: 28px;
            padding: 10px;
            box-shadow: 
                0 30px 70px -15px rgba(0, 0, 0, 0.75),
                0 0 0 1px rgba(255, 255, 255, 0.12);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            align-items: stretch;
            margin: auto;
        }

        /* -------------------------------------------------------------
           LEFT COLUMN: HERO COSMIC ARTWORK (Matching Reference NextResume)
           ------------------------------------------------------------- */
        .hero-artwork {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 26px 24px;
            background-color: #12091c;
            /* Layered planetary horizon and fiery cosmic nebula */
            background-image: 
                radial-gradient(circle at 100% 25%, rgba(249, 115, 22, 0.35) 0%, transparent 45%),
                radial-gradient(circle at 20% 80%, rgba(147, 51, 234, 0.4) 0%, transparent 55%),
                linear-gradient(160deg, #1f0d2c 0%, #0d0614 70%, #170720 100%);
        }

        /* Luminous Planet Crescent Horizon Curve */
        .hero-artwork::before {
            content: '';
            position: absolute;
            top: -120px;
            right: -120px;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: radial-gradient(circle at 35% 35%, rgba(251, 146, 60, 0.35) 0%, rgba(249, 115, 22, 0.08) 50%, transparent 70%);
            border: 1.5px solid rgba(251, 146, 60, 0.25);
            box-shadow: 0 0 50px rgba(249, 115, 22, 0.2);
            pointer-events: none;
        }

        /* Secondary subtle planet on bottom left */
        .hero-artwork::after {
            content: '';
            position: absolute;
            bottom: -60px;
            left: -60px;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: radial-gradient(circle at 40% 40%, rgba(168, 85, 247, 0.2) 0%, transparent 70%);
            border: 1px solid rgba(168, 85, 247, 0.15);
            pointer-events: none;
        }

        /* Top Bar inside Left Artwork */
        .hero-top-nav {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .hero-top-label {
            font-size: 11px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.85);
            letter-spacing: 0.3px;
        }

        .hero-top-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .hero-top-link {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.75);
            text-decoration: none;
            cursor: pointer;
            transition: color 0.15s ease;
        }

        .hero-top-link:hover {
            color: #ffffff;
        }

        .hero-join-pill {
            font-size: 11px;
            font-weight: 600;
            color: #ffffff;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.45);
            padding: 3px 12px;
            border-radius: 9999px;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .hero-join-pill:hover {
            background: rgba(255, 255, 255, 0.22);
            border-color: #ffffff;
        }

        /* Center Artwork Branding (Exact NextResume Look) */
        .hero-center-brand {
            position: relative;
            z-index: 2;
            text-align: center;
            margin: auto 0;
            padding: 16px 0;
        }

        .hero-icon-box {
            width: 76px;
            height: 76px;
            margin: 0 auto 14px;
            background: rgba(255, 255, 255, 0.06);
            border: 1.5px solid rgba(249, 115, 22, 0.5);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 
                0 15px 35px -5px rgba(0, 0, 0, 0.6),
                0 0 25px rgba(249, 115, 22, 0.3);
            backdrop-filter: blur(8px);
        }

        .hero-emblem-img {
            width: 52px;
            height: 52px;
            object-fit: contain;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.5));
        }

        .hero-title-group {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 24px;
            font-weight: 900;
            color: #ffffff;
            letter-spacing: -0.3px;
        }

        .hero-title-accent {
            color: #fb923c; /* Warm orange/gold accent matching reference NextResume */
        }

        .hero-desc-text {
            font-size: 11.5px;
            color: rgba(243, 232, 255, 0.8);
            margin-top: 6px;
            letter-spacing: 0.4px;
        }

        /* Bottom Floating Bar inside Left Artwork */
        .hero-bottom-bar {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .hero-user-pill {
            display: flex;
            align-items: center;
            gap: 9px;
            background: rgba(0, 0, 0, 0.45);
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 4px 12px 4px 4px;
            border-radius: 9999px;
            backdrop-filter: blur(8px);
        }

        .hero-user-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #4a0e4e;
            border: 1.5px solid #fb923c;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 800;
            color: #facc15;
        }

        .hero-user-meta {
            line-height: 1.2;
        }

        .hero-user-name {
            font-size: 11px;
            font-weight: 700;
            color: #ffffff;
        }

        .hero-user-role {
            font-size: 9.5px;
            color: #d8b4fe;
        }

        /* Minimal Circular Carousel Arrows on Bottom-Right (Like Reference) */
        .hero-nav-arrows {
            display: flex;
            gap: 6px;
        }

        .hero-arrow-btn {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 11px;
            transition: all 0.15s ease;
        }

        .hero-arrow-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: #ffffff;
        }

        /* -------------------------------------------------------------
           RIGHT COLUMN: CLEAN WHITE LOGIN FORM (Matching Reference)
           ------------------------------------------------------------- */
        .login-panel {
            padding: 24px 32px 20px 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: #ffffff;
        }

        /* Top Brand Header */
        .panel-top-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .panel-brand-mark {
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .panel-brand-icon {
            width: 24px;
            height: 24px;
            object-fit: contain;
        }

        .panel-brand-text {
            font-size: 15px;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: -0.3px;
        }

        .panel-brand-text span {
            color: #fb923c;
        }

        .panel-lang-pill {
            font-size: 11px;
            font-weight: 600;
            color: #4b5563;
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
            padding: 3px 10px;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: default;
        }

        /* Welcome Greeting (Exact "Hi Developer / Welcome to NextResume" Style) */
        .greeting-section {
            text-align: center;
            margin-bottom: 20px;
        }

        .greeting-title {
            font-size: 26px;
            font-weight: 800;
            color: #111827;
            letter-spacing: -0.4px;
            line-height: 1.2;
            margin-bottom: 4px;
        }

        .greeting-sub {
            font-size: 12.5px;
            color: #6b7280;
            margin-top: 2px;
        }

        /* Form Controls */
        .auth-form {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .input-group {
            position: relative;
        }

        .clean-input {
            width: 100%;
            height: 42px;
            padding: 0 14px;
            font-size: 13.5px;
            color: #111827;
            background: #ffffff;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            outline: none;
            transition: all 0.15s ease;
        }

        .clean-input:focus {
            border-color: #fb923c;
            box-shadow: 0 0 0 3px rgba(251, 146, 60, 0.15);
        }

        .clean-input::placeholder {
            color: #9ca3af;
        }

        .input-toggle-eye {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #9ca3af;
            display: flex;
            align-items: center;
            padding: 4px;
        }

        .input-toggle-eye:hover {
            color: #4b5563;
        }

        .forgot-row {
            display: flex;
            justify-content: flex-end;
            margin-top: -4px;
            margin-bottom: 2px;
        }

        .forgot-link {
            font-size: 11.5px;
            color: #f97316; /* Subtle warm accent like the reference */
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            transition: color 0.15s ease;
        }

        .forgot-link:hover {
            color: #ea580c;
            text-decoration: underline;
        }

        /* Separator "— or —" */
        .divider-or {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 4px 0;
            position: relative;
        }

        .divider-or::before,
        .divider-or::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e5e7eb;
        }

        .divider-or span {
            padding: 0 10px;
            font-size: 11px;
            color: #9ca3af;
        }

        /* Google-Style Secondary Button (Persona Switcher) */
        .btn-google-style {
            width: 100%;
            height: 42px;
            background: #1e40af; /* Deep royal blue matching reference */
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            cursor: pointer;
            transition: all 0.15s ease;
            box-shadow: 0 2px 6px rgba(30, 64, 175, 0.2);
        }

        .btn-google-style:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(30, 64, 175, 0.3);
        }

        .btn-google-style svg {
            width: 16px;
            height: 16px;
        }

        /* Main Solid Login Button (Pill Style Like Reference) */
        .btn-main-login {
            width: 100%;
            height: 42px;
            background: #f95738; /* Vibrant coral-orange like the reference */
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.15s ease;
            box-shadow: 0 4px 12px rgba(249, 87, 56, 0.3);
        }

        .btn-main-login:hover {
            background: #e64526;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(249, 87, 56, 0.4);
        }

        /* Footer Text */
        .auth-footer-text {
            text-align: center;
            font-size: 11.5px;
            color: #6b7280;
            margin-top: 8px;
        }

        .auth-footer-text a {
            color: #f95738;
            font-weight: 700;
            text-decoration: none;
        }

        .auth-footer-text a:hover {
            text-decoration: underline;
        }

        /* Social / Agency Icons at Bottom (Exact Reference Detail) */
        .social-icon-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-top: 14px;
        }

        .social-circle-btn {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
            color: #4b5563;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            text-decoration: none;
            transition: all 0.15s ease;
            cursor: pointer;
        }

        .social-circle-btn:hover {
            background: #e5e7eb;
            color: #111827;
            transform: translateY(-1px);
        }

        /* Quick Persona Selector Drawer / Dropdown */
        .persona-quick-dock {
            margin-top: 10px;
            padding: 8px 10px;
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .persona-select {
            flex: 1;
            height: 32px;
            font-size: 11.5px;
            font-weight: 600;
            color: #0f172a;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
            padding: 0 8px;
            outline: none;
            cursor: pointer;
        }

        .persona-go-btn {
            height: 32px;
            padding: 0 12px;
            background: #4a0e4e;
            color: #facc15;
            border: none;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            white-space: nowrap;
        }

        .persona-go-btn:hover {
            background: #360939;
        }

        /* Flash Alerts */
        .flash-alert {
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .flash-alert-danger {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .flash-alert-info {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        /* Responsive */
        @media (max-width: 800px) {
            body {
                padding: 16px 10px;
            }

            .auth-master-card {
                grid-template-columns: 1fr;
                max-width: 440px;
                min-height: auto;
                border-radius: 20px;
            }

            .hero-artwork {
                padding: 20px;
                min-height: 240px;
            }

            .login-panel {
                padding: 24px 20px;
            }
        }
    </style>
</head>
<body>

    <!-- Centered Floating Master Card -->
    <div class="auth-master-card">

        <!-- =========================================================
             LEFT HALF: COSMIC ARTWORK (NextResume Reference Style)
             ========================================================= -->
        <div class="hero-artwork">
            <!-- Top Row -->
            <div class="hero-top-nav">
                <span class="hero-top-label">The Republic of Uganda</span>
                <div class="hero-top-actions">
                    <span class="hero-top-link">Gov Portal</span>
                    <a href="#persona" onclick="document.getElementById('personaSelect').focus();" class="hero-join-pill">Quick Access</a>
                </div>
            </div>

            <!-- Center Brand -->
            <div class="hero-center-brand">
                <div class="hero-icon-box">
                    <img src="{{ asset('images/judiciary-logo.png') }}" alt="Judiciary Emblem" class="hero-emblem-img">
                </div>
                <div class="hero-title-group">
                    <span>IDJTS</span>
                    <span class="hero-title-accent">Luzira</span>
                </div>
                <div class="hero-desc-text">
                    IDJTS LUZIRA PRISON &bull; Integrated Detainee Tracking &bull; Art. 23(6) Watchdog
                </div>
            </div>

            <!-- Bottom Floating User Pill + Carousel Arrows -->
            <div class="hero-bottom-bar">
                <div class="hero-user-pill">
                    <div class="hero-user-avatar">KM</div>
                    <div class="hero-user-meta">
                        <div class="hero-user-name">Kevin M.</div>
                        <div class="hero-user-role">Prison Administrator</div>
                    </div>
                </div>

                <div class="hero-nav-arrows">
                    <button type="button" class="hero-arrow-btn" onclick="cyclePersona(-1)" title="Previous role persona">&larr;</button>
                    <button type="button" class="hero-arrow-btn" onclick="cyclePersona(1)" title="Next role persona">&rarr;</button>
                </div>
            </div>
        </div>

        <!-- =========================================================
             RIGHT HALF: CLEAN WHITE LOGIN CONSOLE
             ========================================================= -->
        <div class="login-panel">
            <div>
                <!-- Top Brand Header Row -->
                <div class="panel-top-row">
                    <div class="panel-brand-mark">
                        <img src="{{ asset('images/judiciary-logo.png') }}" alt="Logo" class="panel-brand-icon">
                        <span class="panel-brand-text">IDJTS<span>Luzira</span></span>
                    </div>

                    <div class="panel-lang-pill">
                        <span>🇬🇧</span>
                        <span>EN</span>
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M6 9l6 6 6-6"/>
                        </svg>
                    </div>
                </div>

                <!-- Greeting Heading -->
                <div class="greeting-section">
                    <h1 class="greeting-title">Hi Officer</h1>
                    <p class="greeting-sub">Welcome to IDJTS Luzira Portal</p>
                </div>

                <!-- Flash Alerts -->
                @if(session('info'))
                    <div class="flash-alert flash-alert-info">
                        <span>ℹ {{ session('info') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="flash-alert flash-alert-danger">
                        <span>✕ {{ $errors->first() }}</span>
                    </div>
                @endif

                <!-- Credentials Form -->
                <form action="{{ route('login.post') }}" method="POST" class="auth-form" id="loginForm">
                    @csrf
                    <div class="input-group">
                        <input type="email" name="email" id="email" class="clean-input" placeholder="Email" value="{{ old('email', 'admin@luzira.go.ug') }}" required autofocus>
                    </div>

                    <div class="input-group">
                        <input type="password" name="password" id="password" class="clean-input" placeholder="Password" value="password123" required>
                        <button type="button" class="input-toggle-eye" onclick="togglePasswordVisibility()" aria-label="Toggle password visibility">
                            <svg id="eyeIcon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>

                    <div class="forgot-row">
                        <a href="javascript:void(0)" onclick="alert('For project defense, test credentials are automatically pre-filled. You can also use the evaluation role selector below.');" class="forgot-link">
                            Forgot password ?
                        </a>
                    </div>

                    <!-- Divider "— or —" -->
                    <div class="divider-or">
                        <span>or</span>
                    </div>

                    <!-- Google-Style Evaluation Access Button -->
                    <button type="button" onclick="submitQuickAdmin()" class="btn-google-style">
                        <svg viewBox="0 0 24 24">
                            <path fill="#ffffff" d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 15h-2v-6h2v6zm4 0h-2v-6h2v6zm2.5-9H6.5V6.5h11V8z"/>
                        </svg>
                        <span>Login with Institutional Admin</span>
                    </button>

                    <!-- Main Solid Coral-Orange/Purple Login Button -->
                    <button type="submit" class="btn-main-login">
                        Login
                    </button>
                </form>

                <!-- Footer Text -->
                <div class="auth-footer-text">
                    Don't have an account? <a href="#persona" onclick="document.getElementById('personaSelect').focus();">Sign Up</a>
                </div>
            </div>

            <!-- Bottom Evaluation Persona Dock & Agency Links -->
            <div>
                <!-- Fast Persona Switcher (Convenient for Project Defense) -->
                <form action="{{ route('quick.login') }}" method="POST" class="persona-quick-dock" id="quickRoleForm">
                    @csrf
                    <select name="user_id" id="personaSelect" class="persona-select" aria-label="Select evaluation persona">
                        @foreach($demoUsers as $u)
                            <option value="{{ $u->id }}" {{ $u->role === 'admin' ? 'selected' : '' }}>
                                {{ $u->name }} ({{ $u->role_label }})
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="persona-go-btn">Switch Role</button>
                </form>

                <!-- 4 Institutional Circular Icons (Matching Reference Bottom Social Icons) -->
                <div class="social-icon-row">
                    <span class="social-circle-btn" title="Uganda Judiciary (ECCMIS)">⚖</span>
                    <span class="social-circle-btn" title="Uganda Prisons Service (PMIS)">🏛</span>
                    <span class="social-circle-btn" title="Office of the Director of Public Prosecutions (ODPP)">📜</span>
                    <span class="social-circle-btn" title="Judicial Legal Aid / Defense">🛡</span>
                </div>
            </div>
        </div>

    </div>

    <!-- Hidden form for 1-click admin login -->
    @php
        $adminUser = $demoUsers->firstWhere('role', 'admin');
    @endphp
    @if($adminUser)
        <form id="adminQuickForm" action="{{ route('quick.login') }}" method="POST" style="display: none;">
            @csrf
            <input type="hidden" name="user_id" value="{{ $adminUser->id }}">
        </form>
    @endif

    <script>
        function togglePasswordVisibility() {
            const pwd = document.getElementById('password');
            if (pwd.type === 'password') {
                pwd.type = 'text';
            } else {
                pwd.type = 'password';
            }
        }

        function submitQuickAdmin() {
            const form = document.getElementById('adminQuickForm');
            if (form) {
                form.submit();
            } else {
                document.getElementById('loginForm').submit();
            }
        }

        // Cycling personas with the circular arrows
        const personaSelect = document.getElementById('personaSelect');
        function cyclePersona(direction) {
            if (!personaSelect) return;
            const len = personaSelect.options.length;
            let nextIndex = (personaSelect.selectedIndex + direction + len) % len;
            personaSelect.selectedIndex = nextIndex;
            
            // Update preview text if needed
            const selectedText = personaSelect.options[nextIndex].text;
            const parts = selectedText.split('(');
            if (parts[0]) {
                const nameEl = document.querySelector('.hero-user-name');
                if (nameEl) nameEl.textContent = parts[0].trim();
            }
            if (parts[1]) {
                const roleEl = document.querySelector('.hero-user-role');
                if (roleEl) roleEl.textContent = parts[1].replace(')', '').trim();
            }
        }
    </script>

</body>
</html>
