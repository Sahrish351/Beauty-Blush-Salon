@extends('layouts.auth')  
@section('title', 'Login - Beauty Blush Salon')

@section('styles')
<style>
.auth-page {
    min-height: 100vh;
    background: linear-gradient(135deg, #fdf2f5 0%, #fce4ec 100%);
    display: flex;
    align-items: center;
    padding: 100px 0 60px;
}

.auth-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(200,80,110,0.15);
    padding: 50px 40px;
    width: 100%;
    max-width: 480px;
    margin: 0 auto;
}

.auth-logo {
    text-align: center;
    margin-bottom: 30px;
}

.auth-logo h2 {
    font-family: 'Playfair Display', serif;
    font-size: 1.8rem;
    color: #1a1a2e;
}

.auth-logo h2 span { color: #c8506e; }

.auth-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.6rem;
    font-weight: 700;
    color: #1a1a2e;
    margin-bottom: 5px;
    text-align: center;
}

.auth-subtitle {
    color: #888;
    font-size: 0.9rem;
    text-align: center;
    margin-bottom: 30px;
}

.form-label {
    font-weight: 600;
    color: #444;
    font-size: 0.875rem;
    margin-bottom: 6px;
}

.form-control {
    border: 2px solid #f0f0f0;
    border-radius: 12px;
    padding: 12px 15px;
    font-size: 0.95rem;
    transition: all 0.3s;
}

.form-control:focus {
    border-color: #c8506e;
    box-shadow: 0 0 0 0.2rem rgba(200,80,110,0.15);
}

.password-wrapper {
    position: relative;
}

.password-wrapper .form-control {
    padding-right: 45px;
}

.eye-btn {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #aaa;
    cursor: pointer;
    padding: 5px;
    transition: color 0.3s;
}

.eye-btn:hover { color: #c8506e; }

.btn-auth {
    background: linear-gradient(135deg, #c8506e, #8b2252);
    color: white;
    border: none;
    border-radius: 12px;
    padding: 14px;
    font-size: 1rem;
    font-weight: 600;
    width: 100%;
    transition: all 0.3s;
    cursor: pointer;
}

.btn-auth:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(200,80,110,0.4);
}

.forgot-link {
    color: #c8506e;
    font-size: 0.85rem;
    text-decoration: none;
    font-weight: 500;
}

.forgot-link:hover { text-decoration: underline; }

.divider {
    text-align: center;
    position: relative;
    margin: 20px 0;
    color: #aaa;
    font-size: 0.85rem;
}

.divider::before {
    content: '';
    position: absolute;
    top: 50%; left: 0; right: 0;
    height: 1px;
    background: #eee;
}

.divider span {
    background: white;
    padding: 0 15px;
    position: relative;
}

.register-link {
    text-align: center;
    font-size: 0.9rem;
    color: #888;
}

.register-link a {
    color: #c8506e;
    font-weight: 600;
    text-decoration: none;
}

.register-link a:hover { text-decoration: underline; }
</style>
@endsection

@section('content')
<div class="auth-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="auth-card">

                    <!-- Logo -->
                    <div class="auth-logo">
                        <h2>Beauty <span>Blush</span> Salon</h2>
                    </div>

                    <h3 class="auth-title">Welcome Back!</h3>
                    <p class="auth-subtitle">Enter your credentials to continue</p>

                    @if($errors->any())
                        <div class="alert alert-danger border-0 rounded-3 mb-3">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            {{ $errors->first() }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger border-0 rounded-3 mb-3">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            {{ session('error') }}
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success border-0 rounded-3 mb-3">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email"
                                   name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="Enter your email"
                                   value="{{ old('email') }}"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Password</label>
                            <div class="password-wrapper">
                                <input type="password"
                                       name="password"
                                       id="passwordField"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Enter your password"
                                       required>
                                <button type="button" class="eye-btn" onclick="togglePassword('passwordField', 'eyeIcon1')">
                                    <i class="fas fa-eye" id="eyeIcon1"></i>
                                </button>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Forgot Password Link -->
                        <div class="text-end mb-4">
                            <a href="{{ route('password.forgot') }}" class="forgot-link">
                                Forgot Password?
                            </a>
                        </div>

                        <button type="submit" class="btn-auth mb-3">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </button>

                        <div class="divider"><span>Don't have an account?</span></div>

                        <div class="register-link mt-3">
                            <a href="{{ route('register') }}">
                                Create New Account →
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function togglePassword(fieldId, iconId) {
    const field = document.getElementById(fieldId);
    const icon  = document.getElementById(iconId);
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
@endsection