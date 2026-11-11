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

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            background-color: #120317;
            background-image: 
                radial-gradient(circle at 15% 20%, rgba(88, 28, 135, 0.45) 0%, transparent 45%),
                radial-gradient(circle at 85% 80%, rgba(74, 14, 78, 0.5) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(15, 23, 42, 0.95) 0%, #0d0211 100%);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: #1e293b;
            line-height: 1.5;
        }

        .login-portal-wrapper {
            width: 100%;
            max-width: 1080px;
            margin: auto;
        }

        /* Split-Portal Dual-Card Frame */
        .login-portal-frame {
            display: grid;
            grid-template-columns: 1fr 1.25fr;
            background: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 
                0 25px 60px -15px rgba(0, 0, 0, 0.7),
                0 0 0 1px rgba(250, 204, 21, 0.25),
                0 0 35px rgba(88, 28, 135, 0.25);
        }

        /* -------------------------------------------------------------
           LEFT COLUMN: Executive Government Showcase Panel
           ------------------------------------------------------------- */
        .portal-showcase {
            background-color: #4a0e4e;
            background-image: 
                linear-gradient(180deg, rgba(74, 14, 78, 0.95) 0%, rgba(45, 8, 48, 0.98) 100%);
            color: #ffffff;
            padding: 44px 36px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            border-right: 1px solid rgba(250, 204, 21, 0.2);
        }

        .showcase-republic-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(250, 204, 21, 0.35);
            padding: 5px 12px;
            border-radius: 9999px;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 1.2px;
            color: #facc15;
            text-transform: uppercase;
            align-self: flex-start;
        }

        .ug-flag-dots {
            display: flex;
            gap: 3px;
        }
        .ug-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
        }
        .ug-dot.black { background: #000000; border: 1px solid rgba(255,255,255,0.3); }
        .ug-dot.yellow { background: #facc15; }
        .ug-dot.red { background: #dc2626; }

        .showcase-header {
            margin-top: 24px;
        }

        .showcase-logo-wrap {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 16px;
        }

        .showcase-logo-img {
            width: 68px;
            height: 68px;
            object-fit: contain;
            filter: drop-shadow(0 4px 10px rgba(0, 0, 0, 0.5));
            background: rgba(255, 255, 255, 0.06);
            border-radius: 16px;
            padding: 6px;
            border: 1px solid rgba(250, 204, 21, 0.3);
        }

        .showcase-titles h1 {
            font-size: 20px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: 0.5px;
            line-height: 1.2;
        }

        .showcase-titles h2 {
            font-size: 12.5px;
            font-weight: 600;
            color: #facc15;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-top: 2px;
        }

        .showcase-pilot-tag {
            display: inline-block;
            background: rgba(250, 204, 21, 0.15);
            color: #fde047;
            border: 1px solid rgba(250, 204, 21, 0.4);
            font-size: 11px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 6px;
            margin-top: 8px;
            letter-spacing: 0.3px;
        }

        /* Pillars List */
        .showcase-pillars {
            margin: 28px 0;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .pillar-card {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 12px 14px;
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .pillar-card:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(250, 204, 21, 0.4);
        }

        .pillar-icon {
            font-size: 20px;
            line-height: 1;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .pillar-info strong {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: #facc15;
            margin-bottom: 2px;
        }

        .pillar-info p {
            font-size: 11.5px;
            color: #e9d5ff;
            line-height: 1.4;
        }

        .showcase-footer {
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            font-size: 11px;
            color: #d8b4fe;
            line-height: 1.4;
        }

        .showcase-footer strong {
            color: #ffffff;
            display: block;
            margin-bottom: 2px;
        }

        /* -------------------------------------------------------------
           RIGHT COLUMN: Secure Access & Role Selection Console
           ------------------------------------------------------------- */
        .portal-console {
            background: #ffffff;
            padding: 40px 38px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .console-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
            padding-bottom: 14px;
            border-bottom: 1px solid #e2e8f0;
        }

        .console-headings h3 {
            font-size: 17px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }

        .console-headings p {
            font-size: 12px;
            color: #64748b;
            margin-top: 2px;
        }

        .secure-node-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f0fdf4;
            color: #15803d;
            border: 1px solid #bbf7d0;
            padding: 4px 10px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .secure-node-badge::before {
            content: '';
            width: 7px;
            height: 7px;
            background: #16a34a;
            border-radius: 50%;
            display: inline-block;
            box-shadow: 0 0 5px #16a34a;
        }

        /* Form Controls */
        .login-form-group {
            margin-bottom: 16px;
        }

        .login-form-group label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .input-with-icon {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-with-icon svg {
            position: absolute;
            left: 12px;
            width: 17px;
            height: 17px;
            color: #94a3b8;
            pointer-events: none;
        }

        .input-with-icon input {
            width: 100%;
            padding: 10px 14px 10px 38px;
            font-size: 13.5px;
            border: 1.5px solid #cbd5e1;
            border-radius: 8px;
            color: #0f172a;
            background: #f8fafc;
            transition: all 0.15s ease;
            outline: none;
        }

        .input-with-icon input:focus {
            border-color: #581c87;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(88, 28, 135, 0.15);
        }

        .form-options-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
            font-size: 12px;
        }

        .remember-workstation {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #475569;
            cursor: pointer;
            user-select: none;
        }

        .remember-workstation input[type="checkbox"] {
            accent-color: #4a0e4e;
            width: 15px;
            height: 15px;
        }

        .compliance-tag {
            color: #64748b;
            font-size: 11px;
            font-weight: 500;
        }

        .btn-submit-login {
            width: 100%;
            padding: 12px;
            background: #4a0e4e;
            color: #facc15;
            border: 1px solid #340938;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.3px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(74, 14, 78, 0.25);
            transition: all 0.15s ease;
        }

        .btn-submit-login:hover {
            background: #380a3c;
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(74, 14, 78, 0.35);
            transform: translateY(-1px);
        }

        .btn-submit-login svg {
            width: 16px;
            height: 16px;
            transition: transform 0.15s ease;
        }

        .btn-submit-login:hover svg {
            transform: translateX(3px);
        }

        /* -------------------------------------------------------------
           PROJECT DEFENSE INTERACTIVE PERSONA CARDS
           ------------------------------------------------------------- */
        .evaluation-dock {
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px dashed #cbd5e1;
        }

        .dock-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .dock-header strong {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #475569;
        }

        .dock-header span {
            font-size: 10.5px;
            color: #94a3b8;
        }

        .personas-catalog {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 7px;
        }

        .persona-quick-card {
            width: 100%;
            text-align: left;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 7px;
            padding: 7px 10px;
            cursor: pointer;
            transition: all 0.15s ease;
            display: flex;
            flex-direction: column;
            gap: 1px;
        }

        .persona-quick-card:hover {
            background: #ffffff;
            border-color: #cbd5e1;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
            transform: translateY(-1px);
        }

        .persona-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 4px;
        }

        .persona-card-name {
            font-size: 11.5px;
            font-weight: 700;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .persona-agency-pill {
            font-size: 9px;
            font-weight: 800;
            padding: 1px 5px;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            flex-shrink: 0;
        }

        .persona-card-role {
            font-size: 10px;
            color: #64748b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Agency Theme Accents */
        .agency-prisons {
            border-left: 3px solid #800020 !important;
        }
        .agency-prisons .persona-agency-pill {
            background: #fee2e2;
            color: #991b1b;
        }

        .agency-judiciary {
            border-left: 3px solid #4a0e4e !important;
        }
        .agency-judiciary .persona-agency-pill {
            background: #f3e8ff;
            color: #581c87;
        }

        .agency-odpp {
            border-left: 3px solid #b91c1c !important;
        }
        .agency-odpp .persona-agency-pill {
            background: #fef2f2;
            color: #991b1b;
        }

        .agency-legalaid {
            border-left: 3px solid #059669 !important;
        }
        .agency-legalaid .persona-agency-pill {
            background: #dcfce7;
            color: #166534;
        }

        .agency-it {
            border-left: 3px solid #2563eb !important;
        }
        .agency-it .persona-agency-pill {
            background: #dbeafe;
            color: #1e40af;
        }

        /* Alerts */
        .login-alert {
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 12.5px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .login-alert-danger {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }
        .login-alert-info {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        /* Responsive Breakpoints */
        @media (max-width: 900px) {
            .login-portal-frame {
                grid-template-columns: 1fr;
                max-width: 540px;
                margin: auto;
            }

            .portal-showcase {
                padding: 32px 24px;
                border-right: none;
                border-bottom: 1px solid rgba(250, 204, 21, 0.2);
            }

            .showcase-pillars {
                display: none; /* Hide lengthy feature cards on mobile for quick sign-in */
            }

            .portal-console {
                padding: 32px 24px;
            }

            .personas-catalog {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <div class="login-portal-wrapper">
        <div class="login-portal-frame">
            <!-- -------------------------------------------------------------
                 LEFT COLUMN: Executive Government Showcase Panel
                 ------------------------------------------------------------- -->
            <div class="portal-showcase">
                <div>
                    <div class="showcase-republic-badge">
                        <div class="ug-flag-dots">
                            <span class="ug-dot black"></span>
                            <span class="ug-dot yellow"></span>
                            <span class="ug-dot red"></span>
                        </div>
                        <span>The Republic of Uganda</span>
                    </div>

                    <div class="showcase-header">
                        <div class="showcase-logo-wrap">
                            <img src="{{ asset('images/judiciary-logo.png') }}" alt="Judiciary of Uganda" class="showcase-logo-img">
                            <div class="showcase-titles">
                                <h1>IDJTS LUZIRA PRISON</h1>
                                <h2>The Judiciary & Uganda Prisons</h2>
                            </div>
                        </div>
                        <span class="showcase-pilot-tag">
                            ⚖️ Integrated Detainee Justice Tracking System (Luzira Pilot)
                        </span>
                    </div>

                    <!-- 3 Core Enterprise Legal Pillars -->
                    <div class="showcase-pillars">
                        <div class="pillar-card">
                            <div class="pillar-icon">⚖️</div>
                            <div class="pillar-info">
                                <strong>Article 23(6) Constitutional Watchdog</strong>
                                <p>Automated pre-trial detention countdowns enforcing statutory bail entitlement (60 days non-capital / 180 days capital).</p>
                            </div>
                        </div>

                        <div class="pillar-card">
                            <div class="pillar-icon">🔗</div>
                            <div class="pillar-info">
                                <strong>Inter-Agency Justice Bus</strong>
                                <p>Real-time interoperability bridging Judiciary (ECCMIS), Prisons (PMIS), and Prosecution (PROCAMIS).</p>
                            </div>
                        </div>

                        <div class="pillar-card">
                            <div class="pillar-icon">🛡️</div>
                            <div class="pillar-info">
                                <strong>Tamper-Evident Custody Chain</strong>
                                <p>Authenticated digital release warrants, court production manifests, and immutable security audit logs.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="showcase-footer">
                    <strong>Makerere University Business School (MUBS 2026)</strong>
                    <span>Faculty of Computing & Informatics • Bachelor of Business Computing</span>
                </div>
            </div>

            <!-- -------------------------------------------------------------
                 RIGHT COLUMN: Secure Access & Role Selection Console
                 ------------------------------------------------------------- -->
            <div class="portal-console">
                <div>
                    <div class="console-topbar">
                        <div class="console-headings">
                            <h3>Personnel Authentication</h3>
                            <p>Enter institutional credentials or choose an evaluation role</p>
                        </div>
                        <span class="secure-node-badge">256-Bit SSL</span>
                    </div>

                    <!-- Alerts -->
                    @if(session('info'))
                        <div class="login-alert login-alert-info">
                            <span>ℹ {{ session('info') }}</span>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="login-alert login-alert-danger">
                            <span>✕ {{ $errors->first() }}</span>
                        </div>
                    @endif

                    <!-- Standard Secure Credentials Form -->
                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf
                        <div class="login-form-group">
                            <label for="email">Institutional Email Address</label>
                            <div class="input-with-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <input type="email" name="email" id="email" value="{{ old('email', 'admin@luzira.go.ug') }}" required autofocus placeholder="officer@luzira.go.ug">
                            </div>
                        </div>

                        <div class="login-form-group">
                            <label for="password">Security Password</label>
                            <div class="input-with-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                                <input type="password" name="password" id="password" value="password123" required placeholder="••••••••••••">
                            </div>
                        </div>

                        <div class="form-options-row">
                            <label class="remember-workstation">
                                <input type="checkbox" name="remember" value="1" checked>
                                <span>Remember workstation</span>
                            </label>
                            <span class="compliance-tag">Data Protection Act 2019</span>
                        </div>

                        <button type="submit" class="btn-submit-login">
                            <span>Authorize & Enter System</span>
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </form>
                </div>

                <!-- -------------------------------------------------------------
                     PROJECT DEFENSE 1-CLICK EVALUATION PERSONAS
                     ------------------------------------------------------------- -->
                <div class="evaluation-dock">
                    <div class="dock-header">
                        <strong>Project Defense Evaluation Roles</strong>
                        <span>Click any role to test tailored access:</span>
                    </div>

                    <div class="personas-catalog">
                        @php
                            $roleAgencyClasses = [
                                'admin' => 'agency-prisons',
                                'records_officer' => 'agency-prisons',
                                'court_liaison' => 'agency-prisons',
                                'it_officer' => 'agency-it',
                                'court_registry' => 'agency-judiciary',
                                'state_attorney' => 'agency-odpp',
                                'legal_aid' => 'agency-legalaid',
                            ];
                            $roleAgencyBadges = [
                                'admin' => 'Prisons',
                                'records_officer' => 'Records',
                                'court_liaison' => 'Escort',
                                'it_officer' => 'ICT / PMIS',
                                'court_registry' => 'Judiciary',
                                'state_attorney' => 'ODPP',
                                'legal_aid' => 'Legal Aid',
                            ];
                        @endphp
                        @foreach($demoUsers as $user)
                            @php
                                $agencyClass = $roleAgencyClasses[$user->role] ?? 'agency-prisons';
                                $agencyBadge = $roleAgencyBadges[$user->role] ?? 'UPS';
                            @endphp
                            <form action="{{ route('quick.login') }}" method="POST" style="margin: 0;">
                                @csrf
                                <input type="hidden" name="user_id" value="{{ $user->id }}">
                                <button type="submit" class="persona-quick-card {{ $agencyClass }}" title="Login as {{ $user->name }} ({{ $user->role_label }})">
                                    <div class="persona-card-top">
                                        <span class="persona-card-name">{{ $user->name }}</span>
                                        <span class="persona-agency-pill">{{ $agencyBadge }}</span>
                                    </div>
                                    <span class="persona-card-role">{{ $user->role_label }}</span>
                                </button>
                            </form>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
