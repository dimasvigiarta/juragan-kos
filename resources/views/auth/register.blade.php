@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* Reset & Background */
    body, html {
        margin: 0;
        padding: 0;
        height: 100%;
        font-family: 'Inter', sans-serif;
        background-color: #e2e8f0; 
    }

    .auth-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        width: 100%;
        padding: 20px;
        box-sizing: border-box;
    }

    /* KARTU REGISTER UTAMA */
    .auth-card {
        display: flex;
        width: 100%;
        max-width: 1000px;
        /* Tinggi dibuat auto agar muat 4 form input tanpa kepotong */
        min-height: 600px; 
        background: #ffffff;
        border-radius: 24px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        overflow: hidden; 
    }

    /* PANEL KIRI: Branding & Informasi */
    .auth-left {
        flex: 1;
        background: linear-gradient(135deg, #0f172a 0%, #2563eb 100%);
        color: white;
        padding: 3rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
    }

    .auth-left::after {
        content: '';
        position: absolute;
        bottom: -100px;
        right: -100px;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 60%);
        border-radius: 50%;
    }

    .brand-logo {
        font-size: 1.5rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 10px;
        z-index: 2;
    }

    .brand-logo i {
        background: rgba(255, 255, 255, 0.2);
        padding: 8px;
        border-radius: 10px;
    }

    .auth-left-text {
        z-index: 2;
    }

    .auth-left-text h1 {
        font-size: 2.8rem;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 1rem;
        letter-spacing: -1px;
    }

    .auth-left-text p {
        color: #cbd5e1;
        font-size: 1rem;
        line-height: 1.6;
        max-width: 90%;
    }

    /* PANEL KANAN: Form Input */
    .auth-right {
        flex: 1.2; /* Sedikit lebih lebar untuk form registrasi */
        padding: 3rem 4rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background: #ffffff;
    }

    .auth-right h2 {
        font-size: 1.8rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 0.5rem;
    }

    .auth-right p.subtitle {
        color: #64748b;
        font-size: 0.95rem;
        margin-bottom: 2rem;
    }

    /* Style Input */
    .form-group {
        position: relative;
        margin-bottom: 1.2rem;
    }

    .form-group i {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 1.1rem;
        transition: 0.3s;
    }

    .form-control-custom {
        width: 100%;
        padding: 14px 16px 14px 45px;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        font-size: 0.95rem;
        font-family: 'Inter', sans-serif;
        color: #1e293b;
        background: #f8fafc;
        box-sizing: border-box;
        transition: all 0.3s ease;
    }

    .form-control-custom::placeholder {
        color: #94a3b8;
    }

    .form-control-custom:focus {
        border-color: #2563eb;
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        outline: none;
    }

    .form-control-custom:focus + i {
        color: #2563eb;
    }

    .error-text {
        color: #ef4444;
        font-size: 0.8rem;
        margin-top: 5px;
        display: block;
    }

    /* Buttons */
    .btn-submit {
        width: 100%;
        background: #2563eb;
        color: white;
        padding: 14px;
        border: none;
        border-radius: 12px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s, transform 0.1s;
        margin-top: 1rem;
    }

    .btn-submit:hover {
        background: #1d4ed8;
    }
    
    .btn-submit:active {
        transform: scale(0.98);
    }

    .login-link {
        text-align: center;
        margin-top: 1.5rem;
        font-size: 0.9rem;
        color: #64748b;
    }

    .login-link a {
        color: #2563eb;
        font-weight: 600;
        text-decoration: none;
        margin-left: 5px;
    }

    @media (max-width: 900px) {
        .auth-card {
            flex-direction: column;
            height: auto;
            max-width: 500px;
        }
        .auth-left {
            padding: 2rem;
        }
        .auth-right {
            padding: 2rem;
        }
        .auth-left-text h1 {
            font-size: 2rem;
        }
    }
</style>

<div class="auth-wrapper">
    <div class="auth-card">
        
        <div class="auth-left">
            <div class="brand-logo">
                <i class="fa-solid fa-house-chimney"></i> KOSTKU
            </div>
            
            <div class="auth-left-text">
                <h1>Bergabunglah<br>Dengan Kami!</h1>
                <p>Daftarkan akun juragan Anda sekarang dan nikmati kemudahan mengelola properti kost Anda dalam satu aplikasi.</p>
            </div>
            
            <div style="z-index: 2; opacity: 0.6; font-size: 0.85rem;">
                &copy; {{ date('Y') }} KostKu Management System.
            </div>
        </div>

        <div class="auth-right">
            <h2>Buat Akun Baru</h2>
            <p class="subtitle">Isi detail di bawah untuk memulai perjalanan Anda.</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <input id="name" type="text" class="form-control-custom @error('name') is-invalid @enderror" 
                           name="name" value="{{ old('name') }}" required autocomplete="name" autofocus 
                           placeholder="Nama Lengkap">
                    <i class="fa-regular fa-user"></i>
                    
                    @error('name')
                        <span class="error-text"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="form-group">
                    <input id="email" type="email" class="form-control-custom @error('email') is-invalid @enderror" 
                           name="email" value="{{ old('email') }}" required autocomplete="email" 
                           placeholder="Alamat Email">
                    <i class="fa-regular fa-envelope"></i>
                    
                    @error('email')
                        <span class="error-text"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="form-group">
                    <input id="password" type="password" class="form-control-custom @error('password') is-invalid @enderror" 
                           name="password" required autocomplete="new-password" 
                           placeholder="Kata Sandi">
                    <i class="fa-solid fa-lock"></i>
                    
                    @error('password')
                        <span class="error-text"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="form-group">
                    <input id="password-confirm" type="password" class="form-control-custom" 
                           name="password_confirmation" required autocomplete="new-password" 
                           placeholder="Konfirmasi Kata Sandi">
                    <i class="fa-solid fa-check-double"></i>
                </div>

                <button type="submit" class="btn-submit">
                    Daftar Sekarang
                </button>

                <div class="login-link">
                    Sudah punya akun? <a href="{{ route('login') }}">Masuk ke Dashboard</a>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection