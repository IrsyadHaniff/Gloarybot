<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MonXbot | Login</title>
    <link rel="stylesheet" href="{{ asset('css/login/login.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    <div class="auth-container">

        <!-- Tab menu -->
        <div class="tab-menu">
            <button class="tab active" id="signInTab">Sign In</button>
            <button class="tab" id="signUpTab">Sign Up</button>
        </div>

        <!-- Kontainer form -->
        <div class="form-container" id="formContainer">
            <h1 class="form-title">Sign In</h1>
            <p class="form-desc">Masukkan akun sesuai dengan yang telah dibuat</p>

            <form action="{{ route('frontend.login.post') }}" method="POST" class="login-form">
                @csrf
                <label for="email">Email</label>
                <input type="email" name="email" placeholder="Masukkan email kamu" required>

                <label for="password">Password</label>
                <div class="password-field">
                    <input type="password" name="password" placeholder="Masukkan password kamu" required>
                    <i class="bi bi-eye-slash toggle-password"></i>
                </div>

                <button type="submit" class="login-btn">Login</button>
            </form>

            <p class="form-desc">Atau</p>
            <a href="#" class="google-btn">
                <i class="bi bi-google"></i>
                Sign in with Google
            </a>
        </div>
    </div>

    <!-- Pisahkan script -->
    <script src="{{ asset('js/login/login.js') }}"></script>
</body>

</html>
