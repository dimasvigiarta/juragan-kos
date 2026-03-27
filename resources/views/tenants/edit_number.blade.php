@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fa-brands fa-whatsapp"></i> Ubah Nomor WhatsApp</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('tenants.updateNumber', $tenant->id) }}">
                        @csrf
                        @method('PUT')

                        {{-- Info Penghuni (Readonly) --}}
                        <div class="mb-3">
                            <label class="form-label text-muted">Nama Penghuni</label>
                            <input type="text" class="form-control bg-light" value="{{ $tenant->name }}" readonly>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted">Kamar Saat Ini</label>
                            {{-- Asumsi relasi tenant ke room namanya 'room' --}}
                            <input type="text" class="form-control bg-light" value="Kamar {{ $tenant->room->number ?? '-' }}" readonly>
                        </div>

                        {{-- Input Nomor WA --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold">Nomor WhatsApp Baru</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
                                
                                {{-- 💡 PERUBAHAN UTAMA: type="number" diganti menjadi type="text" --}}
                                {{-- inputmode="numeric" ditambahkan agar di HP, keyboard numerik tetap muncul --}}
                                <input type="text" 
                                    name="phone" 
                                    inputmode="numeric"
                                    class="form-control form-control-lg @error('phone') is-invalid @enderror"
                                    value="{{ old('phone', $tenant->phone) }}" 
                                    placeholder="Contoh: 628123456789"
                                    required>
                            </div>
                            <small class="text-muted">
                                *Nomor lama Anda sudah terisi. Pastikan nomor baru aktif WA. Gunakan format 628... atau 08...
                            </small>
                            
                            @error('phone')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('tenants.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-success fw-bold px-4">Simpan Nomor Baru</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection