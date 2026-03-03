<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password - TNHS Attendance</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color:#f4f6f9;">

<div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="card shadow-lg" style="width: 400px;">
        <div class="card-body p-4">

            <!-- Logo -->
            <div class="text-center mb-3">
                <img src="{{ asset('images/logo.jpg') }}" alt="TNHS Logo" style="width: 80px; height: 80px; object-fit: cover;">
            </div>

            <div class="text-center mb-4">
                <h4 class="fw-bold">Forgot Password</h4>
                <p class="text-muted mb-0">Enter your email to reset your password</p>
            </div>

            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required autofocus>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary">Send Password Reset Link</button>
                </div>

                <div class="text-center">
                    <a href="{{ route('login') }}">Back to Login</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>