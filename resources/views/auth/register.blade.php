<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TNHS Attendance - Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('{{ asset("images/logo1.png") }}') no-repeat center center fixed;
            background-size: 900px;
        }

        /* Optional: Dark overlay for better readability */
        .overlay {
            background: rgba(0, 0, 0, 0.5);
            min-height: 100vh;
        }
    </style>
</head>
<body style="background-color:#f4f6f9;">

<div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="card shadow-lg" style="width: 400px; background-color: rgba(255, 255, 255, 0.8);">
        <div class="card-body p-4">

            <!-- LOGO -->
            <div class="text-center mb-3">
                <img src="{{ asset('images/logo.jpg') }}" 
                     alt="TNHS Logo" 
                     style="width: 90px; height: 90px; object-fit: cover;">
            </div>

            <div class="text-center mb-4">
                <h4 class="fw-bold">TNHS Attendance System</h4>
                <p class="text-muted mb-0">Create your account</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>

                <!-- Hidden Role (Auto Teacher) -->
                <input type="hidden" name="role" value="teacher">

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-success">Register</button>
                </div>

                <div class="mt-3 text-center">
                    <small>Already have an account? 
                        <a href="{{ route('login') }}">Login</a>
                    </small>
                </div>

            </form>
        </div>
    </div>
</div>

</body>
</html>