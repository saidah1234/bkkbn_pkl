<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register BKKBN</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(120deg, #f4e9ef, #d1f5f5);
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .register-container {
            width: 100%;
            max-width: 530px;
            background: rgba(255, 255, 255, 0.95);
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .register-title {
            text-align: center;
            color: #536f9d;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .register-subtitle {
            text-align: center;
            color: #777;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
        }

        .form-control {
            border: 1px solid #dce5e5;
            border-radius: 9px;
            padding: 11px 13px;
        }

        .form-control:focus {
            border-color: #a9dfe5;
            box-shadow: 0 0 0 0.15rem rgba(169, 223, 229, 0.25);
        }

        .password-rules {
            border: 1px solid #dee2e6;
            border-radius: 10px;
            padding: 12px;
            background: #fafbfc;
            transition: border-color 0.2s ease;
        }

        .password-rules.password-invalid {
            border: 1px solid #dc3545;
        }

        .password-rules .rules-title {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .password-rules .rules-text {
            font-size: 12px;
            color: #777;
            line-height: 1.6;
        }

        /* Tombol biru formal dan elegan */
        .btn-pastel {
            width: 100%;
            border-radius: 9px;
            padding: 11px 15px;
            font-weight: 600;
            font-size: 15px;
            color: #ffffff;
            background: linear-gradient(135deg, #315b91 0%, #24466f 100%);
            border: none;
            transition: all 0.3s ease;
        }

        .btn-pastel:hover {
            color: #ffffff;
            background: linear-gradient(135deg, #24466f 0%, #193858 100%);
            box-shadow: 0 4px 12px rgba(36, 70, 111, 0.25);
            transform: translateY(-1px);
        }

        .btn-pastel:active {
            transform: translateY(0);
        }

        .login-link {
            color: #d875a0;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link:hover {
            text-decoration: underline;
        }

        .alert {
            font-size: 13px;
            border-radius: 9px;
        }
    </style>
</head>

<body>

    <div class="register-container">

        <h3 class="register-title">REGISTER BKKBN</h3>

        <p class="register-subtitle">
            Buat akun untuk mengakses layanan BKKBN
        </p>

        {{-- Warning untuk error selain password --}}
        @php
            $otherErrors = collect($errors->messages())
                ->except('password')
                ->flatten();
        @endphp

        @if ($otherErrors->isNotEmpty())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                    @foreach ($otherErrors as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.submit') }}" method="POST">
            @csrf

            {{-- Nama Lengkap --}}
            <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap</label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-control"
                    placeholder="Masukkan nama lengkap"
                    value="{{ old('name') }}"
                    required
                >
            </div>

            {{-- Username --}}
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>

                <input
                    type="text"
                    name="username"
                    id="username"
                    class="form-control"
                    placeholder="Buat username"
                    value="{{ old('username') }}"
                    required
                >
            </div>

            {{-- Email --}}
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control"
                    placeholder="Masukkan email"
                    value="{{ old('email') }}"
                    required
                >
            </div>

            {{-- Password --}}
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control"
                    placeholder="Buat password"
                    required
                >
            </div>

            {{-- Ketentuan Password --}}
            <div
                id="passwordRules"
                class="password-rules mb-3 {{ $errors->has('password') ? 'password-invalid' : '' }}"
            >
                <div class="rules-title">
                    Ketentuan Password:
                </div>

                <div class="rules-text">
                    Password harus terdiri dari minimal 8 karakter dan merupakan
                    kombinasi huruf kapital, huruf kecil, angka, serta karakter khusus.
                </div>
            </div>

            {{-- Konfirmasi Password --}}
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">
                    Konfirmasi Password
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    class="form-control"
                    placeholder="Ulangi password"
                    required
                >
            </div>

            {{-- Tombol Daftar --}}
            <button type="submit" class="btn-pastel">
                Daftar
            </button>

        </form>

        <p class="text-center small mt-3 mb-0">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="login-link">
                Login di sini
            </a>
        </p>

    </div>

    <script>
        const passwordInput = document.getElementById('password');
        const passwordRules = document.getElementById('passwordRules');

        let passwordTouched = false;

        passwordInput.addEventListener('input', function () {
            passwordTouched = true;

            const password = this.value;

            const isValid =
                password.length >= 8 &&
                /[A-Z]/.test(password) &&
                /[a-z]/.test(password) &&
                /[0-9]/.test(password) &&
                /[^A-Za-z0-9]/.test(password);

            passwordRules.classList.toggle(
                'password-invalid',
                passwordTouched && !isValid
            );
        });
    </script>

</body>
</html>