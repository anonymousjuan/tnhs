<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TNHS Attendance System - @yield('title')</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
    body {
        background: linear-gradient(135deg, #803333 0%, #c0a899 100%);
        min-height: 100vh;
        font-family: Arial, sans-serif;
    }

    /* Top navbar maroon */
    .navbar-maroon {
        background-color: #803333;
    }
    .navbar-maroon .nav-link,
    .navbar-maroon .navbar-brand,
    .navbar-maroon .dropdown-toggle {
        color: #f8f8f8;
    }
    .navbar-maroon .nav-link:hover,
    .navbar-maroon .dropdown-item:hover {
        color: #f0d6b1;
    }

    .navbar-brand img { width: 80px; height: 80px; margin-right: 10px; }
    .navbar-brand span { font-size: 1.2rem; font-weight: 600; color: #f8f8f8; }

    /* Secondary navbar plain */
    .navbar-secondary {
        background-color: #f8f8f8; /* plain white */
        border-radius: 0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        padding: 8px 15px;
        margin-bottom: 20px;
    }

    .navbar-secondary .navbar-nav {
        margin: 0 auto;
    }

    .navbar-secondary .nav-link {
        font-weight: 600;
        color: #333;
        transition: color 0.3s ease;
    }
    .navbar-secondary .nav-link:hover {
        color: #803333;
    }

    .navbar-secondary .nav-item {
        position: relative;
    }
    .navbar-secondary .dropdown-menu {
        position: absolute;
        z-index: 1100 !important;
        background-color: #fff; /* plain white dropdown */
        border-radius: 5px;
        border: 1px solid rgba(200,200,200,0.4);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        min-width: 200px;
    }
    .navbar-secondary .dropdown-item {
        color: #333;
        padding: 8px 15px;
    }
    .navbar-secondary .dropdown-item:hover {
        color: #803333;
        background-color: #f0f0f0;
    }

    /* Main content box plain */
    .content-box {
        background-color: #fff; /* plain white */
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        padding: 30px;
        margin-bottom: 40px;
        color: #333;
    }

    /* Dashboard cards */
    .glass-card {
        background-color: #fff;
        border-radius: 12px;
        border: 1px solid rgba(200,200,200,0.4);
        min-height: 250px;
        text-align: center;
        padding: 20px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .glass-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }
    .card-title { font-weight: 700; color: #333; }
    .card-text { font-weight: 700; font-size: 2rem; color: #333; }
    .card i { color: #805555; }

    /* Quick action button */
    .action-btn {
        background: #e6e0d8;
        color: #803333;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .action-btn:hover {
        background: #fff;
        color: #c06060;
        transform: translateY(-2px);
    }
</style>
</head>
<body>

<!-- TOP NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-maroon">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('dashboard') }}">
            <img src="{{ asset('images/logo.jpg') }}" alt="TNHS Logo">
            <span>Tagudin National High School Attendance</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
            <ul class="navbar-nav">
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            {{ auth()->user()->name }} ({{ auth()->user()->role }})
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @if(auth()->user()->role == 'teacher')
                                <li><a class="dropdown-item" href="{{ route('account.manage') }}">Manage Account</a></li>
                            @endif
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="m-0">
                                    @csrf
                                    <button class="dropdown-item text-danger">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link text-white" href="{{ route('login') }}">Login</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<!-- SECONDARY MENU -->
@if(auth()->check())
<nav class="navbar navbar-expand-lg navbar-secondary shadow-sm mb-4">
    <div class="container-fluid">
        <ul class="navbar-nav mx-auto">
            <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
            @if(auth()->user()->role == 'admin')
                <li class="nav-item"><a class="nav-link" href="{{ route('students.index') }}">Students</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('parents.index') }}">Parents</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('classes.index') }}">Classes</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Reports</a>
                    <ul class="dropdown-menu">
                        @foreach(['January','February','March','April','May','June','July','August','September','October','November','December'] as $month)
                            <li><a class="dropdown-item" href="{{ route('reports.monthly', $month) }}">{{ $month }} 2026</a></li>
                        @endforeach
                    </ul>
                </li>
            @elseif(auth()->user()->role == 'teacher')
                <li class="nav-item"><a class="nav-link" href="{{ route('classes.index') }}">Classes</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Reports</a>
                    <ul class="dropdown-menu">
                        @foreach(['January','February','March','April','May','June','July','August','September','October','November','December'] as $month)
                            <li><a class="dropdown-item" href="{{ route('reports.monthly', $month) }}">{{ $month }} 2026</a></li>
                        @endforeach
                    </ul>
                </li>
            @endif
        </ul>
    </div>
</nav>
@endif

<!-- MAIN CONTENT -->
<div class="container mt-4">
    <div class="content-box">
        @if(session('success') || session('error'))
        <div id="global-alert" 
             class="alert {{ session('success') ? 'alert-success' : 'alert-danger' }} text-center">
            {{ session('success') ?? session('error') }}
        </div>
    
        <script>
            setTimeout(function () {
                let alertBox = document.getElementById('global-alert');
                if (alertBox) {
                    alertBox.style.transition = "opacity 0.4s ease";
                    alertBox.style.opacity = "0";
                    setTimeout(() => alertBox.remove(), 400);
                }
            }, 1000); // 1 second
        </script>
    @endif
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>