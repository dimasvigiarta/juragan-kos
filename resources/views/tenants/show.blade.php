@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            
            {{-- Tombol Kembali --}}
            <a href="{{ route('tenants.index') }}" class="btn btn-outline-secondary mb-3">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
            </a>

            <div class="card shadow-lg border-0 overflow-hidden">
                <div class="card-header bg-primary text-white py-3">
                    <h4 class="mb-0"><i class="fa-solid fa-user-tag me-2"></i>Detail Penghuni</h4>
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        
                        {{-- KOLOM KIRI: DATA DIRI --}}
                        <div class="col-md-7">
                            <h5 class="fw-bold text-dark border-bottom pb-2 mb-3">Informasi Pribadi</h5>
                            
                            <table class="table table-borderless">
                                <tr>
                                    <td class="text-muted" width="150">Nama Lengkap</td>
                                    <td class="fw-bold fs-5">{{ $tenant->name }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Nomor HP (WA)</td>
                                    <td>
                                        <span class="fw-bold text-success">
                                            <i class="fa-brands fa-whatsapp me-1"></i> {{ $tenant->phone }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Kamar Saat Ini</td>
                                    <td>
                                        @if($tenant->room)
                                            <span class="badge bg-primary fs-6 px-3">Kamar {{ $tenant->room->number }}</span>
                                        @else
                                            <span class="badge bg-secondary">Sudah Checkout</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Tanggal Masuk</td>
                                    <td>{{ \Carbon\Carbon::parse($tenant->entry_date)->translatedFormat('d F Y') }}</td>
                                </tr>
                            </table>

                            {{-- STATUS PEMBAYARAN BULAN INI (Opsional/Pemanis) --}}
                            <div class="alert alert-info mt-3">
                                <i class="fa-solid fa-info-circle me-2"></i>
                                Data ini tersimpan aman di sistem database Kostku.
                            </div>
                        </div>

                        {{-- KOLOM KANAN: FOTO KTP --}}
                        <div class="col-md-5 text-center">
                            <h5 class="fw-bold text-dark border-bottom pb-2 mb-3">Foto KTP</h5>
                            
                            <div class="border rounded p-2 bg-light shadow-sm">
                                @if($tenant->ktp)
                                    {{-- Pastikan path penyimpanannya sesuai (biasanya di storage/) --}}
                                    <img src="{{ asset('storage/' . $tenant->ktp) }}" 
                                         alt="KTP {{ $tenant->name }}" 
                                         class="img-fluid rounded" 
                                         style="max-height: 300px; width: auto; object-fit: cover;">
                                    
                                    <div class="mt-2">
                                        <a href="{{ asset('storage/' . $tenant->ktp) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="fa-solid fa-magnifying-glass-plus me-1"></i> Perbesar Foto
                                        </a>
                                    </div>
                                @else
                                    <div class="py-5 text-muted">
                                        <i class="fa-regular fa-id-card fa-4x mb-3 opacity-50"></i>
                                        <p>Tidak ada foto KTP</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
                <div class="card-footer bg-light d-flex justify-content-between align-items-center">
                    <small class="text-muted">Terdaftar sejak: {{ $tenant->created_at->diffForHumans() }}</small>
                    
                    {{-- Tombol Edit jika mau langsung edit dari sini --}}
                    {{-- <a href="{{ route('tenants.edit', $tenant->id) }}" class="btn btn-warning btn-sm fw-bold">Edit Data</a> --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection