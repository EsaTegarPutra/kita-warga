<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login | Web Keren</title>
    <link rel="icon" href="data:,">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .login-section {
            background-color: #f3f4f6;
            /* Abu-abu sangat muda yang bersih */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
        }

        .card-login {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            background: #ffffff;
            width: 100%;
            max-width: 400px;
            padding: 2.5rem;
        }

        .login-title {
            color: #1f2937;
            font-weight: 700;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .form-label {
            font-size: 0.875rem;
            font-weight: 600;
            color: #4b5563;
            margin-bottom: 0.5rem;
            display: block;
        }

        .input-group-custom {
            position: relative;
            display: flex;
            align-items: center;
        }

        .form-control {
            width: 100%;
            border: 1px solid #d1d5db;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            background-color: #fff;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
            outline: none;
        }

        /* Styling khusus untuk posisi ikon mata */
        .btn-toggle-password {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            padding: 0;
            display: flex;
            align-items: center;
            z-index: 5;
        }

        .btn-toggle-password:hover {
            color: #4b5563;
        }

        .btn-login {
            background-color: #2563eb;
            color: white;
            font-weight: 600;
            padding: 0.75rem;
            border-radius: 10px;
            border: none;
            width: 100%;
            margin-top: 1rem;
            transition: background 0.2s;
        }

        .btn-login:hover {
            background-color: #1d4ed8;
        }

        .alert-custom {
            background-color: #fee2e2;
            color: #b91c1c;
            padding: 0.75rem;
            border-radius: 8px;
            font-size: 0.875rem;
            margin-bottom: 1.5rem;
            border: 1px solid #fecaca;
        }
    </style>
</head>

<body>

    <div class="login-section">
        <div class="card card-login">
            <div class="text-center mb-4">
                <h2 class="login-title">Admin Login</h2>
                <p class="text-muted small">Silakan masuk ke akun Anda</p>
            </div>

            @if (session('error'))
                <div class="alert alert-custom">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login', $key ?? null) }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="admin@mail.com" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group-custom">
                        <input type="password" id="passwordInput" name="password" class="form-control"
                            placeholder="••••••••" required>
                        <button type="button" class="btn-toggle-password" onclick="togglePassword()">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-login shadow-sm">
                    Masuk
                </button>
            </form>

            <div class="text-center mt-4">
                <a href="{{ route('landing_page') }}" class="text-decoration-none small text-muted">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('passwordInput');
            const eyeIcon = document.getElementById('eyeIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>
</body>

</html>
