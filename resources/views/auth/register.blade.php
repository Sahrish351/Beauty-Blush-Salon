@extends('layouts.auth') 
@section('title', 'Register - Beauty Blush Salon')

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
    padding: 40px;
    width: 100%;
    max-width: 550px;
    margin: 0 auto;
}

.auth-logo {
    text-align: center;
    margin-bottom: 25px;
}

.auth-logo h2 {
    font-family: 'Playfair Display', serif;
    font-size: 1.8rem;
    color: #1a1a2e;
}

.auth-logo h2 span { color: #c8506e; }

.auth-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    font-weight: 700;
    color: #1a1a2e;
    text-align: center;
    margin-bottom: 5px;
}

.auth-subtitle {
    color: #888;
    font-size: 0.875rem;
    text-align: center;
    margin-bottom: 25px;
}

.form-label {
    font-weight: 600;
    color: #444;
    font-size: 0.875rem;
}

.form-control {
    border: 2px solid #f0f0f0;
    border-radius: 12px;
    padding: 11px 15px;
    transition: all 0.3s;
}

.form-control:focus {
    border-color: #c8506e;
    box-shadow: 0 0 0 0.2rem rgba(200,80,110,0.15);
}

.password-wrapper { position: relative; }
.password-wrapper .form-control { padding-right: 45px; }

.eye-btn {
    position: absolute;
    right: 12px; top: 50%;
    transform: translateY(-50%);
    background: none; border: none;
    color: #aaa; cursor: pointer;
    padding: 5px; transition: color 0.3s;
}

.eye-btn:hover { color: #c8506e; }

.btn-auth {
    background: linear-gradient(135deg, #c8506e, #8b2252);
    color: white; border: none;
    border-radius: 12px; padding: 13px;
    font-size: 1rem; font-weight: 600;
    width: 100%; transition: all 0.3s; cursor: pointer;
}

.btn-auth:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(200,80,110,0.4);
}

.login-link {
    text-align: center;
    font-size: 0.9rem;
    color: #888;
    margin-top: 15px;
}

.login-link a {
    color: #c8506e;
    font-weight: 600;
    text-decoration: none;
}
</style>
@endsection

@section('content')
<div class="auth-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="auth-card">

                    <div class="auth-logo">
                        <h2>Beauty <span>Blush</span> Salon</h2>
                    </div>

                    <h3 class="auth-title">Create Account</h3>
                    <p class="auth-subtitle">Join us and start booking your beauty services</p>

                    @if($errors->any())
                        <div class="alert alert-danger border-0 rounded-3 mb-3">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('register.post') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text"
                                       name="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       placeholder="Your full name"
                                       value="{{ old('name') }}"
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text"
                                       name="phone"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       placeholder="+92 300 1234567"
                                       value="{{ old('phone') }}"
                                       required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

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

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password</label>
                                <div class="password-wrapper">
                                    <input type="password"
                                           name="password"
                                           id="pass1"
                                           class="form-control @error('password') is-invalid @enderror"
                                           placeholder="Min 8 characters"
                                           required>
                                    <button type="button" class="eye-btn"
                                            onclick="togglePassword('pass1', 'eye1')">
                                        <i class="fas fa-eye" id="eye1"></i>
                                    </button>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirm Password</label>
                                <div class="password-wrapper">
                                    <input type="password"
                                           name="password_confirmation"
                                           id="pass2"
                                           class="form-control"
                                           placeholder="Repeat password"
                                           required>
                                    <button type="button" class="eye-btn"
                                            onclick="togglePassword('pass2', 'eye2')">
                                        <i class="fas fa-eye" id="eye2"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="terms" required>
                                <label class="form-check-label" for="terms" style="font-size:0.875rem;">
                                    I agree to the
                                    <a href="#" style="color:#c8506e;">Terms & Conditions</a>
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn-auth">
                            <i class="fas fa-user-plus me-2"></i>Create Account
                        </button>

                        <div class="login-link">
                            Already have an account?
                            <a href="{{ route('login') }}">Login Here</a>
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