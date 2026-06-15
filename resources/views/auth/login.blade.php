<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>北三工業 KiTASAN — {{ __('messages.login') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; }
        body {
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', 'Noto Sans JP', sans-serif;
            margin: 0;
        }
        .login-wrap { width: 100%; max-width: 440px; padding: 20px; }
        .login-logo { text-align: center; margin-bottom: 8px; }
        .login-logo .logo-icon {
            width: 64px; height: 64px;
            background: linear-gradient(135deg, #3498db, #1a6ba0);
            border-radius: 16px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 28px; color: white; margin-bottom: 12px;
            box-shadow: 0 8px 24px rgba(52,152,219,0.4);
        }
        .login-logo h1 { color: #fff; font-size: 22px; font-weight: 800; margin: 0; }
        .login-logo p  { color: #8892a4; font-size: 12px; margin: 4px 0 0; }
        .lang-bar {
            text-align: center; margin: 18px 0;
            display: flex; justify-content: center; gap: 8px;
        }
        .lang-btn {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 6px 16px; border-radius: 20px;
            font-size: 12px; font-weight: 600;
            text-decoration: none; color: #8892a4;
            border: 1px solid rgba(255,255,255,0.15);
            transition: all 0.2s;
        }
        .lang-btn:hover { color: #fff; border-color: rgba(255,255,255,0.4); }
        .lang-btn.active {
            background: rgba(52,152,219,0.2);
            border-color: #3498db; color: #3498db;
        }
        .login-card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px; padding: 36px;
            backdrop-filter: blur(10px);
            box-shadow: 0 32px 64px rgba(0,0,0,0.4);
        }
        .login-card h2 { color: #fff; font-size: 20px; font-weight: 700; margin-bottom: 24px; text-align: center; }
        .error-box {
            background: rgba(231,76,60,0.12);
            border: 1px solid rgba(231,76,60,0.4);
            border-radius: 10px; padding: 14px 16px;
            margin-bottom: 20px;
            display: flex; align-items: flex-start; gap: 10px;
        }
        .error-box i { color: #e74c3c; margin-top: 2px; flex-shrink: 0; }
        .error-box span { color: #f1948a; font-size: 13.5px; line-height: 1.5; }
        .field-group { margin-bottom: 18px; }
        .field-group label {
            display: block; color: #a0aec0;
            font-size: 11.5px; font-weight: 600;
            margin-bottom: 7px; text-transform: uppercase; letter-spacing: 0.5px;
        }
        .input-wrap { position: relative; }
        .input-wrap .fi {
            position: absolute; left: 14px; top: 50%;
            transform: translateY(-50%); color: #4a5568; font-size: 13px;
        }
        .input-wrap input {
            width: 100%;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 10px; padding: 12px 14px 12px 40px;
            color: #fff; font-size: 14px; outline: none; transition: all 0.2s;
        }
        .input-wrap input::placeholder { color: #4a5568; }
        .input-wrap input:focus {
            border-color: #3498db;
            background: rgba(52,152,219,0.08);
            box-shadow: 0 0 0 3px rgba(52,152,219,0.15);
        }
        .input-wrap input.is-error { border-color: rgba(231,76,60,0.6); }
        .toggle-pw {
            position: absolute; right: 12px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none; color: #4a5568;
            cursor: pointer; font-size: 14px; transition: color 0.2s;
        }
        .toggle-pw:hover { color: #a0aec0; }
        .remember-row {
            display: flex; align-items: center; gap: 8px; margin-bottom: 22px;
        }
        .remember-row input { accent-color: #3498db; width: 15px; height: 15px; cursor: pointer; }
        .remember-row label { color: #718096; font-size: 13px; cursor: pointer; }
        .btn-submit {
            width: 100%; padding: 13px;
            background: linear-gradient(135deg, #3498db, #2980b9);
            border: none; border-radius: 10px;
            color: #fff; font-size: 15px; font-weight: 700;
            cursor: pointer; transition: all 0.2s;
            box-shadow: 0 4px 15px rgba(52,152,219,0.35);
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(52,152,219,0.5); }
        .spinner {
            width: 16px; height: 16px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: #fff; border-radius: 50%;
            animation: spin 0.7s linear infinite; display: none;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        .footer-note { text-align: center; margin-top: 20px; color: #3d4a5c; font-size: 11.5px; }
    </style>
</head>
<body>
<div class="login-wrap">

    {{-- Logo --}}
    <div class="login-logo">
        <div class="logo-icon"><i class="fas fa-building"></i></div>
        <h1>北三工業</h1>
        <p>KiTASAN Business Management System</p>
    </div>

    {{-- Language switcher --}}
    <div class="lang-bar">
        <a href="{{ route('lang', 'ja') }}" class="lang-btn {{ app()->getLocale()=='ja' ? 'active' : '' }}">
            🇯🇵 日本語
        </a>
        <a href="{{ route('lang', 'en') }}" class="lang-btn {{ app()->getLocale()=='en' ? 'active' : '' }}">
            🇺🇸 English
        </a>
    </div>

    {{-- Login Card --}}
    <div class="login-card">
        <h2>
            <i class="fas fa-sign-in-alt me-2" style="color:#3498db;font-size:18px;"></i>
            {{ __('messages.login') }}
        </h2>

        {{-- Session status (password reset success etc) --}}
        @if(session('status'))
        <div style="background:rgba(39,174,96,0.12);border:1px solid rgba(39,174,96,0.4);border-radius:10px;padding:12px 16px;margin-bottom:18px;color:#2ecc71;font-size:13.5px;">
            <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
        </div>
        @endif

        {{-- Errors --}}
        @if($errors->any())
        <div class="error-box">
            <i class="fas fa-exclamation-circle"></i>
            <span>
                @if($errors->count() == 1)
                    {{ $errors->first() }}
                @else
                    <ul style="margin:0;padding-left:16px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
            </span>
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf

            {{-- Email --}}
            <div class="field-group">
                <label>{{ __('messages.email') }}</label>
                <div class="input-wrap">
                    <i class="fas fa-envelope fi"></i>
                    <input type="email" name="email"
                        value="{{ old('email') }}"
                        placeholder="{{ app()->getLocale()=='ja' ? 'メールアドレス' : 'your@email.com' }}"
                        class="{{ $errors->has('email') ? 'is-error' : '' }}"
                        required autofocus autocomplete="email">
                </div>
            </div>

            {{-- Password --}}
            <div class="field-group">
                <label>{{ __('messages.password') }}</label>
                <div class="input-wrap">
                    <i class="fas fa-lock fi"></i>
                    <input type="password" name="password" id="pwField"
                        placeholder="{{ app()->getLocale()=='ja' ? 'パスワード' : 'Password' }}"
                        class="{{ $errors->has('password') ? 'is-error' : '' }}"
                        required autocomplete="current-password">
                    <button type="button" class="toggle-pw" onclick="togglePw()">
                        <i class="fas fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            {{-- Remember me --}}
            <div class="remember-row">
                <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                <label for="remember">{{ __('messages.remember_me') }}</label>
            </div>

            {{-- Submit --}}
            <button type="submit" class="btn-submit" id="submitBtn">
                <div class="spinner" id="spinner"></div>
                <i class="fas fa-sign-in-alt" id="submitIcon"></i>
                <span id="submitText">{{ __('messages.login') }}</span>
            </button>
        </form>
    </div>

    <p class="footer-note">© 株式会社 北三工業 — KiTASAN System</p>
</div>

<script>
function togglePw() {
    var f = document.getElementById('pwField');
    var i = document.getElementById('eyeIcon');
    f.type = f.type === 'password' ? 'text' : 'password';
    i.className = f.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
}
document.getElementById('loginForm').addEventListener('submit', function() {
    document.getElementById('submitBtn').style.opacity = '0.7';
    document.getElementById('spinner').style.display = 'block';
    document.getElementById('submitIcon').style.display = 'none';
    document.getElementById('submitText').textContent =
        '{{ app()->getLocale()=="ja" ? "ログイン中..." : "Signing in..." }}';
});
</script>
</body>
</html>