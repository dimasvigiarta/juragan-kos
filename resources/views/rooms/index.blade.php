@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Daftar Kamar</h2>
    <a href="{{ route('rooms.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Tambah Kamar
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th class="text-center">No. Kamar</th>
                    <th>Harga Dasar</th>
                    <th class="text-center">Status</th>
                    <th>Penghuni</th>
                    <th width="25%">Fasilitas Tambahan</th> 
                    <th>Total Per Bulan</th> 
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rooms as $room)
                <tr>
                    {{-- 1. NOMOR KAMAR --}}
                    <td class="fw-bold text-primary text-center" style="font-size: 1.1em;">
                        {{ $room->number }}
                    </td>
                    
                    {{-- 2. HARGA DASAR --}}
                    <td>Rp {{ number_format($room->price, 0, ',', '.') }}</td>
                    
                    {{-- 3. STATUS (LOGIKA DIPERBARUI) --}}
                    <td class="text-center">
                        @if($room->status === 'available')
                            {{-- KOSONG: HIJAU --}}
                            <span class="badge bg-success rounded-pill px-3">
                                <i class="fa-solid fa-check-circle me-1"></i> Kosong
                            </span>
                        
                        @elseif($room->status === 'occupied')
                            {{-- TERISI: MERAH --}}
                            <span class="badge bg-danger rounded-pill px-3">
                                <i class="fa-solid fa-user-lock me-1"></i> Terisi
                            </span>

                        @elseif($room->status === 'renov')
                            {{-- RENOVASI: KUNING (BARU) --}}
                            <span class="badge bg-warning text-dark rounded-pill px-3">
                                <i class="fa-solid fa-hammer me-1"></i> Renovasi
                            </span>
                        @endif
                    </td>

                    {{-- 4. NAMA PENGHUNI --}}
                    <td>
                        {{ $room->activeTenant->name ?? '-' }}
                    </td>

                    {{-- 5. FASILITAS --}}
                    <td class="text-muted small">
                        @if ($room->masterFacilities->isNotEmpty())
                            <ul class="mb-0 ps-3">
                                @foreach($room->masterFacilities as $facility)
                                    <li>
                                        {{ $facility->name }} 
                                        <span class="text-success fw-bold">
                                            (+Rp {{ number_format($facility->price, 0, ',', '.') }})
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>

                    {{-- 6. TOTAL HARGA --}}
                    <td class="fw-bold text-dark">
                        Rp {{ number_format($room->total_price, 0, ',', '.') }}
                    </td>

                    {{-- 7. AKSI --}}
                    <td class="text-center">
                        <a href="{{ route('rooms.edit', $room->id) }}" class="btn btn-warning btn-sm">
                            <i class="fa-solid fa-pen-to-square"></i> Edit
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Belum ada data kamar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection