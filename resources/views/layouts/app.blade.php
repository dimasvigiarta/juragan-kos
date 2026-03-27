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

    @auth
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
                <i class="fa-solid fa-house-user me-2"></i>KOSTKU
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    
                    {{-- 1. DASHBOARD --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-bold text-white' : '' }}" 
                        href="{{ route('dashboard') }}">
                        Dashboard
                        </a>
                    </li>

                    {{-- 2. DATA KAMAR --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('rooms.*') ? 'active fw-bold text-white' : '' }}" 
                        href="{{ route('rooms.index') }}">
                        Kamar
                        </a>
                    </li>

                    {{-- 3. PENGHUNI --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tenants.*') ? 'active fw-bold text-white' : '' }}" 
                        href="{{ route('tenants.index') }}">
                        Penghuni
                        </a>
                    </li>

                    {{-- 4. KELOLA FASILITAS --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('master-facilities.*') ? 'active fw-bold text-white' : '' }}" 
                        href="{{ route('master-facilities.index') }}">
                        <i class="bi bi-hdd-network me-1"></i> Fasilitas
                        </a>
                    </li>

                    {{-- 5. PEMBAYARAN --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('payments.*') ? 'active fw-bold text-white' : '' }}" 
                        href="{{ route('payments.index') }}">
                        Pembayaran
                        </a>
                    </li>

                    {{-- 6. MENU VERIFIKASI USER (HANYA SUPER ADMIN) --}}
                    @auth
                        @if(auth()->user()->is_super_admin)
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.verification.*') ? 'active fw-bold text-white' : '' }}"
                                href="{{ route('admin.verification.index') }}">
                                    <i class="fa-solid fa-users-gear me-1"></i> Verifikasi User
                                    
                                    @php 
                                        $pendingCount = \App\Models\User::where('is_active', 0)->count(); 
                                    @endphp
                                    @if($pendingCount > 0)
                                        <span class="badge bg-danger rounded-pill ms-1">{{ $pendingCount }}</span>
                                    @endif
                                </a>
                            </li>
                        @endif
                    @endauth


                </ul>
            </div>
        </div>
    </nav>
    @endauth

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
