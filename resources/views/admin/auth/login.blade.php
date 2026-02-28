<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — BEST Safari Tanzania</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary:      #1a7a3c;
            --primary-dark: #145f2e;
            --primary-light:#22a050;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            min-height: 100vh;
            margin: 0;
            display: flex;
            background: #0b1f12;
            overflow: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* Left panel – decorative */
        .login-left {
            flex: 1;
            background: linear-gradient(160deg, #0b1f12 0%, #0f3d1e 40%, #1a7a3c 80%, #22a050 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 40px;
            position: relative;
            overflow: hidden;
        }

        .login-left::before {
            content: '';
            position: absolute;
            width: 600px; height: 600px;
            border-radius: 50%;
            background: rgba(255,255,255,.03);
            top: -150px; left: -150px;
            animation: float 20s ease-in-out infinite;
        }

        .login-left::after {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: rgba(255,255,255,.03);
            bottom: -100px; right: -100px;
            animation: float 15s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(20px, -20px); }
        }

        /* Decorative dots pattern */
        .login-left .dots-pattern {
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255,255,255,.05) 1px, transparent 1px);
            background-size: 30px 30px;
            pointer-events: none;
        }

        .login-left-content {
            position: relative;
            z-index: 1;
            text-align: center;
            color: white;
            max-width: 400px;
        }

        .brand-logo {
            width: 80px; height: 80px;
            background: rgba(255,255,255,.1);
            border-radius: 24px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2.2rem;
            margin: 0 auto 28px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,.15);
            box-shadow: 0 8px 32px rgba(0,0,0,.2);
            animation: pulse 3s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); box-shadow: 0 8px 32px rgba(0,0,0,.2); }
            50% { transform: scale(1.03); box-shadow: 0 12px 40px rgba(26,122,60,.3); }
        }

        .login-left-content h1 {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 12px;
            letter-spacing: -.5px;
            line-height: 1.2;
        }

        .login-left-content p {
            font-size: .92rem;
            opacity: .7;
            line-height: 1.7;
            margin-bottom: 44px;
        }

        .feature-list {
            list-style: none;
            padding: 0;
            margin: 0;
            text-align: left;
        }

        .feature-list li {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 0;
            font-size: .875rem;
            opacity: .85;
            border-bottom: 1px solid rgba(255,255,255,.08);
            transition: all .2s;
        }

        .feature-list li:hover {
            opacity: 1;
            transform: translateX(4px);
        }

        .feature-list li:last-child { border-bottom: none; }

        .feature-list li i {
            width: 36px; height: 36px;
            background: rgba(255,255,255,.1);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: .95rem;
            flex-shrink: 0;
            backdrop-filter: blur(4px);
        }

        /* Right panel – form */
        .login-right {
            width: 500px;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            flex-shrink: 0;
            position: relative;
        }

        .login-right::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--primary-light), #f59e0b);
        }

        .login-form-wrap {
            width: 100%;
            max-width: 380px;
        }

        .login-form-wrap .form-title {
            font-size: 1.7rem;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 6px;
            letter-spacing: -.3px;
        }

        .login-form-wrap .form-subtitle {
            font-size: .875rem;
            color: #64748b;
            margin-bottom: 36px;
        }

        .form-floating label {
            font-size: .875rem;
            color: #64748b;
        }

        .form-floating .form-control {
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            font-size: .9rem;
            color: #1e293b;
            transition: all .25s;
            height: 56px;
        }

        .form-floating .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(26,122,60,.1);
        }

        .form-floating .form-control.is-invalid {
            border-color: #ef4444;
        }

        .btn-login {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border: none;
            border-radius: 12px;
            padding: .9rem 1.5rem;
            font-size: .95rem;
            font-weight: 700;
            color: white;
            width: 100%;
            transition: all .3s cubic-bezier(.4,0,.2,1);
            letter-spacing: .3px;
            box-shadow: 0 4px 16px rgba(26,122,60,.25);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(26,122,60,.35);
            color: white;
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .alert-danger {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            border: none;
            border-radius: 12px;
            color: #dc2626;
            font-size: .875rem;
            padding: 14px 18px;
            border-left: 4px solid #ef4444;
            animation: shake .4s ease;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .form-check-label {
            font-size: .82rem;
            color: #64748b;
        }

        .footer-note {
            text-align: center;
            margin-top: 32px;
            font-size: .78rem;
            color: #94a3b8;
        }

        .footer-note a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: color .2s;
        }

        .footer-note a:hover {
            color: var(--primary-dark);
        }

        /* Responsive */
        @media (max-width: 767.98px) {
            body { flex-direction: column; overflow: auto; }
            .login-left { display: none; }
            .login-right { width: 100%; min-height: 100vh; }
            .login-right::before { display: block; }
        }

        @media (min-width: 768px) and (max-width: 1199.98px) {
            .login-right { width: 440px; }
        }
    </style>
</head>
<body>

    <!-- Left Decorative Panel -->
    <div class="login-left d-none d-md-flex">
        <div class="dots-pattern"></div>
        <div class="login-left-content">
            <div class="brand-logo">
                <i class="bi bi-tree-fill"></i>
            </div>
            <h1>BEST Safari<br>Admin Panel</h1>
            <p>Manage your Tanzania safari tours, destinations, packages, and blog content from one powerful dashboard.</p>

            <ul class="feature-list">
                <li>
                    <i class="bi bi-geo-alt-fill"></i>
                    <span>Manage destinations & packages</span>
                </li>
                <li>
                    <i class="bi bi-file-richtext-fill"></i>
                    <span>Create & publish blog posts</span>
                </li>
                <li>
                    <i class="bi bi-images"></i>
                    <span>Media library management</span>
                </li>
                <li>
                    <i class="bi bi-graph-up-arrow"></i>
                    <span>SEO settings & optimization</span>
                </li>
            </ul>
        </div>
    </div>

    <!-- Right Form Panel -->
    <div class="login-right">
        <div class="login-form-wrap">

            <!-- Mobile brand -->
            <div class="d-flex d-md-none align-items-center gap-3 mb-4">
                <div style="width:48px;height:48px;background:linear-gradient(135deg,var(--primary),var(--primary-light));border-radius:14px;
                            display:flex;align-items:center;justify-content:center;color:white;font-size:1.3rem;box-shadow:0 4px 12px rgba(26,122,60,.3);">
                    <i class="bi bi-tree-fill"></i>
                </div>
                <div>
                    <strong style="font-size:.95rem;color:#1e293b;">BEST Safari Admin</strong><br>
                    <small style="color:#64748b;">Tanzania Tours</small>
                </div>
            </div>

            <h2 class="form-title">Welcome back</h2>
            <p class="form-subtitle">Sign in to your admin account to continue.</p>

            @if($errors->any())
                <div class="alert alert-danger mb-4" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <div>
                            <strong>Login failed.</strong> {{ $errors->first() }}
                        </div>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf

                <div class="form-floating mb-3">
                    <input
                        type="email"
                        class="form-control @error('email') is-invalid @enderror"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="admin@bestsafari.com"
                        required
                        autofocus
                    >
                    <label for="email"><i class="bi bi-envelope me-1"></i> Email Address</label>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-floating mb-4" style="position:relative;">
                    <input
                        type="password"
                        class="form-control @error('password') is-invalid @enderror"
                        id="password"
                        name="password"
                        placeholder="Password"
                        required
                    >
                    <label for="password"><i class="bi bi-lock me-1"></i> Password</label>
                    <button type="button" id="togglePwd"
                            style="position:absolute;right:14px;top:50%;transform:translateY(-50%);
                                   background:none;border:none;color:#94a3b8;cursor:pointer;z-index:10;
                                   padding:4px;border-radius:4px;transition:color .2s;">
                        <i class="bi bi-eye" id="togglePwdIcon"></i>
                    </button>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Remember me</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i> Sign In
                </button>
            </form>

            <div class="footer-note">
                <div class="mb-2">
                    <a href="{{ url('/') }}" style="color:#64748b;text-decoration:none;">
                        <i class="bi bi-arrow-left me-1"></i> Back to Website
                    </a>
                </div>
                Need help? <a href="mailto:support@bestsafari.com">Contact Support</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const toggleBtn  = document.getElementById('togglePwd');
        const pwdInput   = document.getElementById('password');
        const toggleIcon = document.getElementById('togglePwdIcon');

        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                const isText = pwdInput.type === 'text';
                pwdInput.type = isText ? 'password' : 'text';
                toggleIcon.className = isText ? 'bi bi-eye' : 'bi bi-eye-slash';
            });
        }

        // Focus animation
        document.querySelectorAll('.form-floating .form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.01)';
                this.parentElement.style.transition = 'transform .2s';
            });
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });
    </script>
</body>
</html>
