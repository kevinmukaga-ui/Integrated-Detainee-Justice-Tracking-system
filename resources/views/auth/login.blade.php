<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>Hi Officer • IDJTS LUZIRA PRISON</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon.png') }}?v={{ file_exists(public_path('images/favicon.png')) ? filemtime(public_path('images/favicon.png')) : 1 }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v={{ file_exists(public_path('favicon.ico')) ? filemtime(public_path('favicon.ico')) : 1 }}">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            min-height: 100%;
            overflow-x: hidden;
            overflow-y: auto;
        }

        body {
            min-height: 100vh;
            margin: 0;
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            /* Solid prestigious judicial background - NOT just dark, zero gradients */
            background-color: #f3edf5;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: #0f172a;
            overflow-x: hidden;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* -------------------------------------------------------------
           MAIN FLOATING MASTER CARD (Covers that width not a lot)
           ------------------------------------------------------------- */
        .auth-master-card {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 860px;
            min-height: 520px;
            background-color: #ffffff; /* Single solid white - zero gradients */
            border-radius: 32px;
            padding: 10px;
            border: 1px solid #e5dbe8;
            box-shadow: 
                0 20px 50px rgba(74, 14, 78, 0.09),
                0 4px 16px rgba(0, 0, 0, 0.05);
            display: grid;
            grid-template-columns: 410px 1fr;
            gap: 12px;
            align-items: stretch;
            margin: auto; /* Ensures seamless vertical scrolling without cutoff */
            box-sizing: border-box;
        }

        /* -------------------------------------------------------------
           LEFT HERO SECTION
           Exact trapezoid shape from user's diagram:
           Top-right width is wider than bottom-right!
           Smooth rounded radius on all corners including the slanting line!
           Single solid background color - zero gradients!
           ------------------------------------------------------------- */
        .hero-section {
            position: relative;
            width: 100%;
            height: 100%;
            min-height: 490px;
            /* Single solid Judiciary Royal Purple color - zero gradients */
            background-color: #4a0e4e;
            /* Rounded trapezoid with smooth corners on the slanting line */
            clip-path: url(#heroRoundedTrapezoid);
            -webkit-clip-path: url(#heroRoundedTrapezoid);
            border-radius: 24px;
            padding: 26px 26px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: #ffffff;
            box-sizing: border-box;
        }

        /* Top Row in Hero */
        .hero-top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .hero-state-title {
            font-size: 11px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .hero-state-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background-color: #facc15; /* Judicial Gold */
            display: inline-block;
        }

        .hero-badge-pill {
            font-size: 10.5px;
            font-weight: 700;
            color: #facc15;
            background-color: #3b093f; /* Solid dark purple pill */
            border: 1px solid #7c1c82;
            padding: 3px 10px;
            border-radius: 9999px;
            letter-spacing: 0.3px;
        }

        /* Centerpiece Branding (Our System Idea) */
        .hero-centerpiece {
            text-align: center;
            margin: auto 0;
            padding-right: 18px; /* account for right slant */
        }

        .hero-crest-circle {
            width: 76px;
            height: 76px;
            margin: 0 auto 12px;
            background-color: #38083c; /* Solid flat color */
            border: 2px solid #facc15; /* Judicial Gold border */
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35);
        }

        .hero-crest-img {
            width: 54px;
            height: 54px;
            object-fit: contain;
        }

        .hero-system-title {
            font-size: 24px;
            font-weight: 900;
            color: #ffffff;
            letter-spacing: 0.8px;
            line-height: 1.2;
        }

        .hero-system-title span {
            color: #facc15; /* Active gold accent */
        }

        .hero-system-sub {
            font-size: 12px;
            font-weight: 700;
            color: #facc15; /* Judicial Gold */
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 4px;
        }

        .hero-system-desc {
            font-size: 11.5px;
            color: #f3e8ff;
            line-height: 1.45;
            margin-top: 8px;
            max-width: 280px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Bottom Row in Hero */
        .hero-bottom-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-right: 28px; /* account for right slant */
        }

        .hero-officer-pill {
            display: flex;
            align-items: center;
            gap: 8px;
            background-color: #38083c;
            border: 1px solid #7c1c82;
            padding: 4px 10px 4px 4px;
            border-radius: 9999px;
        }

        .hero-officer-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background-color: #260529;
            border: 1.5px solid #facc15;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10.5px;
            font-weight: 800;
            color: #facc15;
        }

        .hero-officer-meta {
            line-height: 1.2;
        }

        .hero-officer-name {
            font-size: 11px;
            font-weight: 700;
            color: #ffffff;
        }

        .hero-officer-role {
            font-size: 9px;
            color: #facc15;
        }

        .hero-nav-arrows {
            display: flex;
            gap: 6px;
        }

        .hero-arrow-btn {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background-color: #38083c;
            border: 1px solid #7c1c82;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 11px;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .hero-arrow-btn:hover {
            background-color: #4a0e4e;
            border-color: #facc15;
            color: #facc15;
        }

        /* -------------------------------------------------------------
           RIGHT FORM CONSOLE
           ------------------------------------------------------------- */
        .form-console {
            padding: 24px 32px 20px 16px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background-color: #ffffff;
            border-radius: 0 32px 32px 0;
            min-width: 0;
            box-sizing: border-box;
        }

        /* Top Bar */
        .console-top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .console-logo-link {
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .console-logo-img {
            width: 26px;
            height: 26px;
            object-fit: contain;
        }

        .console-brand-text {
            font-size: 15px;
            font-weight: 900;
            color: #4a0e4e;
            letter-spacing: 0.4px;
        }

        .console-brand-text span {
            color: #d97706;
        }

        .console-ssl-pill {
            font-size: 10.5px;
            font-weight: 600;
            color: #475569;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 3px 9px;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* Greeting: "Hi Officer / Welcome to IDJTS Luzira Portal" */
        .console-greeting {
            text-align: center;
            margin: 6px 0 20px;
        }

        .console-greeting h1 {
            font-size: 27px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.4px;
            line-height: 1.15;
            margin-bottom: 4px;
        }

        .console-greeting p {
            font-size: 12.5px;
            color: #64748b;
            margin: 0;
        }

        /* Form Inputs */
        .form-inputs-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .input-wrap {
            position: relative;
        }

        .input-control {
            width: 100%;
            height: 42px;
            padding: 0 14px;
            font-size: 13.5px;
            color: #0f172a;
            background-color: #ffffff;
            border: 1.5px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
            box-sizing: border-box;
        }

        .input-control:focus {
            border-color: #4a0e4e;
            box-shadow: 0 0 0 3px rgba(74, 14, 78, 0.12);
        }

        .input-control::placeholder {
            color: #94a3b8;
        }

        .toggle-eye-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            display: flex;
            align-items: center;
            padding: 4px;
        }

        .toggle-eye-btn:hover {
            color: #475569;
        }

        .forgot-pass-row {
            text-align: right;
            margin-top: -4px;
            margin-bottom: 4px;
        }

        .forgot-pass-link {
            font-size: 11px;
            color: #d97706; /* Judicial Gold / warm accent */
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
        }

        .forgot-pass-link:hover {
            text-decoration: underline;
        }

        /* Main Solid Login Button (Zero Gradients - Solid Color) */
        .btn-main-login {
            width: 100%;
            height: 42px;
            background-color: #4a0e4e; /* Solid Judiciary Royal Purple */
            color: #ffffff;
            border: none;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 14px;
            transition: background-color 0.15s ease, transform 0.15s ease;
            box-shadow: 0 4px 12px rgba(74, 14, 78, 0.25);
        }

        .btn-main-login:hover {
            background-color: #38083c;
            color: #facc15; /* Active font color in yellow */
            transform: translateY(-1px);
        }

        /* Footer Link */
        .console-footer-text {
            text-align: center;
            font-size: 11px;
            color: #64748b;
            margin-top: 12px;
        }

        .console-footer-text a {
            color: #4a0e4e;
            font-weight: 700;
            text-decoration: none;
        }

        .console-footer-text a:hover {
            text-decoration: underline;
        }

        /* Social / Agency Round Circles at Bottom */
        .agency-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-top: 12px;
        }

        .agency-circle {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background-color: #ffffff;
            border: 1px solid #d1d5db;
            color: #475569;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11.5px;
            text-decoration: none;
            transition: border-color 0.15s ease, color 0.15s ease;
            cursor: pointer;
        }

        .agency-circle:hover {
            border-color: #4a0e4e;
            color: #4a0e4e;
            background-color: #fdf4ff;
        }

        /* -------------------------------------------------------------
           RESPONSIVE MOBILE BREAKPOINT (< 820px)
           Fixed: Smooth scrollable layout, compact mobile header banner,
           and instant visibility of login form & submit button!
           ------------------------------------------------------------- */
        @media (max-width: 820px) {
            body {
                padding: 16px 12px;
                justify-content: flex-start; /* Prevents overflow clip at top */
            }

            .auth-master-card {
                grid-template-columns: 1fr;
                max-width: 440px;
                min-height: auto;
                height: auto;
                border-radius: 24px;
                padding: 8px;
                margin: 10px auto;
                overflow: visible; /* Allows natural scrolling */
            }

            /* Compact Mobile Header (Takes ~90px, not 320px!) */
            .hero-section {
                clip-path: none;
                border-radius: 18px 18px 0 0;
                min-height: auto;
                height: auto;
                padding: 16px 18px;
                flex-direction: column;
                gap: 10px;
            }

            .hero-top-bar {
                margin-bottom: 2px;
            }

            .hero-centerpiece {
                padding-right: 0;
                margin: 0;
                display: flex;
                align-items: center;
                gap: 12px;
                text-align: left;
            }

            .hero-crest-circle {
                width: 44px;
                height: 44px;
                margin: 0;
                flex-shrink: 0;
            }

            .hero-crest-img {
                width: 32px;
                height: 32px;
            }

            .hero-system-title {
                font-size: 18px;
            }

            .hero-system-sub {
                font-size: 10px;
                margin-top: 1px;
            }

            .hero-system-desc {
                display: none; /* Hide verbose paragraph on small screens */
            }

            .hero-bottom-row {
                padding-right: 0;
                margin-top: 4px;
            }

            .hero-officer-pill {
                padding: 3px 8px 3px 3px;
            }

            .hero-officer-avatar {
                width: 22px;
                height: 22px;
                font-size: 9px;
            }

            .hero-officer-name {
                font-size: 10px;
            }

            .hero-officer-role {
                font-size: 8.5px;
            }

            .form-console {
                padding: 20px 18px 16px 18px;
                border-radius: 0 0 18px 18px;
            }

            .console-top-bar {
                display: none; /* Logo is already shown in the compact hero header above */
            }

            .console-greeting {
                margin: 0 0 16px;
            }

            .console-greeting h1 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>

    <!-- SVG Defs for Rounded Trapezoid (Smooth corner radius on top & bottom of slanting line) -->
    <svg width="0" height="0" style="position: absolute; width: 0; height: 0; pointer-events: none;" aria-hidden="true">
        <defs>
            <clipPath id="heroRoundedTrapezoid" clipPathUnits="objectBoundingBox">
                <path d="M 0,0.05 Q 0,0 0.06,0 L 0.94,0 Q 1.0,0 0.99,0.05 L 0.92,0.95 Q 0.91,1.0 0.85,1.0 L 0.06,1.0 Q 0,1.0 0,0.95 Z" />
            </clipPath>
        </defs>
    </svg>

    <!-- Main Centered Floating Card -->
    <div class="auth-master-card">

        <!-- =========================================================
             LEFT HERO SECTION: EXACT TRAPEZOID SHAPE FROM USER DIAGRAM
             Top-right width is wider than bottom-right!
             Solid Judiciary Royal Purple (#4a0e4e) - zero gradients!
             Words in white, active accents in yellow!
             ========================================================= -->
        <div class="hero-section">
            <!-- Top Bar -->
            <div class="hero-top-bar">
                <div class="hero-state-title">
                    <span class="hero-state-dot"></span>
                    <span>The Republic of Uganda</span>
                </div>
                <span class="hero-badge-pill">Art. 23(6) Watchdog</span>
            </div>

            <!-- Centerpiece Branding: IDJTS Luzira -->
            <div class="hero-centerpiece">
                <div class="hero-crest-circle">
                    <img src="{{ asset('images/judiciary-logo.png') }}" alt="Judiciary Emblem" class="hero-crest-img">
                </div>
                <div>
                    <h2 class="hero-system-title">IDJTS <span>LUZIRA</span></h2>
                    <div class="hero-system-sub">IDJTS LUZIRA PRISON</div>
                    <p class="hero-system-desc">
                        Integrated Custodial Tracking & Constitutional Bail Limit Monitoring for Luzira Prison Complex.
                    </p>
                </div>
            </div>

            <!-- Bottom Row: Officer Persona Pill + Carousel Arrows -->
            <div class="hero-bottom-row">
                <div class="hero-officer-pill">
                    <div class="hero-officer-avatar">KM</div>
                    <div class="hero-officer-meta">
                        <div class="hero-officer-name">Mukaga Kevin</div>
                        <div class="hero-officer-role">Prison Administrator</div>
                    </div>
                </div>

                <div class="hero-nav-arrows">
                    <button type="button" class="hero-arrow-btn" onclick="cycleOfficer(-1)" title="Previous role persona">&larr;</button>
                    <button type="button" class="hero-arrow-btn" onclick="cycleOfficer(1)" title="Next role persona">&rarr;</button>
                </div>
            </div>
        </div>

        <!-- =========================================================
             RIGHT: CLEAN WHITE LOGIN CONSOLE
             Direct, scrollable, zero gradients!
             ========================================================= -->
        <div class="form-console">
            <div>
                <!-- Top Bar: Logo on Left, Security Pill on Right -->
                <div class="console-top-bar">
                    <a href="{{ route('login') }}" class="console-logo-link">
                        <img src="{{ asset('images/judiciary-logo.png') }}" alt="Logo" class="console-logo-img">
                        <div class="console-brand-text">IDJTS<span>LUZIRA</span></div>
                    </a>

                    <div class="console-ssl-pill">
                        <span>🇺🇬</span>
                        <span>UG</span>
                        <span>•</span>
                        <span>256-Bit SSL</span>
                    </div>
                </div>

                <!-- Greeting: "Hi Officer / Welcome to IDJTS Luzira Portal" -->
                <div class="console-greeting">
                    <h1>Hi Officer</h1>
                    <p>Welcome to IDJTS Luzira Portal</p>
                </div>

                <!-- Flash Alerts (if any) -->
                @if(session('info'))
                    <div style="background-color: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; padding: 6px 10px; border-radius: 6px; font-size: 11px; margin-bottom: 10px; text-align: center;">
                        {{ session('info') }}
                    </div>
                @endif

                @if($errors->any())
                    <div style="background-color: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 6px 10px; border-radius: 6px; font-size: 11px; margin-bottom: 10px; text-align: center;">
                        {{ $errors->first() }}
                    </div>
                @endif

                <!-- Credentials Form (Direct & Clean - Zero Gradients) -->
                <form action="{{ route('login.post') }}" method="POST" id="mainLoginForm">
                    @csrf
                    <div class="form-inputs-group">
                        <div class="input-wrap">
                            <input type="email" name="email" id="email" class="input-control" placeholder="Email address" value="{{ old('email', 'admin@luzira.go.ug') }}" required autofocus>
                        </div>

                        <div class="input-wrap">
                            <input type="password" name="password" id="password" class="input-control" placeholder="Security password" value="password123" required>
                            <button type="button" class="toggle-eye-btn" onclick="togglePasswordVisibility()" aria-label="Toggle password visibility">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>

                        <div class="forgot-pass-row">
                            <a href="javascript:void(0)" onclick="alert('Demo credentials pre-filled: admin@luzira.go.ug / password123');" class="forgot-pass-link">Forgot password ?</a>
                        </div>
                    </div>

                    <!-- Solid Main Login Button (Zero Gradients) -->
                    <button type="submit" class="btn-main-login">
                        Login
                    </button>
                </form>

                <!-- Footer Link -->
                <div class="console-footer-text">
                    Authorized Personnel Only • <a href="javascript:void(0)" onclick="document.getElementById('email').focus();">Support Desk</a>
                </div>
            </div>

            <!-- Institutional Agency Round Icons at Bottom -->
            <div class="agency-row">
                <span class="agency-circle" title="Judiciary of Uganda">⚖</span>
                <span class="agency-circle" title="Uganda Prisons Service">🏛</span>
                <span class="agency-circle" title="ODPP Directorate of Public Prosecutions">📜</span>
                <span class="agency-circle" title="Legal Aid Services">🛡</span>
            </div>
        </div>

    </div>

    <script>
        function togglePasswordVisibility() {
            const pwd = document.getElementById('password');
            if (pwd.type === 'password') {
                pwd.type = 'text';
            } else {
                pwd.type = 'password';
            }
        }

        const officers = [
            { name: 'Mukaga Kevin', role: 'Prison Administrator', avatar: 'KM', email: 'admin@luzira.go.ug' },
            { name: 'Ainebyoona Mary', role: 'Records Officer', avatar: 'AM', email: 'records@luzira.go.ug' },
            { name: 'Mutesi Susan', role: 'Court Liaison Officer', avatar: 'MS', email: 'escort@luzira.go.ug' },
            { name: 'Byamukama Tom', role: 'Judiciary Registrar', avatar: 'BT', email: 'court@judiciary.go.ug' },
            { name: 'Joseph Kigozi', role: 'Senior State Attorney', avatar: 'JK', email: 'prosecutor@dpp.go.ug' },
            { name: 'Diana Namakula', role: 'Legal Aid Counsel', avatar: 'DN', email: 'defense@legalaid.ug' }
        ];

        let currentIdx = 0;
        function cycleOfficer(direction) {
            currentIdx = (currentIdx + direction + officers.length) % officers.length;
            const o = officers[currentIdx];
            document.querySelector('.hero-officer-name').textContent = o.name;
            document.querySelector('.hero-officer-role').textContent = o.role;
            document.querySelector('.hero-officer-avatar').textContent = o.avatar;
            document.getElementById('email').value = o.email;
        }
    </script>

</body>
</html>
