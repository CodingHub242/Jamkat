<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customer Register | Jamkat</title>
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    <style>
        .auth-page { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 40px 20px; background: radial-gradient(circle at 80% 30%, rgb(24, 52, 82) 0px, rgb(12, 30, 53) 28%, rgb(7, 20, 38) 67%); position: relative; overflow: hidden; }
        .auth-page::before { content: ''; position: absolute; inset: -20%; background: radial-gradient(circle at 80% 30%, #183452 0%, #0c1e35 28%, #071426 67%); opacity: 0.15; pointer-events: none; }
        .auth-page canvas.tech-particles { position: absolute; inset: 0; z-index: 1; pointer-events: none; }
        .auth-card { background: #fff; border: 1px solid var(--line); border-radius: var(--radius); padding: 40px; width: 100%; max-width: 420px; box-shadow: var(--shadow); position: relative; z-index: 2; }
        .auth-header { text-align: center; margin-bottom: 32px; }
        .auth-header .brand { justify-content: center; margin-bottom: 16px; }
        .auth-header h1 { font-size: 24px; margin-bottom: 4px; }
        .auth-header .subtitle { color: var(--muted); font-size: 13px; margin: 0; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 700; font-size: 13px; margin-bottom: 8px; color: var(--ink); }
        .form-group input { width: 100%; padding: 13px 15px; border: 1px solid var(--line); border-radius: 999px; font: inherit; font-size: 14px; }
        .form-group input:focus { outline: none; border-color: var(--orange); box-shadow: 0 0 0 3px rgba(255,138,24,.15); }
        .checkbox-label { display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 13px; }
        .checkbox-label input { width: 18px; height: 18px; accent-color: var(--orange); }
        .btn-auth { width: 100%; padding: 14px; font-size: 14px; margin-bottom: 16px; }
        .portal-divider { text-align: center; margin: 24px 0; position: relative; }
        .portal-divider::before { content: ''; position: absolute; top: 50%; left: 0; right: 0; height: 1px; background: var(--line); }
        .portal-divider span { background: #fff; padding: 0 16px; position: relative; color: var(--muted); font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; }
        .portal-links { display: flex; flex-direction: column; gap: 10px; }
        .portal-link { display: flex; align-items: center; gap: 12px; padding: 12px 16px; border: 1px solid var(--line); border-radius: 10px; text-decoration: none; color: var(--ink); transition: all 0.2s; font-size: 14px; }
        .portal-link:hover { border-color: var(--orange); background: rgba(255,138,24,.05); }
        .portal-link-icon { width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px; background: var(--paper); }
        .portal-link.student .portal-link-icon { background: rgba(255,138,24,.1); }
        .portal-link.admin .portal-link-icon { background: rgba(10,40,80,.1); }
        .portal-link-content { flex: 1; }
        .portal-link-title { font-weight: 600; font-size: 14px; }
        .portal-link-desc { font-size: 11px; color: var(--muted); margin-top: 2px; }
        .auth-footer { text-align: center; color: var(--muted); font-size: 13px; margin-top: 24px; }
        .auth-footer a { color: var(--orange); font-weight: 700; }
        .alert { padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-size: 13px; }
        .alert-error { background: rgba(231,76,60,.1); color: #c0392b; border: 1px solid rgba(231,76,60,.2); }
    </style>
</head>
<body>
    <div class="auth-page">
        <canvas class="tech-particles" data-particles></canvas>
        
        <div class="auth-card">
            <div class="auth-header">
                <a class="brand" href="{{ route('home') }}">
                    <img src="{{ asset('assets/jamkat-logo.png') }}" alt="Jamkat logo" style="width:50px;height:50px;">
                    <span><strong>JAMKAT</strong><small>TECHNOLOGY HOME</small></span>
                </a>
                <h1>Create Account</h1>
                <p class="subtitle">Join Jamkat to shop and track orders</p>
            </div>

            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('customer.register') }}">
                @csrf
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required autocomplete="name">
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="email">
                </div>

                <div class="form-group">
                    <label for="phone">Phone (optional)</label>
                    <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" autocomplete="tel">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required autocomplete="new-password" minlength="8">
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required autocomplete="new-password">
                </div>

                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="terms" required> I agree to the <a href="#" style="color:var(--orange);">Terms & Conditions</a>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-auth">Create Account</button>
            </form>

            <div class="portal-divider"><span>Other Portals</span></div>

            <div class="portal-links">
                <a href="{{ route('student.register') }}" class="portal-link student">
                    <div class="portal-link-icon">🎓</div>
                    <div class="portal-link-content">
                        <div class="portal-link-title">Student Portal</div>
                        <div class="portal-link-desc">Access training courses, watch videos, track progress</div>
                    </div>
                </a>

                <a href="{{ route('login') }}" class="portal-link admin">
                    <div class="portal-link-icon">🔧</div>
                    <div class="portal-link-content">
                        <div class="portal-link-title">Admin Dashboard</div>
                        <div class="portal-link-desc">Manage products, orders, customers, training</div>
                    </div>
                </a>
            </div>

            <div class="auth-footer">
                Already have an account? <a href="{{ route('customer.login') }}">Sign in</a>
            </div>
            
            <div class="auth-footer" style="margin-top:16px;padding-top:16px;border-top:1px solid var(--line);">
                <a href="{{ route('home') }}">← Back to website</a>
            </div>
        </div>
    </div>
    <script src="{{ asset('assets/script.js') }}" defer></script>
</body>
</html>