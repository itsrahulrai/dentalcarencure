<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - {{ $siteName ?? "Dental Care 'N' Cure" }}</title>
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset($faviconPath ?? 'images/favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --clinic-navy: #0a1628;
            --clinic-blue: #0284c7;
            --clinic-orange: #f97316;
            --clinic-orange-dark: #ea580c;
        }

        body {
            background-color: #07101e;
            background-image:
                radial-gradient(circle at 18% 22%, rgba(2, 132, 199, 0.18), transparent 45%),
                radial-gradient(circle at 82% 78%, rgba(249, 115, 22, 0.14), transparent 45%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border-radius: 18px;
            border: 1px solid #e2e8f0;
            border-top: 4px solid var(--clinic-orange);
            box-shadow: 0 30px 70px -15px rgba(0, 0, 0, 0.6);
            padding: 38px 36px 30px;
        }

        .input-group-clean {
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            overflow: hidden;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
            background: #f8fafc;
        }

        .input-group-clean:focus-within {
            border-color: var(--clinic-blue);
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
            background: #ffffff;
        }

        .input-group-clean .input-group-text {
            background: transparent;
            border: 0;
            color: #64748b;
            padding-left: 14px;
        }

        .input-group-clean .form-control {
            border: 0;
            background: transparent;
            padding: 11px 12px 11px 4px;
            font-size: 14px;
            box-shadow: none !important;
        }

        .btn-toggle-pw {
            border: 0;
            background: transparent;
            color: #64748b;
            padding: 0 14px;
            cursor: pointer;
        }

        .btn-toggle-pw:hover {
            color: #0f172a;
        }

        .btn-login {
            background: linear-gradient(135deg, var(--clinic-orange) 0%, var(--clinic-orange-dark) 100%);
            border: none;
            color: #ffffff;
            font-weight: 700;
            padding: 12px;
            border-radius: 10px;
            font-size: 14.5px;
            box-shadow: 0 10px 20px -6px rgba(249, 115, 22, 0.45);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .btn-login:hover {
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 14px 24px -6px rgba(249, 115, 22, 0.55);
        }

        @media (max-width: 480px) {
            .login-card { padding: 30px 22px 24px; }
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <img src="{{ asset($logoPath) }}" alt="{{ $siteName }} Logo" class="img-fluid" style="width: 190px;">
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 px-3 small border-0 rounded-3 mb-3">
                <i class="fa-solid fa-circle-exclamation me-2"></i>{{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST" id="adminLoginForm">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold small text-dark">Email Address</label>
                <div class="input-group input-group-clean">
                    <span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Enter your email" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small text-dark">Password</label>
                <div class="input-group input-group-clean">
                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                    <input type="password" name="password" id="loginPassword" class="form-control" placeholder="Enter your password" required>
                    <button type="button" class="btn-toggle-pw" id="togglePwBtn" aria-label="Show or hide password">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>
            </div>

            <div class="mb-4">
                <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small text-muted" for="remember">Keep me signed in</label>
                </div>
            </div>

            <button type="submit" class="btn btn-login w-100" id="loginSubmitBtn">
                <i class="fa-solid fa-right-to-bracket me-2"></i>Sign In to Dashboard
            </button>
        </form>

        <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center text-muted" style="font-size:11.5px;">
            <span><i class="fa-solid fa-shield-halved me-1 text-success"></i>Secure Access</span>
            <span>&copy; {{ date('Y') }} {{ $siteName }}</span>
        </div>
    </div>

    <script>
        (function () {
            const pwInput = document.getElementById('loginPassword');
            const toggleBtn = document.getElementById('togglePwBtn');
            const form = document.getElementById('adminLoginForm');
            const submitBtn = document.getElementById('loginSubmitBtn');

            if (toggleBtn && pwInput) {
                toggleBtn.addEventListener('click', function () {
                    const isPw = pwInput.type === 'password';
                    pwInput.type = isPw ? 'text' : 'password';
                    this.innerHTML = isPw
                        ? '<i class="fa-regular fa-eye-slash"></i>'
                        : '<i class="fa-regular fa-eye"></i>';
                });
            }

            if (form && submitBtn) {
                form.addEventListener('submit', function () {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i>Signing in...';
                });
            }
        })();
    </script>
</body>
</html>
