@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Edit Kamar: {{ $room->number }}</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('rooms.update', $room->id) }}">
                        @csrf
                        @method('PUT')

                        {{-- 1. INFO NOMOR KAMAR --}}
                        <div class="mb-3">
                            <label class="form-label">Nomor Kamar</label>
                            <input type="text" name="number" class="form-control bg-light" value="{{ $room->number }}" readonly>
                        </div>

                        {{-- 2. STATUS KAMAR (LOGIKA KETAT / STRICT MODE) --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold">Status Kamar</label>
                            
                            @error('status')
                                <div class="alert alert-danger py-1 px-2 mb-2">{{ $message }}</div>
                            @enderror
                        
                            <select name="status" class="form-control @error('status') is-invalid @enderror">
                                
                                {{-- SKENARIO 1: KAMAR SEDANG TERISI (ADA PENGHUNI) --}}
                                @if($room->is_occupied)
                                    
                                    {{-- Opsi Occupied: Terpilih otomatis --}}
                                    <option value="occupied" selected>
                                        Occupied (Sedang Terisi)
                                    </option>
                        
                                    {{-- Opsi Renovasi: Muncul tapi DISABLED (Terkunci) --}}
                                    <option value="renov" disabled>
                                        Renovasi (Terkunci: Masih Ada Penghuni)
                                    </option>
                        
                                    {{-- Opsi Available: TIDAK DITAMPILKAN (Harus Checkout dulu) --}}
                                    
                                @else 
                                {{-- SKENARIO 2: KAMAR KOSONG / SEDANG RENOVASI --}}
                        
                                    {{-- Opsi Available: Bisa dipilih --}}
                                    <option value="available" {{ old('status', $room->status) == 'available' ? 'selected' : '' }}>
                                        Available (Siap Huni)
                                    </option>
                            
                                    {{-- Opsi Renovasi: Bisa dipilih --}}
                                    <option value="renov" {{ old('status', $room->status) == 'renov' ? 'selected' : '' }}>
                                        Renovasi (Dalam Perbaikan)
                                    </option>
                        
                                    {{-- Opsi Occupied: TIDAK DITAMPILKAN (Harus lewat proses Check-in) --}}
                        
                                @endif
                                
                            </select>
                            
                            {{-- PESAN BANTUAN (UX) --}}
                            @if($room->is_occupied)
                                <small class="text-danger mt-1 d-block">
                                    <i class="fa-solid fa-lock"></i> Status <strong>Available</strong> hanya otomatis aktif setelah penghuni Check-out.
                                </small>
                            @else
                                <small class="text-muted mt-1 d-block">
                                    Pilih <strong>Renovasi</strong> jika kamar sedang diperbaiki. Pilih <strong>Available</strong> jika sudah selesai.
                                </small>
                            @endif
                        </div>
                        
                        {{-- 3. HARGA DASAR --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold">Harga Dasar Per Bulan</label>
                            
                            <div class="input-group">
                                <span class="input-group-text bg-white text-muted">Rp</span>
                                <input type="number" 
                                    name="price" 
                                    class="form-control form-control-lg @error('price') is-invalid @enderror" 
                                    value="{{ old('price', $room->price) }}" 
                                    min="800000" 
                                    required
                                    oninvalid="this.setCustomValidity('Mohon maaf, harga minimal harus Rp 800.000')"
                                    oninput="this.setCustomValidity('')">
                            </div>

                            {{-- Notifikasi Peringatan Harga --}}
                            <div class="alert alert-danger d-flex align-items-center mt-2 py-2 px-3 fade show" role="alert" style="border-radius: 10px;">
                                <i class="fa-solid fa-circle-exclamation me-2" style="font-size: 1.2rem;"></i>
                                <div>
                                    <strong>Perhatian:</strong> Batas minimum harga sewa adalah <span class="text-decoration-underline">Rp 800.000</span>
                                </div>
                            </div>

                            @error('price') 
                                <div class="text-danger small mt-1">{{ $message }}</div> 
                            @enderror
                        </div>

                        {{-- 4. PILIH FASILITAS --}}
                        <div class="card bg-light border-0 p-3 mb-3">
                            <label class="fw-bold mb-2">Pilih Fasilitas</label>
                            <small class="text-muted d-block mb-2">Harga fasilitas otomatis mengikuti data Master.</small>
                            
                            <div class="row">
                                @foreach($masterFacilities as $facility)
                                    @php
                                        // Cek apakah fasilitas ini sedang dipakai kamar ini?
                                        $isChecked = in_array($facility->id, $existingFacilityIds);
                                    @endphp

                                    <div class="col-md-12 mb-2">
                                        <div class="d-flex align-items-center justify-content-between bg-white p-2 border rounded">
                                            
                                            {{-- CHECKBOX --}}
                                            <div class="form-check">
                                                <input class="form-check-input" 
                                                       type="checkbox" 
                                                       name="master_facility_id[]" 
                                                       value="{{ $facility->id }}" 
                                                       id="fas_{{ $facility->id }}"
                                                       {{ $isChecked ? 'checked' : '' }}>
                                                
                                                <label class="form-check-label" for="fas_{{ $facility->id }}">
                                                    {{ $facility->name }}
                                                </label>
                                            </div>

                                            {{-- TAMPILAN HARGA (READONLY) --}}
                                            <div style="width: 150px;">
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text bg-light text-muted">Rp</span>
                                                    <input type="text" 
                                                           class="form-control bg-light text-end" 
                                                           value="{{ number_format($facility->price, 0, ',', '.') }}" 
                                                           disabled 
                                                           readonly>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-2 fw-bold">
                            SIMPAN PERUBAHAN
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection