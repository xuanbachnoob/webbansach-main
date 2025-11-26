@extends('layouts.app')

@section('content')
@push('styles')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        overflow-x: hidden;
    }

    .auth-wrapper {
        min-height: 100vh;
        display: flex;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        position: relative;
        overflow: hidden;
    }

    .auth-wrapper::before {
        content: '';
        position: absolute;
        width: 500px;
        height: 500px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        top: -250px;
        right: -250px;
        animation: float 6s ease-in-out infinite;
    }

    .auth-wrapper::after {
        content: '';
        position: absolute;
        width: 400px;
        height: 400px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        bottom: -200px;
        left: -200px;
        animation: float 8s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }

    .auth-container {
        display: flex;
        width: 100%;
        max-width: 1200px;
        margin: auto;
        padding: 20px;
        gap: 40px;
        align-items: center;
        position: relative;
        z-index: 1;
    }

    .auth-left {
        flex: 1;
        color: white;
        padding: 40px;
    }

    .auth-left h1 {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 20px;
        line-height: 1.2;
    }

    .auth-left p {
        font-size: 1.2rem;
        opacity: 0.9;
        margin-bottom: 30px;
    }

    .feature-list {
        list-style: none;
        margin-top: 40px;
    }

    .feature-list li {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
        font-size: 1.1rem;
    }

    .feature-icon {
        width: 50px;
        height: 50px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(10px);
    }

    .feature-icon i {
        font-size: 1.5rem;
    }

    .auth-right {
        flex: 1;
        max-width: 480px;
    }

    .reset-card {
        background: white;
        border-radius: 24px;
        padding: 48px 40px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }

    .reset-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .reset-header h2 {
        font-size: 2rem;
        font-weight: 800;
        color: #1a202c;
        margin-bottom: 8px;
    }

    .reset-header p {
        color: #718096;
        font-size: 0.95rem;
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-label {
        display: block;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }

    .form-input {
        width: 100%;
        padding: 14px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s;
        background: #f7fafc;
    }

    .form-input:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .btn-reset {
        width: 100%;
        padding: 16px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 12px;
        color: white;
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-reset:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
    }

    .back-link {
        text-align: center;
        margin-top: 24px;
        color: #718096;
        font-size: 0.95rem;
    }

    .back-link a {
        color: #667eea;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .back-link a:hover {
        color: #764ba2;
    }

    .error-message {
        color: #e53e3e;
        font-size: 0.85rem;
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    @media (max-width: 968px) {
        .auth-container {
            flex-direction: column;
        }
        
        .auth-left {
            text-align: center;
        }

        .auth-left h1 {
            font-size: 2.5rem;
        }

        .feature-list {
            display: none;
        }
    }

    @media (max-width: 576px) {
        .reset-card {
            padding: 32px 24px;
        }

        .reset-header h2 {
            font-size: 1.5rem;
        }
    }
</style>
@endpush

<div class="auth-wrapper">
    <div class="auth-container">
        <!-- Left Side -->
        <div class="auth-left">
            <h1>Đặt lại mật khẩu</h1>
            <p>Tạo mật khẩu mới để bảo vệ tài khoản của bạn</p>
            
            <ul class="feature-list">
                <li>
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <span>Bảo mật tài khoản tối đa</span>
                </li>
                <li>
                    <div class="feature-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <span>Mật khẩu được mã hóa an toàn</span>
                </li>
                <li>
                    <div class="feature-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <span>Truy cập nhanh chóng sau khi đặt lại</span>
                </li>
            </ul>
        </div>

        <!-- Right Side - Reset Password Form -->
        <div class="auth-right">
            <div class="reset-card">
                <div class="reset-header">
                    <h2>Đặt lại mật khẩu</h2>
                    <p>Nhập mật khẩu mới của bạn</p>
                </div>

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="form-group">
                        <label class="form-label" for="email">Email</label>
                        <input id="email" 
                               type="email" 
                               class="form-input @error('email') is-invalid @enderror" 
                               name="email" 
                               value="{{ $email ?? old('email') }}" 
                               required 
                               autocomplete="email" 
                               autofocus 
                               placeholder="your@email.com">
                        @error('email')
                            <span class="error-message">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password">Mật khẩu mới</label>
                        <input id="password" 
                               type="password" 
                               class="form-input @error('password') is-invalid @enderror" 
                               name="password" 
                               required 
                               autocomplete="new-password" 
                               placeholder="••••••••">
                        @error('password')
                            <span class="error-message">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password-confirm">Xác nhận mật khẩu mới</label>
                        <input id="password-confirm" 
                               type="password" 
                               class="form-input" 
                               name="password_confirmation" 
                               required 
                               autocomplete="new-password" 
                               placeholder="••••••••">
                    </div>

                    <button type="submit" class="btn-reset">
                        Đặt lại mật khẩu
                    </button>
                </form>

                <div class="back-link">
                    <a href="{{ route('login') }}">
                        <i class="fas fa-arrow-left"></i> Quay lại đăng nhập
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection