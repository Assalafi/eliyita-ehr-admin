<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1, shrink-to-fit=no" name="viewport">
    <title>Login - {{ setting('system_name', 'Eliyita') }} Management Portal</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ setting('favicon') ? asset('storage/' . setting('favicon')) : url('assets/img/brand/favicon.ico') }}" type="image/x-icon" />

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap css-->
    <link id="style" href="{{ url('assets/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" />

    <!-- Icons css-->
    <link href="{{ url('assets/plugins/web-fonts/icons.css') }}" rel="stylesheet" />
    <link href="{{ url('assets/plugins/web-fonts/font-awesome/font-awesome.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/plugins/web-fonts/plugin.css') }}" rel="stylesheet" />

    <style>
        :root {
            --primary: #016634;
            --primary-dark: #01542B;
            --primary-light: #028a47;
            --primary-subtle: rgba(1, 102, 52, 0.08);
            --accent: #e8f5ee;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            min-height: 100vh;
            background: #f0f2f5;
            display: flex;
            overflow: hidden;
        }

        /* ── Left Panel (Branding) ── */
        .brand-panel {
            width: 45%;
            min-height: 100vh;
            background: linear-gradient(160deg, var(--primary-dark) 0%, var(--primary) 40%, var(--primary-light) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px 50px;
            position: relative;
            overflow: hidden;
        }

        .brand-panel::before {
            content: '';
            position: absolute;
            top: -120px;
            right: -120px;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: rgba(255,255,255,0.04);
        }

        .brand-panel::after {
            content: '';
            position: absolute;
            bottom: -80px;
            left: -80px;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255,255,255,0.03);
        }

        .brand-content {
            position: relative;
            z-index: 1;
            text-align: center;
            max-width: 380px;
        }

        .brand-logo {
            width: 100px;
            height: 100px;
            border-radius: 24px;
            object-fit: contain;
            background: rgba(255,255,255,0.12);
            padding: 14px;
            margin-bottom: 32px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.15);
        }

        .brand-title {
            font-size: 22px;
            font-weight: 700;
            color: #fff;
            line-height: 1.3;
            margin-bottom: 10px;
            letter-spacing: -0.3px;
        }

        .brand-subtitle {
            font-size: 14px;
            color: rgba(255,255,255,0.7);
            font-weight: 400;
            line-height: 1.6;
            margin-bottom: 48px;
        }

        .brand-features {
            text-align: left;
            width: 100%;
        }

        .brand-feature {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .brand-feature:last-child { border-bottom: none; }

        .brand-feature-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .brand-feature-icon i {
            color: rgba(255,255,255,0.85);
            font-size: 15px;
        }

        .brand-feature-text {
            font-size: 13px;
            color: rgba(255,255,255,0.8);
            font-weight: 400;
            line-height: 1.4;
        }

        .brand-footer {
            position: absolute;
            bottom: 30px;
            left: 0;
            right: 0;
            text-align: center;
            z-index: 1;
        }

        .brand-footer p {
            font-size: 12px;
            color: rgba(255,255,255,0.4);
        }

        /* ── Right Panel (Login Form) ── */
        .login-panel {
            width: 55%;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: #fff;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
        }

        .login-greeting {
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 500;
            color: var(--primary);
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .login-title {
            font-size: 28px;
            font-weight: 800;
            color: #1a1a2e;
            margin-bottom: 6px;
            letter-spacing: -0.5px;
        }

        .login-desc {
            font-size: 14px;
            color: #8b8fa3;
            margin-bottom: 36px;
            line-height: 1.5;
        }

        /* Form */
        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #3a3f51;
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #b0b5c3;
            font-size: 15px;
            transition: color 0.2s;
        }

        .input-wrapper input {
            width: 100%;
            padding: 13px 16px 13px 46px;
            border: 1.5px solid #e4e7ed;
            border-radius: 12px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: #1a1a2e;
            background: #fafbfc;
            transition: all 0.25s ease;
        }

        .input-wrapper input::placeholder {
            color: #b0b5c3;
            font-weight: 400;
        }

        .input-wrapper input:focus {
            outline: none;
            border-color: var(--primary);
            background: #fff;
            box-shadow: 0 0 0 4px var(--primary-subtle);
        }

        .input-wrapper input:focus + i,
        .input-wrapper input:focus ~ i {
            color: var(--primary);
        }

        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #b0b5c3;
            cursor: pointer;
            padding: 0;
            font-size: 15px;
            transition: color 0.2s;
        }

        .password-toggle:hover { color: var(--primary); }

        .btn-login {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: var(--primary);
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 6px;
            letter-spacing: 0.2px;
        }

        .btn-login:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(1, 102, 52, 0.3);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 16px;
            margin: 28px 0;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e4e7ed;
        }

        .divider span {
            font-size: 12px;
            color: #8b8fa3;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-facility {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 13px;
            border: 1.5px solid #e4e7ed;
            border-radius: 12px;
            background: #fff;
            color: #3a3f51;
            font-size: 14px;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .btn-facility:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-subtle);
        }

        .btn-facility i {
            font-size: 16px;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 13px;
            font-weight: 500;
            border: none;
        }

        .alert-danger {
            background: #fef2f2;
            color: #dc2626;
        }

        /* ── Mobile Responsive ── */
        @media (max-width: 991px) {
            body { flex-direction: column; overflow: auto; }

            .brand-panel {
                width: 100%;
                min-height: auto;
                padding: 40px 30px 30px;
            }

            .brand-features { display: none; }
            .brand-footer { display: none; }

            .brand-content { margin-bottom: 0; }
            .brand-logo { width: 72px; height: 72px; margin-bottom: 20px; padding: 10px; border-radius: 18px; }
            .brand-title { font-size: 18px; }
            .brand-subtitle { margin-bottom: 0; font-size: 13px; }

            .login-panel {
                width: 100%;
                min-height: auto;
                padding: 32px 24px 40px;
            }

            .login-title { font-size: 24px; }
        }

        @media (max-width: 480px) {
            .brand-panel { padding: 30px 24px 24px; }
            .brand-logo { width: 60px; height: 60px; padding: 8px; border-radius: 14px; }
            .brand-title { font-size: 16px; }
            .login-panel { padding: 28px 20px 36px; }
            .login-title { font-size: 22px; }
        }
    </style>
</head>

<body>
    <!-- Left Branding Panel -->
    <div class="brand-panel">
        <div class="brand-content">
            <img src="{{ setting('logo') ? asset('storage/' . setting('logo')) : url('assets/img/brand/logo.png') }}"
                 alt="{{ setting('system_name', 'Eliyita') }}" class="brand-logo">
            <div class="brand-title">{{ setting('admin_title', 'Eliyita Management Portal') }}</div>
            <p class="brand-subtitle">{{ setting('admin_subtitle', 'Management Portal') }} &mdash; Secure access to your administration dashboard.</p>

            <div class="brand-features">
                <div class="brand-feature">
                    <div class="brand-feature-icon"><i class="fa fa-users"></i></div>
                    <span class="brand-feature-text">Beneficiary enrollment &amp; management</span>
                </div>
                <div class="brand-feature">
                    <div class="brand-feature-icon"><i class="fa fa-file-text-o"></i></div>
                    <span class="brand-feature-text">Claims processing &amp; approval workflows</span>
                </div>
                <div class="brand-feature">
                    <div class="brand-feature-icon"><i class="fa fa-hospital-o"></i></div>
                    <span class="brand-feature-text">Facility &amp; drug inventory management</span>
                </div>
                <div class="brand-feature">
                    <div class="brand-feature-icon"><i class="fa fa-bar-chart"></i></div>
                    <span class="brand-feature-text">Reports, analytics &amp; insights</span>
                </div>
            </div>
        </div>

        <div class="brand-footer">
            <p>&copy; {{ date('Y') }} {{ setting('system_name', 'Eliyita') }}. All rights reserved.</p>
        </div>
    </div>

    <!-- Right Login Panel -->
    <div class="login-panel">
        <div class="login-wrapper">
            <div class="login-greeting">Admin Portal</div>
            <h1 class="login-title">Welcome back</h1>
            <p class="login-desc">Sign in to your account to continue managing the system.</p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 list-unstyled">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <div class="input-wrapper">
                        <input type="email" id="email" name="email" placeholder="you@example.com"
                               value="{{ old('email') }}" required autocomplete="email" autofocus>
                        <i class="fa fa-envelope"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <input type="password" id="password" name="password" placeholder="Enter your password" required autocomplete="current-password">
                        <i class="fa fa-lock"></i>
                        <button type="button" class="password-toggle" onclick="togglePassword()">
                            <i class="fa fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-login">Sign In</button>
            </form>

            <div class="divider"><span>or</span></div>

            <a href="/facility/login" class="btn-facility">
                <i class="fa fa-building"></i>
                Sign in as Facility Staff
            </a>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ url('assets/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ url('assets/plugins/bootstrap/js/popper.min.js') }}"></script>
    <script src="{{ url('assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>

</html>
