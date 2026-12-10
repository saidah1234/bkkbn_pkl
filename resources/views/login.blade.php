<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BKKBN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm border-0 p-4">
                <h4 class="text-center fw-bold text-primary mb-1">LOGIN BKKBN</h4>
                <p class="text-center text-muted small mb-4">Portal Pendataan & Layanan Keluarga</p>

                @if (session('status'))
                    <div class="alert alert-success small">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger small">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.submit') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <label class="form-label">Password</label>
                            <a href="{{ route('forgot') }}" class="small text-decoration-none">Forget your password</a>
                        </div>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    @php
                        $siteKey = config('services.recaptcha.site_key') ?: env('RECAPTCHA_SITE_KEY');
                    @endphp

                    <div class="mb-3 d-flex flex-column align-items-center">
                        <div id="recaptcha-box"></div>
                        <small id="recaptcha-status" class="text-muted mt-2 text-center">
                        </small>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>

                <div class="text-center text-muted small mt-3">
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let recaptchaRendered = false;

    function onRecaptchaLoad() {
        const box = document.getElementById('recaptcha-box');
        const status = document.getElementById('recaptcha-status');
        if (!box || recaptchaRendered || typeof grecaptcha === 'undefined') return;

        try {
            grecaptcha.render('recaptcha-box', {
                sitekey: "{{ $siteKey }}"
            });
            recaptchaRendered = true;
        } catch (e) {
        }
    }

    setTimeout(function () {
        const status = document.getElementById('recaptcha-status');
        if (!recaptchaRendered && status) {
        }
    }, 3000);
</script>
<script src="https://www.google.com/recaptcha/api.js?onload=onRecaptchaLoad&render=explicit&hl=en" async defer></script>
</body>
</html>