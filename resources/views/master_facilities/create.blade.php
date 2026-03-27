@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Tambah Fasilitas Master</h2>
    <a href="{{ route('master-facilities.index') }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="{{ route('master-facilities.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="name" class="form-label">Nama Fasilitas</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                @error('name') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Harga Tambahan (Per Bulan)</label>
                
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" 
                        name="price" 
                        id="price" 
                        class="form-control" 
                        
                        {{-- 1. LOGIKA VALUE: Jika 0 atau kosong, tampilkan string kosong ('') biar bersih --}}
                        {{-- Ganti $facility->price dengan variabel yang sesuai jika di halaman edit --}}
                        value="{{ old('price', (isset($facility) && $facility->price > 0) ? $facility->price : '') }}" 
                        
                        min="0" 
                        step="500" 
                        placeholder="0" 
                        required

                        {{-- 2. TRIK: Saat diklik, langsung blok/select semua angka --}}
                        onfocus="this.select()" 
                        
                        {{-- 3. TRIK: Cegah input 'e', '-', '+' --}}
                        onkeydown="return ['e', 'E', '+', '-'].includes(event.key) ? false : true"
                    >
                </div>
                
                <small class="form-text text-muted">Harga ini akan ditambahkan ke harga kamar jika fasilitas ini dipilih.</small>
                
                @error('price') 
                    <div class="text-danger small mt-1">{{ $message }}</div> 
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Simpan Fasilitas</button>
        </form>
    </div>
</div>
@endsection