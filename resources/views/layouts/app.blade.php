<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Perpustakaan Digital')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="{{ asset('css/perpus.css') }}" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f7f8fa;
            margin: 0;
        }

        .content {
            margin-left: 240px;
            padding: 30px;
            padding-top: 80px;
        }

        .topbar {
            position: fixed;
            top: 0;
            left: 240px;
            width: calc(100% - 240px);
            background-color: #1e3a8a;
            color: white;
            padding: 15px 30px;
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1001;
        }

        .logout-btn {
            background: #1e3a8a;
            color: white;
            padding: 8px 16px;
            border-radius: 5px;
            text-decoration: none;
            transition: 0.3s;
            font-size: 14px;
        }

        .logout-btn:hover {
            background-color: #1e40af;
        }

        /* Auth pages styling */
        .auth-page {
            margin-left: 0 !important;
            min-height: 100vh;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            overflow: hidden;
            max-width: 450px;
            width: 100%;
            border: 1px solid #e9ecef;
        }

        .auth-header {
            background: #0d1b2a;
            color: white;
            padding: 30px 40px;
            text-align: center;
        }

        .auth-header h4 {
            color: white !important;
        }

        .auth-header p {
            color: white !important;
        }

        .auth-header h4 {
            margin: 0;
            font-weight: 600;
            font-size: 24px;
        }

        .auth-header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
            font-size: 14px;
        }

        .auth-body {
            padding: 40px;
        }

        .form-floating {
            margin-bottom: 20px;
        }

        .form-floating label {
            font-size: 14px;
            font-weight: 500;
        }

        .btn-auth {
            background: #0d1b2a;
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-weight: 600;
            font-size: 16px;
            width: 100%;
            transition: background-color 0.3s ease;
            color: white !important;
        }

        .btn-auth:hover {
            background: #162d54;
            color: white !important;
        }

        .auth-footer {
            text-align: center;
            padding: 20px 40px;
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
        }

        .auth-footer a {
            color: #0d1b2a;
            text-decoration: none;
            font-weight: 500;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .content {
                margin-left: 0;
                padding-top: 60px;
            }

            .topbar {
                left: 0;
                width: 100%;
            }

            .auth-body {
                padding: 30px 20px;
            }

            .auth-header {
                padding: 25px 20px;
            }
        }
    </style>
</head>
<body>
    @if(request()->is('login') || request()->is('register'))
        <div class="auth-page">
            <div class="auth-card">
                <div class="auth-header">
                    <h4>{{ request()->is('login') ? 'Selamat Datang :3' : 'Daftar Akun Baru' }}</h4>
                    <p>{{ request()->is('login') ? 'Masuk ke akun perpustakaan digitalmu' : 'Lengkapi data dirimu untuk melanjutkan' }}</p>
                </div>
                <div class="auth-body">
                    @yield('content')
                </div>
                <div class="auth-footer">
                    @if(request()->is('login'))
                        <small class="text-secondary">Belum punya akun?
                            <a href="{{ route('register') }}"> Daftar Sekarang</a>
                        </small>
                    @else
                        <small class="text-secondary">Sudah punya akun?
                            <a href="{{ route('login') }}"> Login Sekarang</a>
                        </small>
                    @endif
                </div>
            </div>
        </div>
    @else
        <div class="content">
            <div class="topbar">
                <span>Perpustakaan Digital</span>
                @auth
                    <a href="{{ route('logout') }}" class="logout-btn"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                @endauth
            </div>

            <main class="py-4">
                @yield('content')
            </main>
        </div>
    @endif

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
