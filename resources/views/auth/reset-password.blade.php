@extends('layouts.auth') 
@section('title', 'Reset Password - Beauty Blush Salon')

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
    font-size: 2rem; color: #c8506e;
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
}

.form-label {
    font-weight: 600;
    color: #444;
    font-size: 0.875rem;
}

.form-control {
    border: 2px solid #f0f0f0;
    border-radius: 12px;
    padding: 12px 15px;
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
    border-radius: 12px; padding: 14px;
    font-size: 1rem; font-weight: 600;
    width: 100%; transition: all 0.3s; cursor: pointer;
}

.btn-auth:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(200,80,110,0.4);
}

.password-strength {
    height: 4px;
    border-radius: 2px;
    margin-top: 8px;
    transition: all 0.3s;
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
                        <i class="fas fa-key"></i>
                    </div>

                    <h3 class="auth-title">Reset Password</h3>
                    <p class="auth-subtitle">Enter your new password below</p>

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

                    <form action="{{ route('password.reset.post') }}" method="POST">
                        @csrf

                        <input type="hidden" name="token" value="{{ $token }}">
                        <input type="hidden" name="email" value="{{ $email }}">

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email"
                                   class="form-control"
                                   value="{{ $email }}"
                                   disabled
                                   style="background:#f9fafb;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <div class="password-wrapper">
                                <input type="password"
                                       name="password"
                                       id="newPass"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Min 8 characters"
                                       onkeyup="checkStrength()"
                                       required>
                                <button type="button" class="eye-btn"
                                        onclick="togglePassword('newPass', 'eye1')">
                                    <i class="fas fa-eye" id="eye1"></i>
                                </button>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="password-strength" id="strengthBar"
                                 style="background:#e5e7eb;"></div>
                            <small id="strengthText" style="font-size:0.75rem; color:#888;"></small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Confirm New Password</label>
                            <div class="password-wrapper">
                                <input type="password"
                                       name="password_confirmation"
                                       id="confirmPass"
                                       class="form-control"
                                       placeholder="Repeat new password"
                                       required>
                                <button type="button" class="eye-btn"
                                        onclick="togglePassword('confirmPass', 'eye2')">
                                    <i class="fas fa-eye" id="eye2"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn-auth">
                            <i class="fas fa-check me-2"></i>
                            Reset Password
                        </button>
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

function checkStrength() {
    const pass = document.getElementById('newPass').value;
    const bar  = document.getElementById('strengthBar');
    const text = document.getElementById('strengthText');

    if (pass.length === 0) {
        bar.style.background = '#e5e7eb';
        text.textContent = '';
        return;
    }

    let strength = 0;
    if (pass.length >= 8) strength++;
    if (/[A-Z]/.test(pass)) strength++;
    if (/[0-9]/.test(pass)) strength++;
    if (/[^A-Za-z0-9]/.test(pass)) strength++;

    const colors = ['#ef4444', '#f59e0b', '#10b981', '#10b981'];
    const labels = ['Weak', 'Fair', 'Good', 'Strong'];
    const widths = ['25%', '50%', '75%', '100%'];

    bar.style.background = colors[strength - 1] || '#e5e7eb';
    bar.style.width = widths[strength - 1] || '0%';
    text.textContent = labels[strength - 1] || '';
    text.style.color = colors[strength - 1] || '#888';
}
</script>
@endsection