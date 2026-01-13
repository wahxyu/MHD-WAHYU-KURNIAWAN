<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
   <title>Login - SIPK | Sistem Informasi Pemadam Kebakaran</title>

    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
      body {
    font-family: 'Inter', system-ui, sans-serif;
    background: linear-gradient(135deg, #8b0000 0%, #ff4500 50%, #ff8c00 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    padding: 1rem;
}

        
        /* Animated background */
  body::before {
    content: '';
    position: fixed;
    inset: 0;
    background:
        radial-gradient(circle at 20% 30%, rgba(255, 140, 0, 0.25), transparent 60%),
        radial-gradient(circle at 80% 70%, rgba(255, 69, 0, 0.25), transparent 60%),
        radial-gradient(circle at 50% 90%, rgba(139, 0, 0, 0.25), transparent 60%);
    animation: fireMove 18s linear infinite;
    pointer-events: none;
}

@keyframes fireMove {
    0% { transform: scale(1) translateY(0); }
    50% { transform: scale(1.05) translateY(-20px); }
    100% { transform: scale(1) translateY(0); }
}

        
    .login-container {
    max-width: 960px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    background: rgba(0, 0, 0, 0.45);
    backdrop-filter: blur(18px);
    border-radius: 28px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.6);
    overflow: hidden;
}

        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Left Side - Illustration */
   .login-left {
    background: linear-gradient(
        160deg,
        rgba(139, 0, 0, 0.9),
        rgba(255, 69, 0, 0.85)
    );
    padding: 3rem;
    color: white;
}

        
        .login-left::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .illustration {
            position: relative;
            z-index: 1;
            text-align: center;
        }
        
     .logo-big {
    width: 120px;
    height: 120px;
    background: radial-gradient(circle, #ffcc80, #ff6f00, #b71c1c);
    border-radius: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 4rem;
    box-shadow: 0 0 30px rgba(255, 69, 0, 0.9);
    animation: flamePulse 2.5s infinite;
}

@keyframes flamePulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.08); }
}

        
        .illustration h2 {
            color: white;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }
        
        .illustration p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1rem;
            line-height: 1.6;
            max-width: 300px;
            margin: 0 auto;
        }
        
        .features-mini {
            margin-top: 2rem;
            display: flex;
            gap: 1rem;
            justify-content: center;
        }
        
        .feature-mini {
            text-align: center;
        }
        
        .feature-mini-icon {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin: 0 auto 0.5rem;
        }
        
        .feature-mini p {
            color: white;
            font-size: 0.8rem;
            margin: 0;
        }
        
        /* Right Side - Form */
       .login-right {
    background: #fff;
    padding: 3rem;
}

        
        .login-header {
            margin-bottom: 2rem;
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #667eea;
            text-decoration: none;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }
        
        .back-link:hover {
            transform: translateX(-5px);
            color: #764ba2;
        }
        
        .login-header h1 {
            font-size: 2rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }
        
        .login-header p {
            color: #718096;
            font-size: 0.95rem;
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            color: #4a5568;
            font-weight: 600;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        
        .form-input {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: white;
        }
        
      .form-input:focus {
    border-color: #ff5722;
    box-shadow: 0 0 0 3px rgba(255, 87, 34, 0.2);
}

        
        .form-input.is-invalid {
            border-color: #fc8181;
        }
        
        .invalid-feedback {
            color: #fc8181;
            font-size: 0.85rem;
            margin-top: 0.5rem;
            display: block;
        }
        
        .form-check {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }
        
        .form-check-input {
            width: 18px;
            height: 18px;
            border: 2px solid #cbd5e0;
            border-radius: 4px;
            cursor: pointer;
        }
        
        .form-check-label {
            color: #4a5568;
            font-size: 0.9rem;
            cursor: pointer;
        }
        
     .btn-login {
    background: linear-gradient(135deg, #d32f2f, #ff6f00);
    box-shadow: 0 10px 25px rgba(211, 47, 47, 0.6);
}

.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 35px rgba(255, 87, 34, 0.8);
}
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .forgot-password {
            text-align: center;
            margin-top: 1.5rem;
        }
        
        .forgot-password a {
            color: #667eea;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }
        
        .forgot-password a:hover {
            color: #764ba2;
            text-decoration: underline;
        }
        
        .register-link {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e2e8f0;
            color: #718096;
            font-size: 0.9rem;
        }
        
        .register-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            margin-left: 0.25rem;
        }
        
        .register-link a:hover {
            text-decoration: underline;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .login-container {
                grid-template-columns: 1fr;
                max-width: 450px;
            }
            
            .login-left {
                display: none;
            }
            
            .login-right {
                padding: 2rem;
            }
            
            .login-header h1 {
                font-size: 1.75rem;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 0.5rem;
            }
            
            .login-right {
                padding: 1.5rem;
            }
            
            .login-header h1 {
                font-size: 1.5rem;
            }
        }

        body::before,
            .login-left::before {
            pointer-events: none !important;
        }

    </style>
</head>
<body>
    <div class="login-container">
        <!-- Left Side - Illustration -->
        <div class="login-left">
            <div class="illustration">
                <div class="logo-big">🔥</div>
             <h2>Selamat Datang Kembali!</h2>
             <p>Kelola laporan kebakaran dan data pemadam secara efisien dan terintegrasi</p>

                
                <div class="features-mini">
                    <div class="feature-mini">
                        <div class="feature-mini-icon">🔒</div>
                        <p>Aman</p>
                    </div>
                    <div class="feature-mini">
                        <div class="feature-mini-icon">⚡</div>
                        <p>Cepat</p>
                    </div>
                    <div class="feature-mini">
                        <div class="feature-mini-icon">📊</div>
                        <p>Akurat</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Side - Login Form -->
        <div class="login-right">
            <div class="login-header">
                <a href="{{ url('/') }}" class="back-link">
                    ← Kembali ke Beranda
                </a>
              <h1>Login SIPK</h1>
              <p>Masukkan akun Anda untuk mengakses Sistem Informasi Pemadam Kebakaran</p>

            </div>
            
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <!-- Email Input -->
                <div class="form-group">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input 
                        id="email" 
                        type="email" 
                        class="form-input @error('email') is-invalid @enderror" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required 
                        autocomplete="email" 
                        autofocus
                        placeholder="nama@email.com"
                    >
                    @error('email')
                        <span class="invalid-feedback">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                
                <!-- Password Input -->
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input 
                        id="password" 
                        type="password" 
                        class="form-input @error('password') is-invalid @enderror" 
                        name="password" 
                        required 
                        autocomplete="current-password"
                        placeholder="Masukkan password Anda"
                    >
                    @error('password')
                        <span class="invalid-feedback">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                
                <!-- Remember Me -->
                <div class="form-check">
                    <input 
                        class="form-check-input" 
                        type="checkbox" 
                        name="remember" 
                        id="remember" 
                        {{ old('remember') ? 'checked' : '' }}
                    >
                    <label class="form-check-label" for="remember">
                        Ingat Saya
                    </label>
                </div>
                
                <!-- Submit Button -->
                <button type="submit" class="btn-login">
                    Masuk
                </button>
                
                <!-- Forgot Password -->
                @if (Route::has('password.request'))
                    <div class="forgot-password">
                        <a href="{{ route('password.request') }}">
                            Lupa Password?
                        </a>
                    </div>
                @endif
                
                <!-- Register Link -->
                @if (Route::has('register'))
                    <div class="register-link">
                        Belum punya akun?
                        <a href="{{ route('register') }}">Daftar Sekarang</a>
                    </div>
                @endif
            </form>
        </div>
    </div>
</body>
</html>