document.addEventListener("DOMContentLoaded", () => {
    const signInTab = document.getElementById("signInTab");
    const signUpTab = document.getElementById("signUpTab");
    const formContainer = document.getElementById("formContainer");

    // Fungsi toggle password
    function attachPasswordToggle() {
        const toggleButtons = document.querySelectorAll('.toggle-password');
        toggleButtons.forEach(toggle => {
            toggle.addEventListener('click', function () {
                const passwordField = this.closest('.password-field');
                const passwordInput = passwordField.querySelector('input');
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.classList.toggle('bi-eye');
                this.classList.toggle('bi-eye-slash');
            });
        });
    }

    // Panggil awal
    attachPasswordToggle();

    // === TAB: SIGN IN ===
    signInTab.addEventListener("click", () => {
        signInTab.classList.add("active");
        signUpTab.classList.remove("active");

        formContainer.innerHTML = `
            <h1 class="form-title">Sign In</h1>
            <p class="form-desc">Masukkan akun sesuai dengan yang telah dibuat</p>

            <form action="/login" method="POST" class="login-form">
                <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]')?.content || ''}">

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
        `;

        attachPasswordToggle();
    });

    // === TAB: SIGN UP ===
    signUpTab.addEventListener("click", () => {
        signUpTab.classList.add("active");
        signInTab.classList.remove("active");

        formContainer.innerHTML = `
            <h1 class="form-title">Sign Up</h1>
            <p class="form-desc">Buat akun baru untuk mulai menggunakan MonXbot</p>

            <form action="/register" method="POST" class="register-form">
                <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]')?.content || ''}">

                <label for="name">Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Masukkan nama kamu" required>

                <label for="email">Email</label>
                <input type="email" name="email" placeholder="Masukkan email kamu" required>

                <label for="password">Password Baru</label>
                <div class="password-field">
                    <input type="password" name="password" placeholder="Buat password baru" required>
                    <i class="bi bi-eye-slash toggle-password"></i>
                </div>

                <label for="password_confirmation">Ulangi Password</label>
                <div class="password-field">
                    <input type="password" name="password_confirmation" placeholder="Ulangi password" required>
                    <i class="bi bi-eye-slash toggle-password"></i>
                </div>

                <button type="submit" class="login-btn">Daftar</button>
            </form>

            <p class="form-desc">Atau</p>
            <a href="#" class="google-btn">
                <i class="bi bi-google"></i>
                Sign in with Google
            </a>
        `;

        attachPasswordToggle();
    });
});
