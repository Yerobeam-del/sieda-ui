<!DOCTYPE html>
<html lang="id" dir="ltr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login - Sistem Informasi Dasawisma Toba</title>

    <!-- Global stylesheets -->
    <link href="{{ URL::asset('backend/assets/fonts/inter/inter.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ URL::asset('backend/assets/icons/phosphor/styles.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ URL::asset('backend/assets/css/ltr/all.min.css') }}" id="stylesheet" rel="stylesheet"
        type="text/css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #1a9fb4 0%, #2dd4bf 50%, #14b8a6 100%);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated background pattern */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.08) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        .page-content {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
        }

        /* COMPACT LOGIN CONTAINER */
        .login-container {
            display: grid;
            grid-template-columns: 1fr 1.1fr;
            max-width: 1000px;
            /* Reduced from 1100px */
            width: 100%;
            background: white;
            border-radius: 20px;
            /* Slightly smaller radius */
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Left Side - Image & Branding (Compact) */
        .login-branding {
            background: linear-gradient(135deg, #0f7a8c 0%, #14b8a6 100%);
            padding: 35px 25px;
            /* Reduced padding */
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: visible;
        }

        .login-branding::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 1px, transparent 1px);
            background-size: 20px 20px;
            opacity: 0.25;
        }

        .branding-content {
            position: relative;
            z-index: 1;
            text-align: center;
            color: white;
            width: 100%;
        }

        .logo-container {
            background: white;
            border-radius: 50%;
            padding: 12px;
            /* Reduced padding */
            margin-bottom: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            display: inline-block;
        }

        .logo-container img {
            width: 55px;
            /* Smaller logo */
            height: 55px;
            object-fit: contain;
        }

        /* Bupati Image - Compact */
        .bupati-wrapper {
            position: relative;
            border-radius: 14px;
            overflow: visible;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.12) 0%, rgba(255, 255, 255, 0.06) 100%);
            padding: 8px;
            border: 2px solid rgba(255, 255, 255, 0.25);
            margin: 10px 0;
        }

        .bupati-image-container {
            position: relative;
            width: 100%;
            max-width: 200px;
            /* Reduced from 320px */
            margin: 0 auto;
            filter: drop-shadow(0 12px 25px rgba(0, 0, 0, 0.25));
        }

        .bupati-image {
            width: 100%;
            height: auto;
            display: block;
            background: transparent !important;
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
            mix-blend-mode: normal;
            clip-path: inset(0 0 0 0);
        }

        .bupati-image.has-bg-removal {
            filter: contrast(1.05) brightness(1.02);
        }

        .branding-title {
            font-size: 20px;
            /* Reduced from 28px */
            font-weight: 700;
            margin: 18px 0 6px 0;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            line-height: 1.3;
        }

        .branding-subtitle {
            font-size: 12px;
            /* Reduced from 14px */
            opacity: 0.95;
            line-height: 1.5;
        }

        /* Right Side - Login Form (Compact) */
        .login-form-container {
            padding: 40px 35px;
            /* Reduced from 60px 50px */
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: white;
        }

        .login-header {
            text-align: center;
            margin-bottom: 28px;
            /* Reduced from 40px */
        }

        .login-header h2 {
            color: #0f7a8c;
            font-size: 24px;
            /* Reduced from 32px */
            font-weight: 700;
            margin-bottom: 6px;
        }

        .login-header p {
            color: #64748b;
            font-size: 13px;
            /* Reduced from 14px */
        }

        .form-group {
            margin-bottom: 18px;
            /* Reduced from 25px */
        }

        .form-label {
            display: block;
            color: #334155;
            font-weight: 500;
            margin-bottom: 6px;
            font-size: 13px;
            /* Reduced from 14px */
        }

        .form-control-feedback {
            position: relative;
        }

        .form-control {
            width: 100%;
            padding: 11px 12px 11px 40px;
            /* Reduced padding */
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            /* Smaller radius */
            font-size: 13px;
            /* Reduced from 14px */
            transition: all 0.3s ease;
            background: #f8fafc;
            height: 42px;
            /* Fixed height for consistency */
        }

        .form-control:focus {
            outline: none;
            border-color: #14b8a6;
            background: white;
            box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.1);
        }

        .form-control-feedback-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 18px;
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .form-control:focus+.form-control-feedback-icon {
            color: #14b8a6;
        }

        .btn-login {
            width: 100%;
            padding: 11px;
            /* Reduced from 14px */
            background: linear-gradient(135deg, #14b8a6 0%, #0d9488 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            /* Reduced from 16px */
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 3px 5px -1px rgba(20, 184, 166, 0.3);
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 12px -3px rgba(20, 184, 166, 0.35);
            background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 20px 0;
            /* Reduced from 25px */
            color: #94a3b8;
            font-size: 11px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e2e8f0;
        }

        .divider span {
            padding: 0 12px;
        }

        .footer-text {
            text-align: center;
            color: #64748b;
            font-size: 12px;
            /* Reduced from 13px */
            margin-top: 15px;
        }

        /* Floating animation - subtle */
        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-6px);
            }

            /* Reduced from -10px */
        }

        .bupati-image-container {
            animation: float 4s ease-in-out infinite;
        }

        /* Input icon animation */
        .ph-user-circle,
        .ph-lock {
            transition: all 0.3s ease;
        }

        .form-control:focus~.form-control-feedback-icon .ph-user-circle,
        .form-control:focus~.form-control-feedback-icon .ph-lock {
            transform: scale(1.1);
        }

        /* Responsive - Laptop & Tablet */
        @media (max-width: 1024px) {
            .login-container {
                max-width: 750px;
                grid-template-columns: 1fr 1.05fr;
            }

            .bupati-image-container {
                max-width: 160px;
            }

            .branding-title {
                font-size: 19px;
            }
        }

        /* Responsive - Mobile */
        @media (max-width: 768px) {
            .login-container {
                grid-template-columns: 1fr;
                max-width: 420px;
                border-radius: 16px;
            }

            .login-branding {
                padding: 30px 20px 20px;
                min-height: auto;
            }

            .bupati-image-container {
                max-width: 160px;
            }

            .branding-title {
                font-size: 18px;
                margin-top: 12px;
            }

            .branding-subtitle {
                font-size: 11px;
            }

            .login-form-container {
                padding: 30px 25px 35px;
            }

            .login-header h2 {
                font-size: 22px;
            }
        }

        /* Extra small screens */
        @media (max-width: 480px) {
            .page-content {
                padding: 10px;
            }

            .login-container {
                max-width: 100%;
            }

            .login-form-container {
                padding: 25px 20px 30px;
            }

            .form-control {
                padding: 10px 10px 10px 38px;
                font-size: 13px;
                height: 40px;
            }

            .btn-login {
                padding: 10px;
                font-size: 14px;
                height: 40px;
            }
        }
    </style>
</head>

<body>

    <!-- Page content -->
    <div class="page-content">

        <div class="login-container">
            <!-- Left Side - Branding & Image (Compact) -->
            <div class="login-branding">
                <div class="branding-content">
                    <div class="logo-container">
                        <img src="{{ URL::asset('/backend/assets/images/logo_toba.png') }}" alt="Logo Toba">
                    </div>

                    <!-- Bupati Image - Compact Wrapper -->
                    <div class="bupati-wrapper">
                        <div class="bupati-image-container">
                            <img src="{{ URL::asset('/backend/assets/images/bupati_toba.png') }}" alt="Bupati Toba"
                                class="bupati-image has-bg-removal">
                        </div>
                    </div>

                    <h1 class="branding-title">Sistem Informasi Dasawisma</h1>
                    <p class="branding-subtitle">
                        Kabupaten Toba<br>
                        Mewujudkan Pelayanan yang Lebih Baik
                    </p>
                </div>
            </div>
            <!-- Right Side - Login Form (Compact) -->
            <div class="login-form-container">
                <div class="login-header">
                    <h2>Selamat Datang</h2>
                    <p>Silahkan login untuk melanjutkan</p>
                </div>

                <!-- Tambahkan bagian ini di dalam form, tepat setelah <form> tag -->
                <form action="{{ route('login') }}" method="POST" id="loginForm">
                    @csrf

                    <!-- Display Validation Errors -->
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                            <ul class="mb-0" style="font-size: 13px; padding-left: 15px;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <div class="form-control-feedback">
                            <input type="email" class="form-control" id="email" name="email"
                                placeholder="Masukkan email Anda" required autocomplete="email">
                            <div class="form-control-feedback-icon">
                                <i class="ph-user-circle"></i>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <div class="form-control-feedback">
                            <input type="password" class="form-control" id="password" name="password"
                                placeholder="Masukkan password Anda" required autocomplete="current-password">
                            <div class="form-control-feedback-icon">
                                <i class="ph-lock"></i>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn-login">
                        <i class="ph-sign-in" style="margin-right: 6px; font-size: 16px;"></i>LOGIN
                    </button>

                    <div class="divider">
                        <span>Secure Login</span>
                    </div>

                    <p class="footer-text">
                        <i class="ph-shield-check" style="color: #14b8a6; margin-right: 4px;"></i>
                        Sistem Resmi Pemkab Toba
                    </p>
                </form>
            </div>
        </div>

    </div>
    <!-- /page content -->

    <!-- Core JS files -->
    <script src="{{ URL::asset('backend/assets/demo/demo_configurator.js') }}"></script>
    <script src="{{ URL::asset('backend/assets/js/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ URL::asset('backend/assets/js/app.js') }}"></script>

</body>

</html>
