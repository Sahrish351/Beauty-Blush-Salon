@extends('layouts.auth') 
@section('title', 'Forgot Password - Beauty Blush Salon')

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

.auth-icon {
    width: 80px; height: 80px;
    background: linear-gradient(135deg, #fff0f3, #fce4ec);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 25px;
    font-size: 2rem;
    color: #c8506e;
}

.auth-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.6rem;
    font-weight: 700;
    color: #1a1a2e;
    text-align: center;
    margin-bottom: 8px;
}

.auth-subtitle {
    color: #888;
    font-size: 0.875rem;
    text-align: center;
    margin-bottom: 30px;
    line-height: 1.6;
}

.form-label {
    font-weight: 600;
    color: #444;
    font-size: 0.875rem;
}

.form-control {
    border: 2px solid #f0f0f0;
    border-radius: 12px;
    padding: 13px 15px;
    transition: all 0.3s;
}

.form-control:focus {
    border-color: #c8506e;
    box-shadow: 0 0 0 0.2rem rgba(200,80,110,0.15);
}

.btn-auth {
    background: linear-gradient(135deg, #c8506e, #8b2252);
    color: white; border: none;
    border-radius: 12px; padding: 14px;
    font-size: 1rem; font-weight: 600;
    width: 100%; transition: all 0.3s; cursor: pointer;
}

.btn-auth:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(200,80,110,0.4);
}

.back-link {
    text-align: center;
    margin-top: 20px;
    font-size: 0.875rem;
}

.back-link a {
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
            <div class="col-lg-5 col-md-7">
                <div class="auth-card">

                    <div class="auth-icon">
                        <i class="fas fa-lock"></i>
                    </div>

                    <h3 class="auth-title">Forgot Password?</h3>
                    <p class="auth-subtitle">
                        Enter your email address and we'll send you a link to reset your password.
                    </p>

                    @if(session('success'))
                        <div class="alert alert-success border-0 rounded-3 mb-4">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger border-0 rounded-3 mb-4">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            {{ session('error') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger border-0 rounded-3 mb-4">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('password.forgot.post') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label">Email Address</label>
                            <input type="email"
                                   name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="Enter your registered email"
                                   value="{{ old('email') }}"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn-auth">
                            <i class="fas fa-paper-plane me-2"></i>
                            Send Reset Link
                        </button>
                    </form>

                    <div class="back-link">
                        <a href="{{ route('login') }}">
                            <i class="fas fa-arrow-left me-1"></i>Back to Login
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection