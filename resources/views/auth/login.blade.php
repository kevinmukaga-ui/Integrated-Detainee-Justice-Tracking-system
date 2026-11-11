<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Integrated Detainee Justice Tracking System (Luzira)</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body {
            background: linear-gradient(135deg, #090e17 0%, #111c33 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            background: #ffffff;
            width: 100%;
            max-width: 520px;
            border-radius: var(--radius-xl);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.4), 0 10px 10px -5px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .login-header {
            background: #4a0e4e;
            color: #ffffff;
            padding: 30px;
            text-align: center;
            border-bottom: 3px solid #facc15;
        }
        .login-header .gov-crest {
            width: 54px;
            height: 54px;
            background: linear-gradient(135deg, #0284c7, #0369a1);
            color: #ffffff;
            font-size: 20px;
            font-weight: 800;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
        }
        .login-header h2 {
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .login-header p {
            font-size: 12.5px;
            color: #94a3b8;
            margin-top: 4px;
        }
        .login-body {
            padding: 30px;
        }
        .demo-roles-panel {
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px dashed #cbd5e1;
        }
        .demo-roles-panel h4 {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748b;
            margin-bottom: 10px;
            letter-spacing: 0.5px;
        }
        .demo-user-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 8px;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-header">
            <img src="{{ asset('images/judiciary-logo.png') }}" alt="Judiciary of Uganda" style="width: 72px; height: 72px; object-fit: contain; margin: 0 auto 12px; display: block; filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.4));">
            <h2>IDJTS LUZIRA PRISON</h2>
            <p style="color: #f3e8ff;">Integrated Detainee Justice Tracking System (Uganda)</p>
            <span style="font-size: 11px; color: #facc15; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">
                THE JUDICIARY OF UGANDA • UPS • ODPP
            </span>
        </div>

        <div class="login-body">
            @if(session('info'))
                <div class="alert alert-info" style="margin-bottom: 16px;">
                    {{ session('info') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger" style="margin-bottom: 16px;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email">Institutional Email Address</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', 'admin@luzira.go.ug') }}" required autofocus placeholder="officer@luzira.go.ug">
                </div>

                <div class="form-group">
                    <label for="password">Security Password</label>
                    <input type="password" name="password" id="password" class="form-control" value="password123" required placeholder="••••••••••••">
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
                    <label style="font-size: 13px; color: #475569; display: flex; align-items: center; gap: 6px; cursor: pointer;">
                        <input type="checkbox" name="remember" value="1" checked>
                        <span>Remember workstation</span>
                    </label>
                    <span style="font-size: 12px; color: #64748b;">Compliant with Data Privacy Act 2019</span>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 11px; font-size: 15px;">
                    Authorize & Sign In
                </button>
            </form>

            <!-- 1-Click Demo Evaluation Selector -->
            <div class="demo-roles-panel">
                <h4>Project Defense Quick Login (Select Any Role):</h4>
                <div class="demo-user-grid">
                    @foreach($demoUsers as $user)
                        <form action="{{ route('quick.login') }}" method="POST">
                            @csrf
                            <input type="hidden" name="user_id" value="{{ $user->id }}">
                            <button type="submit" class="demo-role-btn" style="width: 100%; text-align: left; padding: 6px 10px; background: #f8fafc; border: 1px solid #e2e8f0; color: #1e293b; border-radius: 6px;">
                                <div style="font-weight: 700; font-size: 12px; color: #0284c7;">{{ $user->name }}</div>
                                <div style="font-size: 10.5px; color: #64748b;">{{ $user->role_label }}</div>
                            </button>
                        </form>
                    @endforeach
                </div>
            </div>
        </div>

        <div style="padding: 12px; background: #f1f5f9; text-align: center; font-size: 11.5px; color: #64748b; border-top: 1px solid #e2e8f0;">
            Faculty of Computing & Informatics | Makerere University Business School (2026)
        </div>
    </div>

</body>
</html>
