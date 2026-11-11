<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personnel Authentication - IDJTS Luzira Prison</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon.png') }}?v={{ file_exists(public_path('images/favicon.png')) ? filemtime(public_path('images/favicon.png')) : 1 }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v={{ file_exists(public_path('favicon.ico')) ? filemtime(public_path('favicon.ico')) : 1 }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ file_exists(public_path('css/app.css')) ? filemtime(public_path('css/app.css')) : 1 }}">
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
            padding: 24px 20px;
            background-color: #0d0311;
            background-image: 
                radial-gradient(circle at 10% 15%, rgba(88, 28, 135, 0.45) 0%, transparent 45%),
                radial-gradient(circle at 90% 85%, rgba(74, 14, 78, 0.55) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(20, 5, 26, 0.95) 0%, #0a010d 100%);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: #1e293b;
            line-height: 1.5;
            overflow-y: auto;
        }

        /* Centered Floating Master Card */
        .login-master-frame {
            width: 100%;
            max-width: 980px;
            min-height: 580px;
            background: #ffffff;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 
                0 30px 80px -20px rgba(0, 0, 0, 0.75),
                0 0 0 1px rgba(250, 204, 21, 0.25),
                0 0 40px rgba(88, 28, 135, 0.2);
            display: grid;
            grid-template-columns: 1fr 1.12fr;
            margin: auto;
        }

        /* -------------------------------------------------------------
           LEFT COLUMN: Atmospheric Artistic Hero Canvas (Dribbble/UISocial Style)
           ------------------------------------------------------------- */
        .hero-canvas {
            position: relative;
            background-color: #2b0830;
            background-image: 
                radial-gradient(circle at 80% 20%, rgba(250, 204, 21, 0.2) 0%, transparent 40%),
                radial-gradient(circle at 20% 80%, rgba(147, 51, 234, 0.35) 0%, transparent 50%),
                linear-gradient(145deg, #3d0b40 0%, #1c0420 100%);
            padding: 32px 30px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }

        /* Artistic Background Geometry */
        .hero-canvas::before {
            content: '';
            position: absolute;
            inset: -40px;
            background-image: 
                radial-gradient(2px 2px at 20px 30px, rgba(250, 204, 21, 0.4), transparent),
                radial-gradient(2px 2px at 40px 70px, rgba(255, 255, 255, 0.3), transparent),
                radial-gradient(1.5px 1.5px at 90px 40px, rgba(250, 204, 21, 0.5), transparent),
                radial-gradient(2px 2px at 160px 120px, rgba(255, 255, 255, 0.25), transparent);
            background-size: 200px 200px;
            opacity: 0.7;
            pointer-events: none;
        }

        /* Floating Top Navigation Pills (Like Reference) */
        .hero-top-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            z-index: 2;
        }

        .hero-scope-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(0, 0, 0, 0.35);
            border: 1px solid rgba(250, 204, 21, 0.35);
            padding: 5px 12px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 700;
            color: #facc15;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .hero-node-tag {
            font-size: 10px;
            color: rgba(255, 255, 255, 0.75);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 4px 10px;
            border-radius: 9999px;
            font-weight: 600;
            letter-spacing: 0.4px;
        }

        /* Center Artwork Branding */
        .hero-center-art {
            position: relative;
            z-index: 2;
            text-align: center;
            margin: auto 0;
            padding: 20px 0;
        }

        .hero-logo-halo {
            width: 90px;
            height: 90px;
            margin: 0 auto 18px;
            background: rgba(255, 255, 255, 0.08);
            border: 1.5px solid rgba(250, 204, 21, 0.45);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 
                0 15px 35px -5px rgba(0, 0, 0, 0.6),
                0 0 25px rgba(250, 204, 21, 0.2);
            backdrop-filter: blur(8px);
        }

        .hero-logo-img {
            width: 64px;
            height: 64px;
            object-fit: contain;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.4));
        }

        .hero-center-art h1 {
            font-size: 21px;
            font-weight: 900;
            color: #ffffff;
            letter-spacing: 0.8px;
            line-height: 1.2;
            margin-bottom: 6px;
        }

        .hero-center-art h2 {
            font-size: 12px;
            font-weight: 700;
            color: #facc15;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            margin-bottom: 12px;
        }

        .hero-art-desc {
            font-size: 12px;
            color: #f3e8ff;
            line-height: 1.5;
            max-width: 320px;
            margin: 0 auto;
            opacity: 0.9;
        }

        /* Floating Bottom Avatar Card (Like Andrew.ui Reference) */
        .hero-bottom-floating-card {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(0, 0, 0, 0.35);
            border: 1px solid rgba(255, 255, 255, 0.12);
            padding: 10px 14px;
            border-radius: 14px;
            backdrop-filter: blur(10px);
        }

        .floating-actor-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .floating-actor-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #4a0e4e;
            border: 1.5px solid #facc15;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 800;
            color: #facc15;
        }

        .floating-actor-text {
            line-height: 1.2;
        }

        .floating-actor-text strong {
            display: block;
            font-size: 12px;
            color: #ffffff;
            font-weight: 700;
        }

        .floating-actor-text span {
            font-size: 10px;
            color: #d8b4fe;
        }

        .floating-status-pill {
            font-size: 9.5px;
            font-weight: 700;
            color: #10b981;
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.35);
            padding: 3px 8px;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .floating-status-pill::before {
            content: '';
            width: 5px;
            height: 5px;
            background: #10b981;
            border-radius: 50%;
            display: inline-block;
        }

        /* -------------------------------------------------------------
           RIGHT COLUMN: Ultra-Clean Minimalist Login Console
           ------------------------------------------------------------- */
        .login-console {
            padding: 40px 44px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: #ffffff;
        }

        .console-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .console-brand-wordmark {
            font-size: 14px;
            font-weight: 900;
            color: #4a0e4e;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .console-lang-pill {
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 4px 10px;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .console-welcome-area {
            margin-bottom: 22px;
        }

        .console-welcome-area h3 {
            font-size: 26px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.4px;
            line-height: 1.2;
        }

        .console-welcome-area p {
            font-size: 13px;
            color: #64748b;
            margin-top: 4px;
        }

        /* Form Inputs */
        .minimal-form {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .minimal-form-group label {
            display: block;
            font-size: 11.5px;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }

        .minimal-input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .minimal-input-wrap svg {
            position: absolute;
            left: 13px;
            width: 17px;
            height: 17px;
            color: #94a3b8;
            pointer-events: none;
        }

        .minimal-input-wrap input {
            width: 100%;
            padding: 11px 14px 11px 39px;
            font-size: 13.5px;
            color: #0f172a;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            outline: none;
            transition: all 0.15s ease;
        }

        .minimal-input-wrap input:focus {
            background: #ffffff;
            border-color: #4a0e4e;
            box-shadow: 0 0 0 3px rgba(74, 14, 78, 0.12);
        }

        .form-supplement-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            margin-top: -2px;
            margin-bottom: 4px;
        }

        .form-remember {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #475569;
            cursor: pointer;
            user-select: none;
        }

        .form-remember input[type="checkbox"] {
            accent-color: #4a0e4e;
            width: 15px;
            height: 15px;
        }

        .data-privacy-link {
            color: #64748b;
            font-size: 11px;
        }

        .btn-modern-login {
            width: 100%;
            padding: 12px;
            background: #4a0e4e;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(74, 14, 78, 0.28);
            transition: all 0.15s ease;
        }

        .btn-modern-login:hover {
            background: #380a3c;
            box-shadow: 0 6px 18px rgba(74, 14, 78, 0.38);
            transform: translateY(-1px);
        }

        .btn-modern-login svg {
            width: 16px;
            height: 16px;
            color: #facc15;
            transition: transform 0.15s ease;
        }

        .btn-modern-login:hover svg {
            transform: translateX(3px);
        }

        /* -------------------------------------------------------------
           ELEGANT FAST EVALUATION DOCK (Sleek, Compact, Non-Overflowing)
           ------------------------------------------------------------- */
        .fast-eval-dock {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #f1f5f9;
        }

        .eval-dock-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
        }

        .eval-dock-title span:last-child {
            font-size: 10px;
            color: #94a3b8;
            font-weight: 600;
            text-transform: none;
        }

        /* 1-Click Persona Bar */
        .persona-quick-bar {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .persona-select-control {
            flex: 1;
            padding: 8px 10px;
            font-size: 12px;
            font-weight: 600;
            color: #0f172a;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            outline: none;
            cursor: pointer;
            transition: border-color 0.15s ease;
        }

        .persona-select-control:focus {
            border-color: #4a0e4e;
            background: #ffffff;
        }

        .btn-quick-launch {
            padding: 8px 14px;
            background: #facc15;
            color: #4a0e4e;
            border: 1px solid #eab308;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.15s ease;
        }

        .btn-quick-launch:hover {
            background: #eab308;
            transform: translateY(-1px);
        }

        /* 4 Fast Institutional Pill Buttons */
        .agency-pill-bar {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 6px;
            margin-top: 8px;
        }

        .agency-pill-btn {
            padding: 6px 4px;
            font-size: 10px;
            font-weight: 700;
            text-align: center;
            border-radius: 6px;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.15s ease;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .agency-pill-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.08);
        }

        .pill-prisons {
            background: #fdf2f2;
            color: #800020;
            border-color: #fecaca;
        }

        .pill-judiciary {
            background: #faf5ff;
            color: #4a0e4e;
            border-color: #e9d5ff;
        }

        .pill-odpp {
            background: #fef2f2;
            color: #b91c1c;
            border-color: #fee2e2;
        }

        .pill-legalaid {
            background: #f0fdf4;
            color: #166534;
            border-color: #bbf7d0;
        }

        /* Minimal Alerts */
        .modern-alert {
            padding: 9px 12px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .modern-alert-danger {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        .modern-alert-info {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        /* Responsive Breakpoints */
        @media (max-width: 860px) {
            body {
                padding: 16px 10px;
            }

            .login-master-frame {
                grid-template-columns: 1fr;
                max-width: 480px;
                min-height: auto;
                border-radius: 20px;
            }

            .hero-canvas {
                padding: 24px 20px;
            }

            .hero-center-art {
                padding: 10px 0;
            }

            .hero-logo-halo {
                width: 72px;
                height: 72px;
                margin-bottom: 12px;
            }

            .hero-logo-img {
                width: 50px;
                height: 50px;
            }

            .hero-center-art h1 {
                font-size: 18px;
            }

            .login-console {
                padding: 28px 22px;
            }

            .agency-pill-bar {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>

    <div class="login-master-frame">
        <!-- -------------------------------------------------------------
             LEFT COLUMN: Atmospheric Artistic Hero Canvas (Dribbble/UISocial Style)
             ------------------------------------------------------------- -->
        <div class="hero-canvas">
            <div class="hero-top-row">
                <div class="hero-scope-pill">
                    <span>The Republic of Uganda</span>
                </div>
                <div class="hero-node-tag">Art. 23(6) Watchdog</div>
            </div>

            <div class="hero-center-art">
                <div class="hero-logo-halo">
                    <img src="{{ asset('images/judiciary-logo.png') }}" alt="Judiciary of Uganda" class="hero-logo-img">
                </div>
                <h1>IDJTS LUZIRA PRISON</h1>
                <h2>The Judiciary & Uganda Prisons</h2>
                <p class="hero-art-desc">
                    Integrated Detainee Justice Tracking System enforcing constitutional pre-trial detention limits across Uganda's justice chain.
                </p>
            </div>

            <div class="hero-bottom-floating-card">
                <div class="floating-actor-left">
                    <div class="floating-actor-avatar">UG</div>
                    <div class="floating-actor-text">
                        <strong>Luzira Complex Pilot Node</strong>
                        <span>Judiciary (ECCMIS) • Prisons • ODPP</span>
                    </div>
                </div>
                <span class="floating-status-pill">Active</span>
            </div>
        </div>

        <!-- -------------------------------------------------------------
             RIGHT COLUMN: Ultra-Clean Modern Login Console
             ------------------------------------------------------------- -->
        <div class="login-console">
            <div>
                <div class="console-header-row">
                    <span class="console-brand-wordmark">THE JUDICIARY</span>
                    <span class="console-lang-pill">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                        256-Bit SSL
                    </span>
                </div>

                <div class="console-welcome-area">
                    <h3>Welcome Back</h3>
                    <p>Sign in with institutional credentials or select an evaluation role</p>
                </div>

                <!-- Flash Alerts -->
                @if(session('info'))
                    <div class="modern-alert modern-alert-info">
                        <span>ℹ {{ session('info') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="modern-alert modern-alert-danger">
                        <span>✕ {{ $errors->first() }}</span>
                    </div>
                @endif

                <!-- Minimalist Credentials Form -->
                <form action="{{ route('login.post') }}" method="POST" class="minimal-form">
                    @csrf
                    <div class="minimal-form-group">
                        <label for="email">Institutional Email Address</label>
                        <div class="minimal-input-wrap">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <input type="email" name="email" id="email" value="{{ old('email', 'admin@luzira.go.ug') }}" required autofocus placeholder="officer@luzira.go.ug">
                        </div>
                    </div>

                    <div class="minimal-form-group">
                        <label for="password">Security Password</label>
                        <div class="minimal-input-wrap">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            <input type="password" name="password" id="password" value="password123" required placeholder="••••••••••••">
                        </div>
                    </div>

                    <div class="form-supplement-row">
                        <label class="form-remember">
                            <input type="checkbox" name="remember" value="1" checked>
                            <span>Remember workstation</span>
                        </label>
                        <span class="data-privacy-link">Data Protection Act 2019</span>
                    </div>

                    <button type="submit" class="btn-modern-login">
                        <span>Authorize & Sign In</span>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </button>
                </form>
            </div>

            <!-- -------------------------------------------------------------
                 ELEGANT FAST EVALUATION DOCK (Sleek, Compact, Non-Overflowing)
                 ------------------------------------------------------------- -->
            <div class="fast-eval-dock">
                <div class="eval-dock-title">
                    <span>Project Defense Quick Login</span>
                    <span>1-Click Persona Access</span>
                </div>

                <form action="{{ route('quick.login') }}" method="POST" class="persona-quick-bar">
                    @csrf
                    <select name="user_id" class="persona-select-control" aria-label="Select evaluation role">
                        @foreach($demoUsers as $user)
                            <option value="{{ $user->id }}" {{ $user->role === 'admin' ? 'selected' : '' }}>
                                {{ $user->name }} — {{ $user->role_label }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn-quick-launch">Sign In</button>
                </form>

                <!-- 4 Quick Institutional Direct Pills -->
                <div class="agency-pill-bar">
                    @php
                        $userAdmin = $demoUsers->firstWhere('role', 'admin');
                        $userJudiciary = $demoUsers->firstWhere('role', 'court_registry');
                        $userOdpp = $demoUsers->firstWhere('role', 'state_attorney');
                        $userLegalAid = $demoUsers->firstWhere('role', 'legal_aid');
                    @endphp

                    @if($userAdmin)
                        <form action="{{ route('quick.login') }}" method="POST" style="margin: 0;">
                            @csrf
                            <input type="hidden" name="user_id" value="{{ $userAdmin->id }}">
                            <button type="submit" class="agency-pill-btn pill-prisons" title="Login as Prison Admin (Kevin)">
                                🟣 Prisons Admin
                            </button>
                        </form>
                    @endif

                    @if($userJudiciary)
                        <form action="{{ route('quick.login') }}" method="POST" style="margin: 0;">
                            @csrf
                            <input type="hidden" name="user_id" value="{{ $userJudiciary->id }}">
                            <button type="submit" class="agency-pill-btn pill-judiciary" title="Login as Court Registry (Tom)">
                                🟡 Judiciary
                            </button>
                        </form>
                    @endif

                    @if($userOdpp)
                        <form action="{{ route('quick.login') }}" method="POST" style="margin: 0;">
                            @csrf
                            <input type="hidden" name="user_id" value="{{ $userOdpp->id }}">
                            <button type="submit" class="agency-pill-btn pill-odpp" title="Login as State Attorney (Joseph)">
                                🔴 ODPP
                            </button>
                        </form>
                    @endif

                    @if($userLegalAid)
                        <form action="{{ route('quick.login') }}" method="POST" style="margin: 0;">
                            @csrf
                            <input type="hidden" name="user_id" value="{{ $userLegalAid->id }}">
                            <button type="submit" class="agency-pill-btn pill-legalaid" title="Login as Defense Counsel (Diana)">
                                🟢 Legal Aid
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

</body>
</html>
