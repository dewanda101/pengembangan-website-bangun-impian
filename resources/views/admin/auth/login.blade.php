<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin - BangunImpian Surabaya</title>
    <meta name="description" content="Portal autentikasi administrator sistem informasi BangunImpian Surabaya.">
    <link rel="icon" type="image/png" href="https://img.icons8.com/ios-filled/50/ffffff/home.png">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- A11y CSS -->
    <link rel="stylesheet" href="{{ asset('css/accessibility.css') }}">

    <style>
        :root {
            --primary: #0e1b2e;
            --primary-light: #162a45;
            --accent: #b8943f;
            --accent-light: #e6c875;
            --surface: #ffffff;
            --background: #f8f6f2;
            --text-main: #1a1a1a;
            --text-muted: #526071;
            --border: #dbe2ea;
            --danger: #b91c1c;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--background);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            position: relative;
        }

        .login-container {
            width: 100%;
            max-width: 440px;
            background: var(--surface);
            border-radius: 16px;
            border: 1px solid var(--border);
            box-shadow: 0 10px 30px rgba(14, 27, 46, 0.08);
            overflow: hidden;
        }

        .login-header {
            background: var(--primary);
            color: #ffffff;
            padding: 2.25rem 2rem 2rem;
            text-align: center;
            border-bottom: 3px solid var(--accent);
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            background: var(--accent);
            color: #000000;
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.3rem;
            border-radius: 10px;
            margin-bottom: 0.85rem;
        }

        .login-header h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.35rem;
            font-weight: 700;
            letter-spacing: -0.01em;
            margin-bottom: 0.35rem;
            color: #ffffff;
        }

        .login-header p {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.75);
            line-height: 1.5;
        }

        .login-body {
            padding: 2rem;
        }

        .alert-error {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: var(--danger);
            padding: 0.85rem 1rem;
            border-radius: 8px;
            font-size: 0.88rem;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: flex-start;
            gap: 0.6rem;
            line-height: 1.4;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 0.45rem;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            color: var(--text-muted);
            font-size: 0.95rem;
            pointer-events: none;
        }

        .form-control {
            width: 100%;
            height: 46px;
            padding: 0.65rem 1rem 0.65rem 2.6rem;
            font-family: inherit;
            font-size: 0.95rem;
            color: var(--text-main);
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 8px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(184, 148, 63, 0.2);
        }

        .toggle-password {
            position: absolute;
            right: 0.75rem;
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
        }

        .toggle-password:hover {
            color: var(--text-main);
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            font-size: 0.85rem;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            color: var(--text-muted);
            user-select: none;
        }

        .checkbox-label input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--primary);
            cursor: pointer;
        }

        .btn-submit {
            width: 100%;
            height: 48px;
            background: var(--primary);
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-family: inherit;
            font-size: 0.95rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
        }

        .btn-submit:hover {
            background: var(--primary-light);
        }

        .btn-submit:active {
            transform: scale(0.99);
        }

        .login-footer {
            padding: 1.25rem 2rem;
            background: #fafafa;
            border-top: 1px solid var(--border);
            text-align: center;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 600;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: var(--accent);
        }
    </style>
</head>
<body>
    <a href="#login-form" class="skip-to-content">Loncat ke formulir login</a>

    <main class="login-container">
        <header class="login-header">
            <div class="brand-badge" aria-hidden="true">BI</div>
            <h1>BangunImpian Admin</h1>
            <p>Masukkan kredensial terdaftar untuk mengakses dashboard manajemen.</p>
        </header>

        <section class="login-body">
            @if($errors->any())
                <div class="alert-error" role="alert">
                    <i class="fas fa-exclamation-circle" style="margin-top:2px;" aria-hidden="true"></i>
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            <form id="login-form" method="POST" action="{{ route('admin.login.post') }}">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">Email Administrator</label>
                    <div class="input-wrapper">
                        <i class="fas fa-envelope input-icon" aria-hidden="true"></i>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="form-control"
                               placeholder="admin@bangunimpian.com"
                               required
                               autocomplete="email"
                               autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Kata Sandi</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon" aria-hidden="true"></i>
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control"
                               placeholder="Masukkan kata sandi"
                               required
                               autocomplete="current-password">
                        <button type="button"
                                id="togglePasswordBtn"
                                class="toggle-password"
                                aria-label="Tampilkan atau sembunyikan kata sandi">
                            <i class="fas fa-eye" id="passwordIcon" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember" id="remember">
                        <span>Ingat sesi masuk</span>
                    </label>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-arrow-right-to-bracket" aria-hidden="true"></i>
                    <span>Masuk ke Dashboard</span>
                </button>
            </form>
        </section>

        <footer class="login-footer">
            <a href="{{ route('home') }}" class="back-link">
                <i class="fas fa-arrow-left" aria-hidden="true"></i>
                <span>Kembali ke Website Utama</span>
            </a>
        </footer>
    </main>

    <!-- Component Aksesibilitas -->
    <x-accessibility-panel />

    <!-- A11y JS -->
    <script src="{{ asset('js/accessibility.js') }}"></script>
    <script>
        const toggleBtn = document.getElementById('togglePasswordBtn');
        const passInput = document.getElementById('password');
        const passIcon = document.getElementById('passwordIcon');

        if (toggleBtn && passInput) {
            toggleBtn.addEventListener('click', () => {
                const isPassword = passInput.type === 'password';
                passInput.type = isPassword ? 'text' : 'password';
                passIcon.className = isPassword ? 'fas fa-eye-slash' : 'fas fa-eye';
                toggleBtn.setAttribute('aria-label', isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            });
        }
    </script>
</body>
</html>
