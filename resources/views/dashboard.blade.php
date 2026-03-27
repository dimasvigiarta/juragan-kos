@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    
    {{-- 1. HEADER DASHBOARD --}}
    <div class="d-flex align-items-center justify-content-between mb-4 mt-2">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold" style="letter-spacing: -0.5px;">Dashboard Juragan Kostku</h1>
            <p class="text-muted mb-0">Ringkasan performa bisnis kos Anda.</p>
        </div>
        <div>
            <span class="badge bg-white text-dark shadow-sm border px-3 py-2 rounded-pill">
                <i class="fa-regular fa-calendar me-2"></i> {{ date('d F Y') }}
            </span>
        </div>
    </div>

    {{-- 2. WIDGET STATISTIK (VARIAN PROFESSIONAL) --}}
    <div class="row mb-4">
        {{-- TOTAL KAMAR --}}
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100 overflow-hidden">
                <div class="card-body p-4 bg-primary text-white position-relative">
                    <div class="d-flex align-items-center justify-content-between position-relative" style="z-index: 2;">
                        <div>
                            <div class="text-white-50 small text-uppercase fw-bold mb-1">Total Kamar</div>
                            <div class="display-5 fw-bold">{{ $totalKamar }}</div>
                        </div>
                        <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                            <i class="fa-solid fa-building fa-2x"></i>
                        </div>
                    </div>
                    <!-- Hiasan Icon Besar -->
                    <i class="fa-solid fa-building position-absolute text-white" style="font-size: 10rem; opacity: 0.1; right: -20px; bottom: -30px;"></i>
                </div>
            </div>
        </div>

        {{-- KAMAR TERISI --}}
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100 overflow-hidden">
                <div class="card-body p-4 bg-success text-white position-relative">
                    <div class="d-flex align-items-center justify-content-between position-relative" style="z-index: 2;">
                        <div>
                            <div class="text-white-50 small text-uppercase fw-bold mb-1">Kamar Terisi</div>
                            <div class="display-5 fw-bold">{{ $kamarTerisi }}</div>
                        </div>
                        <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                            <i class="fa-solid fa-users fa-2x"></i>
                        </div>
                    </div>
                    <i class="fa-solid fa-users position-absolute text-white" style="font-size: 10rem; opacity: 0.1; right: -20px; bottom: -30px;"></i>
                </div>
            </div>
        </div>

        {{-- KAMAR KOSONG (FIX: MENGGUNAKAN $sisaKamar) --}}
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100 overflow-hidden">
                <div class="card-body p-4 bg-warning text-white position-relative">
                    <div class="d-flex align-items-center justify-content-between position-relative" style="z-index: 2;">
                        <div>
                            <div class="text-white-50 small text-uppercase fw-bold mb-1">Siap Dihuni</div>
                            {{-- PERBAIKAN: Menggunakan variabel $sisaKamar --}}
                            <div class="display-5 fw-bold">{{ $sisaKamar }}</div>
                        </div>
                        <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                            <i class="fa-solid fa-door-open fa-2x"></i>
                        </div>
                    </div>
                    <i class="fa-solid fa-door-open position-absolute text-white" style="font-size: 10rem; opacity: 0.1; right: -20px; bottom: -30px;"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. TABEL PENUNGGAK --}}
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0 mb-4">
                {{-- Header Merah --}}
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <h5 class="m-0 font-weight-bold text-danger">
                        <i class="fa-solid fa-circle-exclamation me-2"></i> Belum Bayar Bulan Ini
                    </h5>
                    <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill">
                        {{ $bulanIni }}
                    </span>
                </div>
                
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle mb-0">
                            <thead class="table-light">
                                <tr class="text-uppercase small text-muted">
                                    <th class="py-3 ps-4">Nama Penghuni</th>
                                    <th>Kamar</th>
                                    <th>Total Tagihan</th> {{-- KOLOM BARU --}}
                                    <th>Status</th>
                                    <th class="text-end pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($penunggak as $p) 
                                
                                @php
                                    // 1. HITUNG TAGIHAN DINAMIS (Kamar + Fasilitas)
                                    // Jika ada fasilitas, hitung sum harga fasilitas. Jika tidak, ambil harga kamar saja.
                                    $hargaDasar = $p->room->price ?? 0;
                                    $hargaFasilitas = $p->room->masterFacilities->sum('price');
                                    $totalTagihan = $hargaDasar + $hargaFasilitas;
                                    $formattedTagihan = number_format($totalTagihan, 0, ',', '.');

                                    // 2. LOGIKA JATUH TEMPO
                                    $tanggalHariIni = now()->day; // Contoh: 20
                                    
                                    // Ambil tanggal masuk (entry_date). Karena sudah di-casts di Model, bisa langsung ->day
                                    $tanggalJatuhTempo = $p->entry_date ? $p->entry_date->day : 1; 

                                    // ATURAN: Jika Hari Ini >= Tanggal Jatuh Tempo --> Status: NUNGGAK
                                    $isNunggak = $tanggalHariIni >= $tanggalJatuhTempo;
                                @endphp

                                <tr>
                                    {{-- KOLOM 1: NAMA & TGL JATUH TEMPO --}}
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark">{{ $p->name ?? $p->nama }}</div>
                                        <div class="small text-muted">
                                            <i class="fa-regular fa-calendar-check me-1"></i>Jatuh Tempo: Tgl {{ $tanggalJatuhTempo }}
                                        </div>
                                    </td>

                                    {{-- KOLOM 2: NOMOR KAMAR --}}
                                    <td>
                                        <span class="badge rounded-pill px-3 py-2 text-white shadow-sm" 
                                            style="background: linear-gradient(45deg, #00c6ff, #0072ff); border: none;">
                                            {{ $p->room->number ?? '-' }}
                                        </span>
                                    </td>

                                    {{-- KOLOM 3: TOTAL TAGIHAN --}}
                                    <td class="fw-bold text-danger">
                                        Rp {{ $formattedTagihan }}
                                    </td>

                                    {{-- KOLOM 4: STATUS (LOGIKA CERDAS) --}}
                                    <td>
                                        @if($isNunggak)
                                            {{-- MERAH: SUDAH LEWAT TANGGAL --}}
                                            <span class="badge bg-danger shadow-sm px-3 py-2 animate__animated animate__pulse">
                                                <i class="fa-solid fa-triangle-exclamation me-1"></i> NUNGGAK
                                            </span>
                                        @else
                                            {{-- KUNING: BELUM LEWAT TANGGAL --}}
                                            <span class="badge bg-warning text-dark shadow-sm px-3 py-2">
                                                <i class="fa-regular fa-clock me-1"></i> Belum Jatuh Tempo
                                            </span>
                                        @endif
                                    </td>

                                    {{-- KOLOM 5: TOMBOL WA (HANYA MUNCUL JIKA NUNGGAK) --}}
                                    <td class="text-end pe-4">
                                        @if($isNunggak)
                                            <a href="https://wa.me/{{ $p->phone ?? $p->no_hp }}?text=Halo%20Kak%20{{ $p->name ?? $p->nama }},%20semoga%20sehat%20selalu.%0A%0AIzin%20mengingatkan%20tagihan%20kost%20kamar%20{{ $p->room->number ?? '' }}%20bulan%20{{ $bulanIni }}%20sebesar%20*Rp%20{{ $formattedTagihan }}*%20sudah%20jatuh%20tempo%20sejak%20tanggal%20{{ $tanggalJatuhTempo }}.%0A%0AMohon%20segera%20dilunasi,%20terima%20kasih%20banyak%20🙏" 
                                            target="_blank" 
                                            class="btn btn-success btn-sm rounded-pill px-3 shadow-sm fw-bold">
                                                <i class="fa-brands fa-whatsapp me-1"></i> Tagih WA
                                            </a>
                                        @else
                                            <button class="btn btn-light btn-sm text-muted border rounded-pill px-3" disabled style="cursor: not-allowed; opacity: 0.7;">
                                                <i class="fa-solid fa-lock me-1"></i> Tunggu Tgl {{ $tanggalJatuhTempo }}
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <div class="mb-3">
                                            <i class="fa-solid fa-circle-check text-success fa-3x opacity-50"></i>
                                        </div>
                                        <h6 class="fw-bold text-dark">Luar Biasa!</h6>
                                        <p class="mb-0 small">Semua pembayaran aman terkendali.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection