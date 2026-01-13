<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'SI PEMADAM KEBAKARAN') }}</title>
        
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
        
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
           <style>
/* RESET */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', system-ui, sans-serif;
    background: linear-gradient(135deg, #7f0000 0%, #ff4500 100%);
    background-attachment: fixed;
    overflow-x: hidden;
    min-height: 100vh;
}

/* Efek api lembut */
body::before {
    content: '';
    position: fixed;
    inset: 0;
    background:
        radial-gradient(circle at 20% 30%, rgba(255, 140, 0, 0.25), transparent 45%),
        radial-gradient(circle at 80% 70%, rgba(255, 69, 0, 0.25), transparent 45%),
        radial-gradient(circle at 50% 50%, rgba(255, 215, 0, 0.15), transparent 55%);
    animation: fireMove 18s infinite alternate ease-in-out;
    z-index: -1;
}

@keyframes fireMove {
    0% { transform: scale(1) translateY(0); }
    100% { transform: scale(1.1) translateY(-20px); }
}

/* CONTAINER */
.container {
    width: 90%;
    max-width: 1200px;
    margin: auto;
    padding: 2rem;
}

/* CARD UTAMA */
.card {
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(18px);
    border-radius: 24px;
    padding: 3rem;
    box-shadow: 0 20px 40px rgba(0,0,0,.35);
    border: 1px solid rgba(255,255,255,.2);
    animation: fadeUp .8s ease;
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(25px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* HEADER */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 3rem;
    flex-wrap: wrap;
}

.logo {
    display: flex;
    align-items: center;
    gap: .75rem;
    font-size: 1.8rem;
    font-weight: 700;
    color: #fff;
}

.logo-icon {
    width: 46px;
    height: 46px;
    background: linear-gradient(135deg, #ff9800, #d32f2f);
    border-radius: 12px;
    display: grid;
    place-items: center;
    box-shadow: 0 6px 16px rgba(0,0,0,.4);
}

/* NAV */
.nav {
    display: flex;
    gap: 1rem;
}

/* BUTTON */
.btn {
    padding: .75rem 2.2rem;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    transition: .3s;
    border: none;
}

.btn-primary {
    background: linear-gradient(135deg, #ff6f00, #d50000);
    color: #fff;
    box-shadow: 0 8px 20px rgba(213,0,0,.5);
}

.btn-primary:hover {
    transform: translateY(-3px);
}

.btn-outline {
    color: #fff;
    border: 2px solid rgba(255,255,255,.5);
    background: transparent;
}

.btn-outline:hover {
    background: rgba(255,255,255,.15);
}

/* MAIN CONTENT */
.main-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    align-items: center;
}

.content-left h1 {
    font-size: 3rem;
    color: #fff;
    line-height: 1.2;
}

.gradient-text {
    background: linear-gradient(135deg, #ffd54f, #ff3d00);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.content-left p {
    margin-top: 1.5rem;
    font-size: 1.15rem;
    color: rgba(255,255,255,.9);
    line-height: 1.8;
}

/* FEATURE */
.features {
    margin-top: 2rem;
    display: grid;
    gap: 1rem;
}

.feature-item {
    display: flex;
    gap: 1rem;
    padding: 1rem 1.2rem;
    background: rgba(255,255,255,.12);
    border-radius: 14px;
    transition: .3s;
}

.feature-item:hover {
    transform: translateX(6px);
}

.feature-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #ff9800, #d50000);
    border-radius: 12px;
    display: grid;
    place-items: center;
    font-size: 1.5rem;
}

/* ILLUSTRATION */
.illustration {
    position: relative;
    height: 420px;
}

.floating-card {
    position: absolute;
    background: rgba(255,255,255,.18);
    backdrop-filter: blur(10px);
    border-radius: 18px;
    padding: 1.3rem;
    animation: float 6s ease-in-out infinite;
}

@keyframes float {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-18px); }
}

.floating-card:nth-child(1) { top: 0; left: 0; }
.floating-card:nth-child(2) { top: 35%; right: 10%; }
.floating-card:nth-child(3) { bottom: 0; left: 10%; }

/* RESPONSIVE */
@media(max-width: 900px) {
    .main-content {
        grid-template-columns: 1fr;
    }
    .content-left h1 {
        font-size: 2.2rem;
    }
}
</style>

        @endif
    </head>
    <body>

        <div class="container">
            <div class="card">
                <!-- Header -->
                <div class="header">
                    <div class="logo">
                        <div class="logo-icon">🚒</div>
                        <span>SIPK SUMATERA UTARA</span>
                    </div>
                    
                    @if (Route::has('login'))
                        <nav class="nav">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                                    Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-outline">
                                    Masuk
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="btn btn-primary">
                                        Daftar
                                    </a>
                                @endif
                            @endauth
                        </nav>
                    @endif
                </div>
                
                <!-- Main Content -->
                <div class="main-content">
                    <div class="content-left">
                        <h1>
                            <span class="gradient-text">Sistem Informasi Pemadam Kebakaran Provinsi Sumatera Utara</span>
                        </h1>
                        <p>
                              Platform digital resmi untuk pengelolaan laporan kebakaran, 
    koordinasi petugas pemadam, dan penyampaian informasi kebencanaan 
    di Provinsi Sumatera Utara secara cepat dan akurat.
                        </p>
                        
                        <div class="features">
                            <div class="feature-item">
                                <div class="feature-icon">📊</div>
                                <div class="feature-text">
                                    <h3>Data Terintegrasi</h3>
                                    <p>Kelola laporan kebakaran dan data kejadian secara terpusat</p>
                                </div>
                            </div>
                            
                            <div class="feature-item">
                                <div class="feature-icon">🚀</div>
                                <div class="feature-text">
                                    <h3>Respon Cepat</h3>
                                    <p>Koordinasi cepat dengan unit pemadam terdekat (Call Center 112)</p>
                                </div>
                            </div>
                            
                            <div class="feature-item">
                                <div class="feature-icon">🔒</div>
                                <div class="feature-text">
                                    <h3>Aman & Terpercaya</h3>
                                    <p>Data terenkripsi dengan sistem keamanan terbaik</p>
                                </div>
                            </div>
                        </div>
                        
                      <div class="btn-group-custom">
    <a href="#" class="btn-fire primary">Mulai Sekarang →</a>
    <a href="#" class="btn-fire outline">Pelajari Lebih Lanjut</a>
</div>

                    </div>
                    
                    <div class="content-right">
                        <div class="illustration">
                            <div class="floating-card">
                                <div class="card-icon">👥</div>
                                <h4>4 Korban</h4>
                                <p>Telah terdata dalam sistem</p>
                            </div>
                            
                            <div class="floating-card">
                                <div class="card-icon">📦</div>
                                <h4>4 Bantuan</h4>
                                <p>Tersalurkan dengan tepat</p>
                            </div>

                            <div class="floating-card">
                                <div class="card-icon">🔥</div>
                                <h4>3 Wilayah</h4>
                                <p>Terindikasi kebakaran  </p>
                            </div>

                            
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>