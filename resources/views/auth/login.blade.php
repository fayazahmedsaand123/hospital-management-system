<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — Hospital Management System</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            margin: 0;
            padding: 1.5rem;
            background:
                radial-gradient(circle at 12% 18%, rgba(24, 119, 242, .16), transparent 42%),
                radial-gradient(circle at 88% 82%, rgba(13, 110, 110, .14), transparent 46%),
                #eef3fa;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-shell {
            width: 100%;
            max-width: 1280px;
            min-height: 720px;
            background: #ffffff;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 40px 90px rgba(10, 31, 68, .22);
            display: grid;
            grid-template-columns: 1.05fr 1fr;
        }

        /* ============ LEFT VISUAL PANEL ============ */
        .login-visual {
            position: relative;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: #ffffff;
            background:
                linear-gradient(180deg, rgba(7, 25, 58, .15) 0%, rgba(7, 25, 58, .78) 100%),
                url("{{ asset('images/doctor-hero.svg') }}") center / cover no-repeat,
                linear-gradient(135deg, #86bbff, #1877f2 55%, #0a1f44);
        }

        .visual-top {
            display: inline-flex;
            align-items: center;
            gap: .65rem;
            align-self: flex-start;
            background: rgba(255, 255, 255, .16);
            border: 1px solid rgba(255, 255, 255, .28);
            border-radius: 999px;
            padding: .5rem 1rem;
            font-size: .8rem;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            backdrop-filter: blur(6px);
        }

        .visual-copy h1 {
            font-size: clamp(2rem, 3vw, 2.9rem);
            font-weight: 800;
            line-height: 1.12;
            letter-spacing: -.02em;
            margin: 0 0 .9rem;
        }

        .visual-copy p {
            font-size: 1.02rem;
            line-height: 1.65;
            color: rgba(255, 255, 255, .86);
            max-width: 27rem;
            margin: 0 0 1.75rem;
        }

        .visual-stats {
            display: flex;
            gap: 2.2rem;
        }

        .visual-stats strong {
            display: block;
            font-size: 1.45rem;
            font-weight: 800;
            line-height: 1.1;
        }

        .visual-stats span {
            font-size: .78rem;
            color: rgba(255, 255, 255, .74);
            letter-spacing: .04em;
        }

        /* ============ RIGHT FORM PANEL ============ */
        .login-panel {
            padding: 3rem clamp(2rem, 4vw, 4rem);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .panel-brand {
            display: flex;
            align-items: center;
            gap: .8rem;
            margin-bottom: 2.2rem;
        }

        .panel-brand img {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            box-shadow: 0 8px 20px rgba(24, 119, 242, .3);
        }

        .panel-brand-title {
            font-size: 1.02rem;
            font-weight: 800;
            color: #0a1f44;
            line-height: 1.2;
            margin: 0;
        }

        .panel-brand-sub {
            font-size: .68rem;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: #7b8aa3;
        }

        .panel-heading h2 {
            font-size: 1.9rem;
            font-weight: 800;
            color: #0a1f44;
            letter-spacing: -.02em;
            margin: 0 0 .4rem;
        }

        .panel-heading p {
            color: #6b7a90;
            margin: 0 0 1.8rem;
            font-size: .95rem;
        }

        .form-label {
            font-weight: 600;
            font-size: .86rem;
            color: #22344f;
            margin-bottom: .45rem;
        }

        .form-control {
            border: 1.5px solid #dbe4f0;
            border-radius: 12px;
            padding: .85rem 1rem;
            font-size: .95rem;
            background: #f8fafd;
            transition: border-color .15s ease, box-shadow .15s ease, background .15s ease;
        }

        .form-control:focus {
            border-color: #1877f2;
            background: #ffffff;
            box-shadow: 0 0 0 .22rem rgba(24, 119, 242, .15);
        }

        .form-control.is-invalid {
            border-color: #dc3545;
        }

        .password-wrap {
            position: relative;
        }

        .password-wrap .form-control {
            padding-right: 4.5rem;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: .55rem;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: #1877f2;
            font-size: .8rem;
            font-weight: 700;
            padding: .4rem .6rem;
            border-radius: 8px;
            cursor: pointer;
        }

        .password-toggle:hover {
            background: rgba(24, 119, 242, .1);
        }

        .form-check-label {
            font-size: .88rem;
            color: #5b6a80;
        }

        .btn-login {
            background: linear-gradient(135deg, #1877f2, #0d6e6e);
            border: none;
            color: #ffffff;
            font-weight: 700;
            font-size: 1rem;
            padding: .95rem;
            border-radius: 12px;
            box-shadow: 0 12px 26px rgba(24, 119, 242, .28);
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .btn-login:hover {
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 16px 30px rgba(24, 119, 242, .34);
        }

        .demo-credentials {
            background: #f4f8fd;
            border: 1px solid #dbe7f5;
            border-radius: 14px;
            padding: 1rem 1.1rem;
            font-size: .84rem;
        }

        .demo-credentials .demo-title {
            font-size: .78rem;
            font-weight: 700;
            color: #4a5b73;
            letter-spacing: .04em;
            text-transform: uppercase;
            margin-bottom: .55rem;
        }

        .demo-row {
            display: flex;
            align-items: center;
            gap: .6rem;
            padding: .22rem 0;
            color: #5b6a80;
            flex-wrap: wrap;
        }

        .role-pill {
            display: inline-block;
            min-width: 74px;
            text-align: center;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .03em;
            padding: .22rem .55rem;
            border-radius: 999px;
            color: #ffffff;
        }

        .role-admin { background: #d9485f; }
        .role-doctor { background: #1f9d6c; }
        .role-reception { background: #1877f2; }

        .login-footer {
            margin-top: 1.5rem;
            text-align: center;
            color: #8a99b0;
            font-size: .78rem;
        }

        .alert {
            border-radius: 12px;
            font-size: .88rem;
        }

        @media (max-width: 991.98px) {
            body {
                padding: .9rem;
            }

            .login-shell {
                grid-template-columns: 1fr;
                min-height: 0;
                border-radius: 22px;
            }

            .login-visual {
                min-height: 260px;
                padding: 1.75rem;
            }

            .visual-copy p {
                display: none;
            }

            .visual-stats {
                gap: 1.5rem;
            }

            .login-panel {
                padding: 2rem 1.5rem 2.25rem;
            }
        }

        @media (max-width: 575.98px) {
            .visual-stats {
                display: none;
            }

            .login-visual {
                min-height: 210px;
            }
        }
    </style>
</head>
<body>

    <div class="login-shell">

        {{-- LEFT: FULL IMAGE PANEL --}}
        <section class="login-visual">
            <div class="visual-top">Staff Portal</div>

            <div class="visual-copy">
                <h1>Modern care,<br>managed with clarity.</h1>
                <p>
                    One secure workspace for doctors, reception and administrators —
                    patients, appointments, prescriptions and billing all in one place.
                </p>
                <div class="visual-stats">
                    <div>
                        <strong>25+</strong>
                        <span>Years of care</span>
                    </div>
                    <div>
                        <strong>40+</strong>
                        <span>Specialists</span>
                    </div>
                    <div>
                        <strong>24/7</strong>
                        <span>Emergency</span>
                    </div>
                </div>
            </div>
        </section>

        {{-- RIGHT: LOGIN FORM --}}
        <section class="login-panel">
            <div class="panel-brand">
                <img src="{{ asset('images/logo.svg') }}" alt="Hospital Management logo">
                <div>
                    <p class="panel-brand-title">Hospital Management</p>
                    <span class="panel-brand-sub">Staff Portal</span>
                </div>
            </div>

            <div class="panel-heading">
                <h2>Welcome back</h2>
                <p>Please sign in to access your dashboard.</p>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show py-2" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger py-2" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input
                        type="email"
                        class="form-control @error('email') is-invalid @enderror"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        autofocus
                        required
                    >
                    @error('email')
                        <div class="text-danger mt-1" style="font-size: 0.85rem;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="password-wrap">
                        <input
                            type="password"
                            class="form-control @error('password') is-invalid @enderror"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            required
                        >
                        <button
                            class="password-toggle"
                            type="button"
                            id="togglePassword"
                            title="Show/Hide Password"
                        >
                            Show
                        </button>
                    </div>
                    @error('password')
                        <div class="text-danger mt-1" style="font-size: 0.85rem;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4 d-flex align-items-center justify-content-between">
                    <div class="form-check">
                        <input
                            type="checkbox"
                            class="form-check-input"
                            id="remember"
                            name="remember"
                        >
                        <label class="form-check-label" for="remember">
                            Remember me
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-login w-100" id="submitBtn">
                    Sign In to System
                </button>
            </form>

            <div class="demo-credentials mt-4">
                <div class="demo-title">Demo Credentials</div>
                <div class="demo-row">
                    <span class="role-pill role-admin">Admin</span>
                    <span>admin@hospital.com / password123</span>
                </div>
                <div class="demo-row">
                    <span class="role-pill role-doctor">Doctor</span>
                    <span>doctor@hospital.com / password123</span>
                </div>
                <div class="demo-row">
                    <span class="role-pill role-reception">Reception</span>
                    <span>reception@hospital.com / password123</span>
                </div>
            </div>

            <div class="login-footer">
                &copy; {{ date('Y') }} Hospital Management System. All rights reserved.
            </div>
        </section>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        toggleBtn.addEventListener('click', function () {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleBtn.textContent = 'Hide';
            } else {
                passwordInput.type = 'password';
                toggleBtn.textContent = 'Show';
            }
        });

        document.getElementById('loginForm').addEventListener('submit', function () {
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Signing in...';
        });
    </script>

</body>
</html>
