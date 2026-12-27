<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Informasi Pengajuan &amp; Verifikasi Pembayaran Supplier</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --primary: #881337;
            --primary-hover: #700c2a;
            --brand-red: #881337;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --bg-body: #fbf9f9;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            min-height: 100vh;
            background: var(--bg-body);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-card-container {
            width: 100%;
            max-width: 1040px;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 20px 45px -10px rgba(15, 23, 42, 0.12);
            overflow: hidden;
            display: grid;
            grid-template-columns: 1.15fr 1fr;
            border: 1px solid var(--border-color);
            min-height: 580px;
        }

        /* Left visual banner */
        .banner-panel {
            position: relative;
            background-image: linear-gradient(135deg, rgba(15, 23, 42, 0.52) 0%, rgba(15, 23, 42, 0.84) 100%), url('{{ asset("images/outdoor_furniture_hero.png") }}');
            background-size: 145% auto;
            background-position: center 82%;
            background-repeat: no-repeat;
            padding: 48px 44px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: #ffffff;
        }

        .brand-header {
            display: flex;
            align-items: center;
        }

        .brand-logo-img {
            height: 62px;
            width: auto;
            max-width: 320px;
            object-fit: contain;
            filter: drop-shadow(0 2px 8px rgba(0,0,0,0.4));
        }

        .banner-center {
            margin: auto 0;
            padding: 20px 0;
        }

        .banner-title {
            font-size: 28px;
            font-weight: 800;
            line-height: 1.3;
            color: #ffffff;
            margin-bottom: 12px;
            letter-spacing: -0.3px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.6);
        }

        .banner-subtitle {
            font-size: 14.5px;
            color: #e2e8f0;
            font-weight: 500;
            line-height: 1.5;
            letter-spacing: 0.1px;
            text-shadow: 0 1px 6px rgba(0, 0, 0, 0.5);
        }

        .banner-footer-text {
            font-size: 12.5px;
            color: #cbd5e1;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.5);
        }

        /* Right form panel */
        .form-panel {
            position: relative;
            padding: 48px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #ffffff;
        }

        .top-right-decor {
            position: absolute;
            top: 22px;
            right: 28px;
            display: flex;
            align-items: center;
        }

        .categories-top-right-img {
            height: 44px;
            width: auto;
            max-width: 310px;
            object-fit: contain;
            opacity: 0.95;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }

        .categories-top-right-img:hover {
            opacity: 1;
            transform: scale(1.02);
        }

        .form-header {
            margin-bottom: 24px;
            margin-top: 10px;
        }

        .form-header h2 {
            font-size: 26px;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 6px;
        }

        .form-header p {
            font-size: 14px;
            color: var(--text-muted);
        }

        /* Role Switch Tabs (Mockup: Staff / Admin toggle) */
        .role-tabs {
            display: flex;
            gap: 10px;
            background: #f1f5f9;
            padding: 5px;
            border-radius: 12px;
            margin-bottom: 24px;
        }

        .tab-btn {
            flex: 1;
            padding: 10px 14px;
            border: none;
            background: transparent;
            font-size: 13.5px;
            font-weight: 700;
            color: var(--text-muted);
            border-radius: 9px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .tab-btn.active {
            background: #ffffff;
            color: var(--primary);
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .tab-btn:hover:not(.active) {
            color: var(--text-dark);
        }

        /* Alert error */
        .alert-error {
            padding: 12px 14px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            border-radius: 8px;
            font-size: 13.5px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon-left {
            position: absolute;
            left: 16px;
            color: #94a3b8;
            font-size: 15px;
        }

        .input-control {
            width: 100%;
            height: 50px;
            padding: 0 46px 0 46px;
            border: 1.5px solid var(--border-color);
            border-radius: 10px;
            font-size: 14px;
            color: var(--text-dark);
            background: #f8fafc;
            outline: none;
            transition: all 0.2s ease;
        }

        .input-control:focus {
            background: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(136, 19, 55, 0.15);
        }

        .toggle-pwd {
            position: absolute;
            right: 14px;
            background: none;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            padding: 6px;
            font-size: 15px;
        }

        .toggle-pwd:hover {
            color: var(--text-dark);
        }

        .btn-login {
            width: 100%;
            height: 50px;
            background: var(--primary);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 4px 14px rgba(136, 19, 55, 0.35);
            margin-top: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-login:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(136, 19, 55, 0.45);
        }

        .form-bottom-hint {
            text-align: center;
            margin-top: 24px;
            font-size: 13.5px;
            color: var(--text-muted);
        }

        .form-bottom-hint a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        @media (max-width: 860px) {
            .login-card-container {
                grid-template-columns: 1fr;
            }
            .banner-panel {
                min-height: 240px;
                padding: 32px 24px;
            }
            .form-panel {
                padding: 32px 24px;
            }
            .top-right-decor {
                position: static;
                margin-bottom: 16px;
                justify-content: flex-end;
            }
        }
    </style>
</head>
<body>
    <div class="login-card-container">
        <!-- Left Banner (Universal Furniture Industries Outdoor Furniture) -->
        <div class="banner-panel">
            <div class="brand-header">
                <img src="{{ asset('images/logo-white.png') }}" alt="PT Universal Furniture Industries" class="brand-logo-img">
            </div>

            <div class="banner-center">
                <h1 class="banner-title">Sistem Informasi Pengajuan &amp; Verifikasi Pembayaran Supplier</h1>
                <p class="banner-subtitle">Precision in Every Transaction, Excellence in Financial Control</p>
            </div>

            <div class="banner-footer-text">
                &copy; {{ date('Y') }} PT Universal Furniture Industries. All rights reserved.
            </div>
        </div>

        <!-- Right Login Form -->
        <div class="form-panel">
            <!-- Top Right Furniture Categories Collection -->
            <div class="top-right-decor">
                <img src="{{ asset('images/furniture_categories.png') }}" alt="Koleksi Outdoor Furniture" class="categories-top-right-img">
            </div>

            <div class="form-header">
                <h2>Login</h2>
                <p>Silahkan masuk dengan akun Anda</p>
            </div>

            <!-- Role Switch Tabs: Staff vs Admin (Mockup 1) -->
            <div class="role-tabs">
                <button type="button" class="tab-btn active" id="tabStaff" onclick="selectRole('staff')">
                    <i class="fa-regular fa-user"></i>
                    <span>Staff</span>
                </button>
                <button type="button" class="tab-btn" id="tabAdmin" onclick="selectRole('admin')">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Admin</span>
                </button>
            </div>

            @if ($errors->any())
                <div class="alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST" id="formLogin" autocomplete="off">
                @csrf

                <div class="form-group">
                    <div class="input-wrap">
                        <i class="fa-regular fa-user input-icon-left"></i>
                        <input 
                            type="text" 
                            name="username" 
                            id="username" 
                            class="input-control" 
                            placeholder="Username" 
                            value="{{ old('username') }}" 
                            required 
                            autofocus
                        >
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-wrap">
                        <i class="fa-solid fa-lock input-icon-left"></i>
                        <input 
                            type="password" 
                            name="password" 
                            id="password" 
                            class="input-control" 
                            placeholder="Password" 
                            value=""
                            required
                        >
                        <button type="button" class="toggle-pwd" id="btnTogglePwd" aria-label="Lihat password">
                            <i class="fa-regular fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-login" id="btnLogin">
                    <span>Login</span>
                </button>
            </form>

            <div class="form-bottom-hint">
                Belum punya akun? <a href="javascript:void(0)" onclick="alert('Silakan hubungi administrator sistem untuk pendaftaran akun staff baru.')">Hubungi admin</a>
            </div>
        </div>
    </div>

    <script>
        const tabStaff = document.getElementById('tabStaff');
        const tabAdmin = document.getElementById('tabAdmin');
        const usernameInput = document.getElementById('username');
        const passwordInput = document.getElementById('password');

        function selectRole(role) {
            if (role === 'staff') {
                tabStaff.classList.add('active');
                tabAdmin.classList.remove('active');
                usernameInput.placeholder = 'Username Staff';
                passwordInput.placeholder = 'Password Staff';
            } else {
                tabAdmin.classList.add('active');
                tabStaff.classList.remove('active');
                usernameInput.placeholder = 'Username Admin';
                passwordInput.placeholder = 'Password Admin';
            }
            usernameInput.focus();
        }

        // Toggle password visibility
        const btnTogglePwd = document.getElementById('btnTogglePwd');
        const eyeIcon = document.getElementById('eyeIcon');

        btnTogglePwd.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            eyeIcon.className = isPassword ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
        });
    </script>
</body>
</html>
