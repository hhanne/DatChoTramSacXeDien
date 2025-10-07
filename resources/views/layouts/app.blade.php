<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'EV Charging')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to bottom right, #d7e3fc, #edf2fb);
            font-family: 'Segoe UI', sans-serif;
            color: #1f3b73;
            min-height: 100vh;
        }

        .navbar {
            background-color: #82aaff !important;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .navbar a, .navbar span {
            color: #fff !important;
            font-weight: 500;
        }

        .card {
            background-color: #ffffff;
            border: none;
            border-radius: 15px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease-in-out;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        .btn-primary {
            background-color: #5e81f4;
            border: none;
        }

        .btn-primary:hover {
            background-color: #3c5fd8;
        }

        footer {
            margin-top: 30px;
            color: #7895cb;
            text-align: center;
        }
    </style>
</head>

<body class="p-4">

<!-- 🌐 Thanh điều hướng -->
<nav class="navbar navbar-expand-lg mb-4">
    <div class="container-fluid d-flex justify-content-between align-items-center">

        <!-- 🔋 Logo -->
        <a class="navbar-brand fw-bold text-white" href="{{ route('home') }}">
            ⚡ EV Charging
        </a>

        <!-- 👤 Khu vực người dùng -->
        <div class="d-flex align-items-center">
            @if(Auth::check())
                {{-- ✅ Đã đăng nhập --}}
                <a href="{{ route('user.profile') }}" class="text-white text-decoration-none me-3 fw-semibold">
                    <i class="bi bi-person-circle"></i>
                    {{ Auth::user()->hoten ?? Auth::user()->tendangnhap }}
                </a>

                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">
                        🚪 Đăng xuất
                    </button>
                </form>
            @else
                {{-- 🚫 Chưa đăng nhập --}}
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm me-2">
                    🔑 Đăng nhập
                </a>
                <a href="{{ route('register') }}" class="btn btn-light btn-sm text-primary">
                    📝 Đăng ký
                </a>
            @endif
        </div>
    </div>
</nav>

<!-- 📦 Nội dung chính -->
<div class="container">
    @yield('content')
</div>

<!-- ⚙️ Footer -->
<footer>
    <p>© {{ date('Y') }} EV Charging Station – All rights reserved ⚡</p>
</footer>

</body>
</html>
