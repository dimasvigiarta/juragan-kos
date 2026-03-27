@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    {{-- Menggunakan $masterFacility untuk menampilkan nama fasilitas --}}
    <h2>Edit Fasilitas Master: {{ $masterFacility->name }}</h2> 
    <a href="{{ route('master-facilities.index') }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        {{-- Menggunakan $masterFacility->id untuk route update --}}
        <form action="{{ route('master-facilities.update', $masterFacility->id) }}" method="POST">
            @csrf
            @method('PUT') {{-- PENTING: Untuk update, method harus PUT --}}
            
            <div class="mb-3">
                <label for="name" class="form-label">Nama Fasilitas</label>
                {{-- Menggunakan $masterFacility->name sebagai nilai default --}}
                <input type="text" name="name" id="name" class="form-control" 
                       value="{{ old('name', $masterFacility->name) }}" required>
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
                        
                        {{-- PERBAIKAN DISINI: --}}
                        {{-- Ambil data lama dari input (jika error), ATAU ambil dari database ($masterFacility->price) --}}
                        value="{{ old('price', $masterFacility->price) }}" 
                        
                        min="0" 
                        step="500" 
                        required

                        {{-- UX: Saat diklik, angka langsung terblok biru (siap diganti) --}}
                        onfocus="this.select()" 
                        
                        {{-- Cegah input karakter aneh --}}
                        onkeydown="return ['e', 'E', '+', '-'].includes(event.key) ? false : true"
                    >
                </div>
                
                <small class="form-text text-muted">Ubah harga fasilitas ini jika diperlukan.</small>

                @error('price') 
                    <div class="text-danger small mt-1">{{ $message }}</div> 
                @enderror
            </div>

            <button type="submit" class="btn btn-success">Update Fasilitas</button>
        </form>
    </div>
</div>
@endsection