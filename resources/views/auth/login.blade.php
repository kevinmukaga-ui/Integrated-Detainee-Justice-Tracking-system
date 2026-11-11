<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hi Officer • IDJTS LUZIRA PRISON Portal</title>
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
            padding: 24px 16px;
            /* Atmospheric cinematic cosmic dark backdrop with subtle planetary glow */
            background-color: #0b0612;
            background-image: 
                radial-gradient(circle at 18% 20%, rgba(249, 115, 22, 0.22) 0%, transparent 45%),
                radial-gradient(circle at 85% 80%, rgba(147, 51, 234, 0.25) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, #0e0717 0%, #06030a 100%);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: #0f172a;
            overflow-y: auto;
        }

        /* Ambient cosmic particles */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: 
                radial-gradient(1px 1px at 60px 80px, rgba(255, 255, 255, 0.5), transparent),
                radial-gradient(1.5px 1.5px at 180px 280px, rgba(250, 204, 21, 0.4), transparent),
                radial-gradient(1px 1px at 320px 140px, rgba(255, 255, 255, 0.35), transparent),
                radial-gradient(1.5px 1.5px at 580px 360px, rgba(249, 115, 22, 0.35), transparent),
                radial-gradient(1px 1px at 780px 110px, rgba(255, 255, 255, 0.45), transparent);
            background-size: 520px 520px;
            opacity: 0.65;
            pointer-events: none;
        }

        /* -------------------------------------------------------------
           MAIN FLOATING MASTER CARD (Bounded width, covers that width not a lot)
           ------------------------------------------------------------- */
        .auth-master-card {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 860px;
            height: 540px;
            background: #ffffff;
            border-radius: 36px;
            padding: 10px;
            box-shadow: 
                0 30px 80px -15px rgba(0, 0, 0, 0.75),
                0 0 0 1px rgba(255, 255, 255, 0.14);
            margin: auto;
            overflow: hidden;
            display: flex;
        }

        /* -------------------------------------------------------------
           LEFT HERO PANEL CONTAINER (Asymmetrical Stepped Cut on Right Edge)
           Top right is wider than bottom right!
           ------------------------------------------------------------- */
        .hero-design-container {
            position: relative;
            flex-shrink: 0;
            width: 440px; /* Width of the wider top section */
            height: 100%;
        }

        /* Continuous rich judicial design background shared across top and body */
        .hero-bg-surface {
            background-color: #1e0527;
            background-image: 
                radial-gradient(circle at 95% 15%, rgba(249, 115, 22, 0.35) 0%, transparent 45%),
                radial-gradient(circle at 15% 85%, rgba(147, 51, 234, 0.4) 0%, transparent 50%),
                linear-gradient(150deg, #2c0738 0%, #120317 65%, #1e0527 100%);
        }

        /* 1. Wider Top Strip (x: 0 to 440px, height: 62px) */
        .hero-top-strip {
            position: absolute;
            top: 0;
            left: 0;
            width: 440px;
            height: 62px;
            border-top-left-radius: 26px;
            border-top-right-radius: 22px;
            border-bottom-right-radius: 16px;
            padding: 18px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 3;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.15);
        }

        /* Luminous crescent light overlay */
        .hero-top-strip::before {
            content: '';
            position: absolute;
            top: -40px;
            right: -20px;
            width: 140px;
            height: 140px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(251, 146, 60, 0.3) 0%, transparent 70%);
            pointer-events: none;
        }

        /* 2. Narrower Main Body (x: 0 to 365px, height: calc(100% - 62px)) */
        .hero-main-body {
            position: absolute;
            top: 62px;
            left: 0;
            width: 365px; /* Cut on the right: bottom is narrower than top! */
            height: calc(100% - 62px);
            border-bottom-left-radius: 26px;
            border-bottom-right-radius: 26px;
            padding: 20px 24px 22px 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            z-index: 2;
            box-shadow: 3px 0 15px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }

        /* Atmospheric subtle stars & orbital curve */
        .hero-main-body::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: 
                radial-gradient(1.5px 1.5px at 40px 50px, rgba(250, 204, 21, 0.4), transparent),
                radial-gradient(1px 1px at 120px 180px, rgba(255, 255, 255, 0.5), transparent),
                radial-gradient(2px 2px at 280px 120px, rgba(249, 115, 22, 0.3), transparent),
                radial-gradient(1.5px 1.5px at 200px 320px, rgba(255, 255, 255, 0.4), transparent);
            opacity: 0.8;
            pointer-events: none;
        }

        /* 3. Inverted Rounded Concave Fillet (Transitions the wider top into the narrower body) */
        .hero-cut-fillet {
            position: absolute;
            top: 62px;
            left: 365px;
            width: 20px;
            height: 20px;
            background: transparent;
            border-top-left-radius: 16px;
            box-shadow: -6px -6px 0 0 #1b0423; /* Seamlessly joins the two dark sections */
            z-index: 4;
            pointer-events: none;
        }

        /* Top Bar Text inside Hero */
        .hero-republic-text {
            font-size: 11px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .hero-republic-text::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #facc15;
            box-shadow: 0 0 8px #facc15;
            display: inline-block;
        }

        .hero-watchdog-pill {
            font-size: 10.5px;
            font-weight: 700;
            color: #facc15;
            background: rgba(250, 204, 21, 0.12);
            border: 1px solid rgba(250, 204, 21, 0.38);
            padding: 3px 10px;
            border-radius: 9999px;
            letter-spacing: 0.3px;
        }

        /* Center Artwork Branding (Our System Idea: IDJTS Luzira) */
        .hero-center-branding {
            position: relative;
            z-index: 2;
            text-align: center;
            margin: auto 0;
        }

        .hero-emblem-halo {
            width: 74px;
            height: 74px;
            margin: 0 auto 12px;
            background: #2b0833;
            border: 2px solid #facc15;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 
                0 10px 25px -4px rgba(0, 0, 0, 0.6),
                0 0 25px rgba(250, 204, 21, 0.35);
        }

        .hero-emblem-img {
            width: 52px;
            height: 52px;
            object-fit: contain;
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.4));
        }

        .hero-brand-title {
            font-size: 23px;
            font-weight: 900;
            color: #ffffff;
            letter-spacing: 0.6px;
            line-height: 1.2;
        }

        .hero-brand-title span {
            color: #facc15;
        }

        .hero-brand-subtitle {
            font-size: 11.5px;
            font-weight: 700;
            color: #f3e8ff;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 3px;
        }

        .hero-brand-desc {
            font-size: 11.5px;
            color: rgba(243, 232, 255, 0.82);
            line-height: 1.45;
            margin-top: 8px;
            max-width: 290px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Bottom Floating Officer Pill + Navigation Arrows */
        .hero-bottom-bar {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .hero-officer-pill {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.16);
            padding: 4px 10px 4px 4px;
            border-radius: 9999px;
            backdrop-filter: blur(6px);
        }

        .hero-officer-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #4a0e4e;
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
            font-size: 10.5px;
            font-weight: 700;
            color: #ffffff;
        }

        .hero-officer-role {
            font-size: 9px;
            color: #d8b4fe;
        }

        .hero-nav-arrows {
            display: flex;
            gap: 5px;
        }

        .hero-arrow-btn {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: rgba(0, 0, 0, 0.35);
            border: 1px solid rgba(255, 255, 255, 0.3);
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
           RIGHT FORM CONSOLE (Expands to fill remainder of card)
           ------------------------------------------------------------- */
        .form-console {
            flex: 1;
            padding: 16px 28px 18px 22px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: #ffffff;
            border-radius: 0 36px 36px 0;
            min-width: 0;
        }

        /* Top Row (Aligned right of the wider top tab) */
        .console-top-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 6px;
        }

        .console-brand-logo {
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .console-logo-icon {
            width: 24px;
            height: 24px;
            object-fit: contain;
        }

        .console-brand-title {
            font-size: 14.5px;
            font-weight: 900;
            color: #4a0e4e;
            letter-spacing: 0.4px;
        }

        .console-brand-title span {
            color: #d97706;
        }

        .console-security-pill {
            font-size: 10.5px;
            font-weight: 600;
            color: #475569;
            background: #f8fafc;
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
            margin: 4px 0 16px;
        }

        .console-greeting h1 {
            font-size: 26px;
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

        /* Input Controls */
        .form-fields {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .input-box {
            position: relative;
        }

        .clean-input {
            width: 100%;
            height: 40px;
            padding: 0 14px;
            font-size: 13px;
            color: #0f172a;
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            outline: none;
            transition: all 0.15s ease;
        }

        .clean-input:focus {
            border-color: #4a0e4e;
            box-shadow: 0 0 0 3px rgba(74, 14, 78, 0.12);
        }

        .clean-input::placeholder {
            color: #94a3b8;
        }

        .eye-toggle {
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

        .eye-toggle:hover {
            color: #475569;
        }

        .forgot-pass {
            text-align: right;
            margin-top: -2px;
            margin-bottom: 2px;
        }

        .forgot-pass a {
            font-size: 11px;
            color: #ea580c; /* Warm orange accent matching reference */
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
        }

        .forgot-pass a:hover {
            text-decoration: underline;
        }

        /* Divider: "— or —" */
        .divider {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 6px 0;
            position: relative;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e2e8f0;
        }

        .divider span {
            padding: 0 10px;
            font-size: 11px;
            color: #94a3b8;
        }

        /* Blue "Login with Institutional ID (Google / ECCMIS)" Button */
        .btn-google {
            width: 100%;
            height: 40px;
            background: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.15s ease;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.25);
        }

        .btn-google:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.35);
        }

        .btn-google svg {
            width: 15px;
            height: 15px;
        }

        /* Red / Coral Solid "Login" Button */
        .btn-login {
            width: 100%;
            height: 40px;
            background: #f95738; /* Vibrant coral-orange like the reference */
            color: #ffffff;
            border: none;
            border-radius: 20px;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 10px;
            transition: all 0.15s ease;
            box-shadow: 0 4px 12px rgba(249, 87, 56, 0.3);
        }

        .btn-login:hover {
            background: #e54627;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(249, 87, 56, 0.4);
        }

        /* Footer Link: "Don't have an account? Sign Up" */
        .signup-text {
            text-align: center;
            font-size: 11px;
            color: #64748b;
            margin-top: 8px;
        }

        .signup-text a {
            color: #f95738;
            font-weight: 700;
            text-decoration: none;
        }

        .signup-text a:hover {
            text-decoration: underline;
        }

        /* Social / Agency Circles at Bottom */
        .social-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-top: 10px;
        }

        .social-btn {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: #ffffff;
            border: 1px solid #d1d5db;
            color: #475569;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            text-decoration: none;
            transition: all 0.15s ease;
            cursor: pointer;
        }

        .social-btn:hover {
            border-color: #0f172a;
            color: #0f172a;
            transform: translateY(-1px);
        }

        /* Responsive Breakpoint */
        @media (max-width: 820px) {
            body {
                padding: 12px 8px;
            }

            .auth-master-card {
                flex-direction: column;
                max-width: 420px;
                height: auto;
                border-radius: 24px;
            }

            .hero-design-container {
                width: 100%;
                height: 280px;
            }

            .hero-top-strip {
                width: 100%;
            }

            .hero-main-body {
                width: 100%;
            }

            .hero-cut-fillet {
                display: none;
            }

            .form-console {
                padding: 24px 20px;
                border-radius: 0 0 24px 24px;
            }
        }
    </style>
</head>
<body>

    <!-- Main Centered Floating Card -->
    <div class="auth-master-card">

        <!-- =========================================================
             LEFT: HERO DESIGN CONTAINER (With Asymmetrical Cut on Right Edge)
             Top right is wider than bottom right!
             ========================================================= -->
        <div class="hero-design-container">
            <!-- 1. Wider Top Strip (x: 0 to 440px) -->
            <div class="hero-top-strip hero-bg-surface">
                <span class="hero-republic-text">Republic of Uganda</span>
                <span class="hero-watchdog-pill">Art. 23(6) Watchdog</span>
            </div>

            <!-- Inverted Concave Fillet joining wider top with narrower body -->
            <div class="hero-cut-fillet"></div>

            <!-- 2. Narrower Main Body (x: 0 to 365px) -->
            <div class="hero-main-body hero-bg-surface">
                <!-- Centerpiece Artwork: IDJTS Luzira Prison -->
                <div class="hero-center-branding">
                    <div class="hero-emblem-halo">
                        <img src="{{ asset('images/judiciary-logo.png') }}" alt="Judiciary Emblem" class="hero-emblem-img">
                    </div>
                    <h2 class="hero-brand-title">IDJTS <span>LUZIRA</span></h2>
                    <div class="hero-brand-subtitle">IDJTS LUZIRA PRISON</div>
                    <p class="hero-brand-desc">
                        Integrated Detainee Justice Tracking • Constitutional Remand Limits & Inter-Agency Coordination.
                    </p>
                </div>

                <!-- Bottom Floating Officer Bar -->
                <div class="hero-bottom-bar">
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
        </div>

        <!-- =========================================================
             RIGHT: CLEAN WHITE LOGIN CONSOLE
             ========================================================= -->
        <div class="form-console">
            <div>
                <!-- Top Brand Header: Logo on Left, Security Tag on Right -->
                <div class="console-top-row">
                    <a href="{{ route('login') }}" class="console-brand-logo">
                        <img src="{{ asset('images/judiciary-logo.png') }}" alt="Logo" class="console-logo-icon">
                        <div class="console-brand-title">IDJTS<span>LUZIRA</span></div>
                    </a>

                    <div class="console-security-pill">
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
                    <div style="background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; padding: 6px 10px; border-radius: 6px; font-size: 11px; margin-bottom: 8px; text-align: center;">
                        {{ session('info') }}
                    </div>
                @endif

                @if($errors->any())
                    <div style="background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 6px 10px; border-radius: 6px; font-size: 11px; margin-bottom: 8px; text-align: center;">
                        {{ $errors->first() }}
                    </div>
                @endif

                <!-- Credentials Form -->
                <form action="{{ route('login.post') }}" method="POST" id="mainLoginForm">
                    @csrf
                    <div class="form-fields">
                        <div class="input-box">
                            <input type="email" name="email" id="email" class="clean-input" placeholder="Email" value="{{ old('email', 'admin@luzira.go.ug') }}" required autofocus>
                        </div>

                        <div class="input-box">
                            <input type="password" name="password" id="password" class="clean-input" placeholder="Password" value="password123" required>
                            <button type="button" class="eye-toggle" onclick="togglePasswordVisibility()" aria-label="Toggle password visibility">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>

                        <div class="forgot-pass">
                            <a href="javascript:void(0)" onclick="alert('Demo evaluation credentials pre-filled: admin@luzira.go.ug / password123');">Forgot password ?</a>
                        </div>
                    </div>

                    <!-- Divider: "— or —" -->
                    <div class="divider">
                        <span>or</span>
                    </div>

                    <!-- Blue "Login with Google / Institutional ID" Button -->
                    <button type="submit" class="btn-google">
                        <svg viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                        </svg>
                        <span>Login with Google</span>
                    </button>

                    <!-- Red / Coral Solid "Login" Button -->
                    <button type="submit" class="btn-login">
                        Login
                    </button>
                </form>

                <!-- Footer Link: "Don't have an account? Sign Up" -->
                <div class="signup-text">
                    Don't have an account? <a href="javascript:void(0)" onclick="document.getElementById('email').focus();">Sign Up</a>
                </div>
            </div>

            <!-- Institutional Agency Round Icons at Bottom (Matching Reference Layout) -->
            <div class="social-row">
                <span class="social-btn" title="Judiciary of Uganda">⚖</span>
                <span class="social-btn" title="Uganda Prisons Service">🏛</span>
                <span class="social-btn" title="ODPP Directorate of Public Prosecutions">📜</span>
                <span class="social-btn" title="Legal Aid Services">🛡</span>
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
