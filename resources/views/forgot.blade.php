
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forget Password - BKKBN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #FFDEE9 0%, #B5FFFC 100%);
            min-height: 100vh;
        }
        .forgot-card {
            border-radius: 18px;
            background-color: rgba(255, 255, 255, 0.96);
            border: 1px solid rgba(255, 192, 203, 0.5);
        }
        .pastel-title {
            color: #4a6fa5;
        }
        .form-control {
            border-radius: 10px;
            padding: 0.6rem 0.85rem;
            border-color: #d8eff8;
        }
        .form-control:focus {
            border-color: #f4a7bb;
            box-shadow: 0 0 0 0.2rem rgba(255, 192, 203, 0.35);
        }
        .btn-pastel {
            border-radius: 10px;
            padding: 0.6rem 1rem;
            font-weight: 600;
            color: #1f3a52;
            background: linear-gradient(90deg, #ffc2d4 0%, #a8e6f0 100%);
            border: none;
        }
        .btn-pastel:hover {
            color: #162b3d;
            background: linear-gradient(90deg, #ffb0c8 0%, #92dce8 100%);
        }
        .back-link {
            color: #d96b94;
        }
        .back-link:hover {
            color: #b85077;
        }
        .password-rules {
            background: #f8fbfd;
            border: 1px solid #e1edf3;
            border-radius: 10px;
            padding: 12px;
            font-size: 12px;
        }
        .rule {
            margin-bottom: 5px;
            color: #dc3545;
        }
        .rule.valid {
            color: #198754;
        }
        .toggle-password {
            border: 1px solid #d8eff8;
            background: white;
            border-radius: 0 10px 10px 0;
            color: #4a6fa5;
        }
        .password-input {
            border-radius: 10px 0 0 10px !important;
        }
    </style>
</head>

<body class="d-flex align-items-center py-4">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card shadow-sm p-4 forgot-card">

                <h4 class="text-center fw-bold pastel-title mb-1">Lupa Password</h4>
                <p class="text-center text-muted small mb-4">
                    Atur ulang password akun BKKBN kamu
                </p>

                @if ($errors->any())
                    <div class="alert alert-danger small py-2 rounded-3">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('forgot.submit') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label small fw-medium">Username</label>
                        <input
                            type="text"
                            name="username"
                            class="form-control"
                            value="{{ old('username') }}"
                            placeholder="Masukkan username"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-medium">Password Baru</label>

                        <div class="input-group">
                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control password-input"
                                placeholder="Masukkan password baru"
                                required
                            >
                            <button
                                type="button"
                                class="btn toggle-password"
                                onclick="togglePassword('password', this)"
                            >Lihat</button>
                        </div>
                    </div>

                    <div class="password-rules mb-3">
                        <div class="fw-semibold mb-2">Ketentuan Password:</div>

                        <div class="rule" id="length">✗ Minimal 8 karakter</div>
                        <div class="rule" id="uppercase">✗ Huruf kapital (A-Z)</div>
                        <div class="rule" id="lowercase">✗ Huruf kecil (a-z)</div>
                        <div class="rule" id="number">✗ Angka (0-9)</div>
                        <div class="rule" id="special">✗ Karakter khusus (!@#$%)</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-medium">
                            Konfirmasi Password Baru
                        </label>

                        <div class="input-group">
                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                class="form-control password-input"
                                placeholder="Ulangi password baru"
                                required
                            >
                            <button
                                type="button"
                                class="btn toggle-password"
                                onclick="togglePassword('password_confirmation', this)"
                            >Lihat</button>
                        </div>
                        <small id="match-status" class="text-muted"></small>
                    </div>

                    <button type="submit" class="btn btn-pastel w-100">
                        Simpan Password Baru
                    </button>

                    <a href="{{ route('login') }}"
                       class="btn btn-link w-100 mt-2 text-decoration-none small fw-medium back-link">
                        Kembali ke Login
                    </a>
                </form>

            </div>
        </div>
    </div>
</div>

<script>
    const password = document.getElementById('password');
    const confirmation = document.getElementById('password_confirmation');

    function checkRule(id, condition) {
        const element = document.getElementById(id);

        if (condition) {
            element.classList.add('valid');
            element.textContent = '✓ ' + element.textContent.substring(2);
        } else {
            element.classList.remove('valid');
            element.textContent = '✗ ' + element.textContent.substring(2);
        }
    }

    password.addEventListener('input', function () {
        const value = password.value;

        checkRule('length', value.length >= 8);
        checkRule('uppercase', /[A-Z]/.test(value));
        checkRule('lowercase', /[a-z]/.test(value));
        checkRule('number', /[0-9]/.test(value));
        checkRule('special', /[^A-Za-z0-9]/.test(value));

        checkMatch();
    });

    confirmation.addEventListener('input', checkMatch);

    function checkMatch() {
        const status = document.getElementById('match-status');

        if (!confirmation.value) {
            status.textContent = '';
        } else if (password.value === confirmation.value) {
            status.textContent = 'Password cocok.';
            status.className = 'text-success small';
        } else {
            status.textContent = 'Password tidak cocok.';
            status.className = 'text-danger small';
        }
    }

    function togglePassword(id, button) {
        const field = document.getElementById(id);

        if (field.type === 'password') {
            field.type = 'text';
            button.textContent = 'Sembunyikan';
        } else {
            field.type = 'password';
            button.textContent = 'Lihat';
        }
    }
</script>

</body>
</html>
