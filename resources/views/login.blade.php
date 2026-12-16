
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | BKKBN</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>        

<body class="d-flex align-items-center py-4">

<div class="container"   >
 
    <div class="row justify-content-center">

        <div class="col-md-5 col-lg-4">

            <div class="card shadow-sm p-4 card-soft">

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
                <h4 class="text-center fw-bold pastel-title mb-1">
                    LOGIN BKKBN
                </h4>

                <p class="text-center text-muted small mb-4">
                    Portal Pendataan & Layanan Keluarga
                </p>

                {{-- NOTIFIKASI --}}
                @if (session('status'))
                    <div class="alert alert-success small py-2 rounded-3">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger small py-2 rounded-3">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- FORM LOGIN --}}
                <form action="{{ route('login.submit') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label small fw-medium">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email') }}"
                            placeholder="name@email.com"
                            required
                        >
                    </div>

                    <div class="mb-3">

                        <div class="d-flex justify-content-between align-items-center mb-1">

                            <label class="form-label small fw-medium mb-0">
                                Password
                            </label>

                            <a
                                href="{{ route('forgot') }}"
                                class="small text-decoration-none fw-medium forgot-link"
                            >
                                Forgot password?
                            </a>

                        </div>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Enter password"
                            required
                        >

                    </div>

                    {{-- GOOGLE RECAPTCHA --}}
                    @php
                        $siteKey = config('services.recaptcha.site_key') ?: env('RECAPTCHA_SITE_KEY');
                    @endphp

                    <div class="mb-3 d-flex flex-column align-items-center">

                        <div id="recaptcha-box"></div>

                        <small
                            id="recaptcha-status"
                            class="text-muted mt-2 text-center"
                        ></small>

                    </div>

                    {{-- TOMBOL LOGIN --}}
                    <button type="submit" class="btn btn-pastel w-100">
                        Login
                    </button>

                    {{-- REGISTER --}}
                    <p class="text-center small mt-3 mb-0">
                        Belum punya akun?

                        <a
                            href="{{ route('register') }}"
                            class="text-decoration-none fw-medium forgot-link"
                        >
                            Register di sini
                        </a>
                    </p>

                </form>

            </div>

        </div>

    </div>

</div>

<script>
    let recaptchaRendered = false;

    function onRecaptchaLoad() {

        const box = document.getElementById('recaptcha-box');
        const status = document.getElementById('recaptcha-status');

        if (!box || recaptchaRendered || typeof grecaptcha === 'undefined') {
            return;
        }

        try {

            grecaptcha.render('recaptcha-box', {
                sitekey: @json($siteKey)
            });

            recaptchaRendered = true;

            if (status) {
                status.textContent = '';
            }

        } catch (e) {

            if (status) {
                status.textContent = 'Failed to load security check.';
            }

        }
    }

    setTimeout(function () {

        const status = document.getElementById('recaptcha-status');

        if (!recaptchaRendered && status) {
            status.textContent = 'Security check has not loaded yet.';
        }

    }, 3000);
</script>

<script
    src="https://www.google.com/recaptcha/api.js?onload=onRecaptchaLoad&render=explicit&hl=en"
    async
    defer
></script>

</body>
</html>
