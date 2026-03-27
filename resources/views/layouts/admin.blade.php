<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kostku - Aplikasi Juragan Kos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" >
                <i class="fa-solid fa-house-user me-2"></i>KOSTKU
            </a>
            
            
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    
                  <!-- Contoh kode yang mungkin ada di Navbar Anda -->
                <ul class="navbar-nav ms-auto">
                    <!-- LINK USER TERVERIFIKASI -->
                    <li class="nav-item">
                        <a class="nav-link 
                            {{-- Tambahkan kelas aktif di sini --}}
                            {{ request()->routeIs('admin.users.verified.index') ? 'active fw-bold' : '' }}" 
                            href="{{ route('admin.users.verified.index') }}">
                            <i class="fas fa-users-cog"></i> User Terverifikasi
                        </a>
                    </li>

                    <!-- LINK VERIFIKASI USER (Contoh dari kode sebelumnya) -->
                    <li class="nav-item">
                        <a class="nav-link 
                            {{-- Tambahkan kelas aktif di sini --}}
                            {{ request()->routeIs('admin.verification.*') ? 'active fw-bold' : '' }}" 
                            href="{{ route('admin.verification.index') }}">
                            <i class="fas fa-users-gear"></i> Verifikasi User
                        </a>
                    </li>
                </ul>


                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
