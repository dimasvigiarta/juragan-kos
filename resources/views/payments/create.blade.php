@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h4 class="mb-0">Input Pembayaran Kos</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('payments.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Penghuni</label>
                        {{-- Tambahkan id="selectPenghuni" dan onchange="updateTagihan()" --}}
                        <select name="tenant_id" id="selectPenghuni" class="form-select" required onchange="updateTagihan()">
                            <option value="" selected disabled>-- Pilih Penghuni --</option>
                            
                            @foreach($tenants as $tenant)
                                {{-- TRIK: Simpan Total Harga (Kamar + Fasilitas) di atribut 'data-tagihan' --}}
                                <option value="{{ $tenant->id }}" 
                                        data-tagihan="{{ $tenant->room->total_price ?? 0 }}">
                                    {{ $tenant->name }} - Kamar {{ $tenant->room->number ?? '-' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Untuk Bulan (Contoh: November 2025)</label>
                            <input type="text" name="month" class="form-control" value="{{ date('F Y') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Tanggal Bayar</label>
                            <input type="date" name="paid_at" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>

                   <div class="mb-4">
                        <label class="form-label fw-bold">Jumlah Bayar (Rp)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted">Rp</span>
                            
                            {{-- PERUBAHAN ADA DISINI: --}}
                            <input type="number" 
                                name="amount" 
                                id="inputTagihan" 
                                class="form-control form-control-lg fw-bold text-dark bg-light" 
                                placeholder="Pilih penghuni dulu..." 
                                
                                {{-- 1. KUNCI INPUT --}}
                                readonly 
                                
                                {{-- 2. VISUAL: Tampilkan kursor tanda 'dilarang' --}}
                                style="cursor: not-allowed; pointer-events: none;"
                                
                                required>
                        </div>
                        {{-- Pesan Bantuan --}}
                        <div class="form-text text-primary">
                            <i class="fa-solid fa-lock me-1"></i> Nominal otomatis terkunci sesuai total tagihan.
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="proof_image" class="form-label fw-bold">Upload Bukti Transfer</label>
                        <input type="file" name="proof_image" id="proof_image" class="form-control" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG. Maksimal 2MB.</small>
                    </div>

                    <button type="submit" class="btn btn-success w-100">Simpan Pembayaran</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function updateTagihan() {
        // Ambil elemen dropdown & input
        var dropdown = document.getElementById("selectPenghuni");
        var inputBayar = document.getElementById("inputTagihan");
        
        // Cari opsi yang dipilih user
        var selectedOption = dropdown.options[dropdown.selectedIndex];
        
        // Ambil harga dari atribut 'data-tagihan'
        var hargaTotal = selectedOption.getAttribute('data-tagihan');
        
        // Masukkan ke kolom input
        if(hargaTotal) {
            inputBayar.value = hargaTotal;
        }
    }
</script>
@endsection