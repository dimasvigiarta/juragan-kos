@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Penghuni</h2>
    <a href="{{ route('tenants.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-user-plus"></i> Penghuni Baru
    </a>
</div>

{{-- ⚠️ BLOK NOTIFIKASI DIHILANGKAN TOTAL DARI SINI ⚠️ --}}

<div class="card shadow-sm border-0">
    <div class="card-body">
        <table class="table table-hover table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th>Kamar</th>
                    <th>Tanggal Masuk</th>
                    <th class="text-center" width="30%">Aksi</th> 
                </tr>
            </thead>
            <tbody>
                @forelse($tenants as $tenant)
                <tr>
                    {{-- 1. NAMA --}}
                    <td class="fw-bold">{{ $tenant->name }}</td>

                    {{-- 2. KAMAR --}}
                    <td>
                        @if($tenant->room)
                            <span class="badge bg-primary">Kamar {{ $tenant->room->number }}</span>
                        @else
                            <span class="badge bg-secondary">Tidak ada kamar</span>
                        @endif
                    </td>

                    {{-- 3. TANGGAL MASUK --}}
                    <td>
                        {{ \Carbon\Carbon::parse($tenant->entry_date)->translatedFormat('d F Y') }}
                    </td>

                    {{-- 4. AKSI (TOMBOL UBAH NO WA, DETAIL, & CHECKOUT) --}}
                    <td class="text-end d-flex justify-content-end">
                        
                        {{-- TOMBOL UBAH NO WA (FITUR BARU) --}}
                        <a href="{{ route('tenants.editNumber', $tenant->id) }}" class="btn btn-outline-success btn-sm me-1 shadow-sm">
                            <i class="fa-brands fa-whatsapp me-1"></i> Ubah No WA
                        </a>

                        {{-- TOMBOL DETAIL --}}
                        <a href="{{ route('tenants.show', $tenant->id) }}" class="btn btn-info btn-sm text-white me-1 shadow-sm">
                            <i class="fa-solid fa-eye me-1"></i> Detail
                        </a>

                        {{-- TOMBOL CHECKOUT / DELETE --}}
                        <form onsubmit="return confirm('Apakah Anda yakin ingin checkout penghuni ini? Kamar akan dikosongkan.');" 
                            action="{{ route('tenants.destroy', $tenant->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm shadow-sm">
                                <i class="fa-solid fa-right-from-bracket me-1"></i> Check Out
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">Belum ada data penghuni.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection