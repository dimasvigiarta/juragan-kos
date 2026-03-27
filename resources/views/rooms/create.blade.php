@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fa-solid fa-plus-circle me-2"></i>Input Kamar Baru</h4>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('rooms.store') }}" method="POST">
                    @csrf
                    
                    {{-- 1. NOMOR KAMAR --}}
                    <div class="mb-4">
                        <label class="form-label fw-bold">Nomor Kamar (Otomatis)</label>
                        <input type="text" 
                               class="form-control bg-light" 
                               value="{{ $nextRoomNumber }}" 
                               readonly 
                               style="font-weight: bold; letter-spacing: 1px;">
                        <small class="text-muted">Nomor kamar digenerate otomatis oleh sistem.</small>
                    </div>
                    
                    {{-- 2. HARGA DASAR --}}
                    <div class="mb-4">
                        <label class="form-label fw-bold">Harga Dasar Per Bulan</label>
                        
                        <div class="input-group">
                            <span class="input-group-text bg-white text-muted">Rp</span>
                            <input type="number" 
                                name="price" 
                                class="form-control form-control-lg @error('price') is-invalid @enderror" 
                                placeholder="Masukkan harga..." 
                                value="{{ old('price') }}" 
                                min="800000" 
                                required
                                {{-- TRICK: Mengubah pesan error browser jadi Bahasa Indonesia --}}
                                oninvalid="this.setCustomValidity('Mohon maaf, harga minimal harus Rp 800.000')"
                                oninput="this.setCustomValidity('')">
                        </div>

                        {{-- DESAIN PERINGATAN YANG BAGUS --}}
                        <div class="alert alert-danger d-flex align-items-center mt-2 py-2 px-3 fade show" role="alert" style="border-radius: 10px;">
                            <i class="fa-solid fa-triangle-exclamation me-2" style="font-size: 1.2rem;"></i>
                            <div>
                                <strong>Perhatian:</strong> Batas minimum harga sewa adalah <span class="text-decoration-underline">Rp 800.000</span>
                            </div>
                        </div>

                        @error('price') 
                            <div class="text-danger small mt-1">{{ $message }}</div> 
                        @enderror
                    </div>
                    
                    {{-- 3. PILIH FASILITAS (DESAIN RAPI) --}}
                    <div class="card bg-light border-0 mb-4">
                        <div class="card-body">
                            <label class="fw-bold mb-3 text-dark">Pilih Fasilitas Tambahan</label>
                            
                            <div class="row">
                                @foreach($masterFacilities as $facility)
                                <div class="col-md-6 mb-3">
                                    {{-- KOTAK PER ITEM --}}
                                    <div class="d-flex align-items-center justify-content-between bg-white p-3 border rounded shadow-sm h-100">
                                        
                                        {{-- Checkbox & Nama --}}
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" 
                                                   name="master_facility_id[]" 
                                                   value="{{ $facility->id }}" 
                                                   id="fas_{{ $facility->id }}">
                                            <label class="form-check-label fw-bold text-secondary" for="fas_{{ $facility->id }}">
                                                {{ $facility->name }}
                                            </label>
                                        </div>

                                        {{-- Input Harga (READONLY / TIDAK BISA DIEDIT) --}}
                                        <div style="width: 140px;">
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text bg-light text-muted" style="font-size: 0.8rem;">Rp</span>
                                                {{-- Class bg-light membuat warnanya abu-abu --}}
                                                <input type="text" 
                                                       class="form-control bg-light text-end fw-bold text-muted" 
                                                       value="{{ number_format($facility->price, 0, ',', '.') }}" 
                                                       readonly 
                                                       style="font-size: 0.9rem; cursor: not-allowed;">
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                @endforeach
                            </div>
                            
                            <div class="alert alert-info d-flex align-items-center mt-2 mb-0 py-2">
                                <i class="fa-solid fa-info-circle me-2"></i>
                                <small>Harga fasilitas otomatis diambil dari Data Master dan tidak dapat diubah di sini.</small>
                            </div>
                        </div>
                    </div>
                    
                    {{-- TOMBOL AKSI --}}
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary py-2 fw-bold">
                            <i class="fa-solid fa-save me-1"></i> SIMPAN DATA KAMAR
                        </button>
                        <a href="{{ route('rooms.index') }}" class="btn btn-outline-secondary py-2">
                            Batal & Kembali
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection