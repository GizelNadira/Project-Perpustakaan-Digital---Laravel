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
                    <div class="d-flex align-items-center gap-3">
                        <a href="{{ route('notifications.index') }}" class="text-white position-relative" title="Notifikasi" style="text-decoration:none;">
                            <i class="bi bi-bell" style="font-size:20px;"></i>
                            @php $unread = auth()->user()->unreadNotifications->count(); @endphp
                            @if($unread > 0)
                                <span class="position-absolute translate-middle badge rounded-pill bg-danger" style="top:0; left:16px; font-size:10px;">{{ $unread }}</span>
                            @endif
                        </a>
                        <a href="{{ route('logout') }}" class="logout-btn"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </div>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                @endauth
            </div>

            <main class="py-4">
                @if(session('success'))
                    <div class="container mb-3">
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                @endif
                @if(session('error'))
                    <div class="container mb-3">
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    @endif

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
