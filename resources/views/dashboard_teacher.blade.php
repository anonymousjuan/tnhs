@extends('layouts.app')

@section('title', 'Teacher Dashboard')

@section('content')
<div class="dashboard-bg min-vh-100 d-flex flex-column justify-content-start">

    <div class="container py-5">

        {{-- Header --}}
        <div class="text-center mb-5">
            <h1 class="fw-bold text-white">Welcome, {{ auth()->user()->name }}!</h1>
            <p class="text-white fs-5">Your role: <strong>{{ auth()->user()->role }}</strong></p>
        </div>

        {{-- Summary Cards --}}
        <div class="row g-4 justify-content-center">

            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card shadow-lg rounded-4 glass-card text-center">
                    <div class="card-body d-flex flex-column justify-content-center align-items-center">
                        <i class="bi bi-people-fill fs-1 mb-3"></i>
                        <h5 class="card-title">Students</h5>
                        <p class="card-text display-6 fw-bold">{{ $totalStudents }}</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card shadow-lg rounded-4 glass-card text-center">
                    <div class="card-body d-flex flex-column justify-content-center align-items-center">
                        <i class="bi bi-person-badge-fill fs-1 mb-3"></i>
                        <h5 class="card-title">Parents</h5>
                        <p class="card-text display-6 fw-bold">{{ $totalParents }}</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card shadow-lg rounded-4 glass-card text-center">
                    <div class="card-body d-flex flex-column justify-content-center align-items-center">
                        <i class="bi bi-building fs-1 mb-3"></i>
                        <h5 class="card-title">Classes</h5>
                        <p class="card-text display-6 fw-bold">{{ $totalClasses }}</p>
                    </div>
                </div>
            </div>

        </div>

        {{-- Quick Action --}}
        <div class="text-center mt-5">
            <a href="{{ route('classes.index') }}" class="btn btn-light btn-lg fw-bold rounded-pill shadow-sm action-btn">
                Manage Classes
            </a>
        </div>

    </div>
</div>

{{-- Custom CSS --}}
<style>
/* Background gradient with subtle pattern */
.dashboard-bg {
    background: linear-gradient(135deg, #800000 0%, #c06060 100%);
    min-height: 100vh;
    padding-top: 100px;
    padding-bottom: 60px;
    position: relative;
    overflow: hidden;
}
/* Center the main dashboard content and make it narrower */
.dashboard-bg > .container {
    max-width: 1000px;  /* controls the outer box width */
    background: rgba(255, 255, 255, 0.05); /* subtle overlay */
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

/* Optional floating shapes for design */
.dashboard-bg::before {
    content: '';
    position: absolute;
    width: 500px;
    height: 500px;
    background: rgba(255,255,255,0.05);
    border-radius: 50%;
    top: -100px;
    left: -100px;
    transform: rotate(45deg);
}

.dashboard-bg::after {
    content: '';
    position: absolute;
    width: 400px;
    height: 400px;
    background: rgba(255,255,255,0.05);
    border-radius: 50%;
    bottom: -50px;
    right: -50px;
}

/* Frosted glass effect on cards */
.glass-card {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px) saturate(180%);
    border: 1px solid rgba(255,255,255,0.2);
    min-height: 250px;
    transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.5s ease;
}

.glass-card:hover {
    transform: translateY(-5px) scale(1.02);
    box-shadow: 0 12px 30px rgba(0,0,0,0.35);
    background: rgba(255, 255, 255, 0.2);
}

/* Card text & icons */
.card-title {
    font-weight: 700;
    color: #fff;
}

.card-text {
    font-weight: 700;
    font-size: 2rem;
    color: #fff;
}

.card i {
    color: #ffe6e6;
}

/* Quick action button hover effect */
.action-btn {
    transition: all 0.3s ease;
    background: #ffe6e6;
    color: #800000;
}

.action-btn:hover {
    background: #fff;
    color: #c06060;
    transform: translateY(-3px);
}
</style>

{{-- Bootstrap Icons --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endsection