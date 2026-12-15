
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | BKKBN</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>

<body class="d-flex align-items-center py-4">

<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-7 col-lg-6">

            <div class="card-soft shadow-sm p-4">

                {{-- LOGO BKKBN --}}
                <div class="text-center mb-3">
    <img
        src="{{ asset('images/bkkbn1.png') }}"
        alt="Logo BKKBN"
        class="img-fluid"
        style="width: 280px; max-width: 100%; height: auto;"
    >
</div>

                {{-- JUDUL --}}
                <h3 class="text-center fw-bold pastel-title mb-1">
                    REGISTER BKKBN
                </h3>

                <p class="text-center text-muted small mb-4">
                    Buat akun untuk mengakses layanan BKKBN
                </p>

                {{-- ERROR SELAIN PASSWORD --}}
                @php
                    $otherErrors = collect($errors->messages())
                        ->except('password')
                        ->flatten();
                @endphp

                @if ($otherErrors->isNotEmpty())
                    <div class="alert alert-danger rounded-3">
                        <ul class="mb-0 ps-3">
                            @foreach ($otherErrors as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- FORM REGISTER --}}
                <form action="{{ route('register.submit') }}" method="POST">
                    @csrf

                    {{-- NAMA LENGKAP --}}
                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold">
                            Nama Lengkap
                        </label>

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

                    {{-- USERNAME --}}
                    <div class="mb-3">
                        <label for="username" class="form-label small fw-semibold">
                            Username
                        </label>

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

                    {{-- EMAIL --}}
                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold">
                            Email
                        </label>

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

                    {{-- PASSWORD --}}
                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="Buat password"
                            required
                        >
                    </div>

                    {{-- KETENTUAN PASSWORD --}}
                    <div
                        id="passwordRules"
                        class="border rounded-3 p-3 bg-light mb-3
                        {{ $errors->has('password') ? 'border-danger' : '' }}"
                    >

                        <div class="small fw-semibold mb-1">
                            Ketentuan Password:
                        </div>

                        <div class="small text-muted" style="line-height: 1.6;">
                            Password harus terdiri dari minimal 8 karakter dan merupakan
                            kombinasi huruf kapital, huruf kecil, angka, serta karakter khusus.
                        </div>

                    </div>

                    {{-- KONFIRMASI PASSWORD --}}
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label small fw-semibold">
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

                    {{-- TOMBOL DAFTAR --}}
                    <button type="submit" class="btn btn-pastel w-100 py-2">
                        <i class="bi bi-person-plus"></i>
                        Daftar
                    </button>

                </form>

                {{-- LINK LOGIN --}}
                <p class="text-center small mt-3 mb-0">
                    Sudah punya akun?

                    <a
                        href="{{ route('login') }}"
                        class="text-decoration-none fw-semibold"
                        style="color: #d875a0;"
                    >
                        Login di sini
                    </a>
                </p>

            </div>

        </div>

    </div>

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
            'border-danger',
            passwordTouched && !isValid
        );

    });
</script>

</body>
</html>
