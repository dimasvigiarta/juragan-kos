@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Daftar Fasilitas Master</h2>
    {{-- Menggunakan nama route yang benar --}}
    <a href="{{ route('master-facilities.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Tambah Fasilitas
    </a>
</div>

{{-- @if (session('success'))
    <div class="alert alert-success" role="alert">
        {{ session('success') }}
    </div>
@endif --}}

<div class="card shadow-sm border-0">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Fasilitas</th>
                    <th>Harga Tambahan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($facilities as $facility)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $facility->name }}</td>
                    <td>Rp {{ number_format($facility->price, 0, ',', '.') }}</td>
                    <td>
                        {{-- Edit --}}
                        <a href="{{ route('master-facilities.edit', $facility->id) }}" class="btn btn-warning btn-sm me-2">
                            <i class="fa-solid fa-pen-to-square"></i> Edit
                        </a>
                        
                        {{-- Hapus (Gunakan form untuk DELETE method) --}}
                        <form action="{{ route('master-facilities.destroy', $facility->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus fasilitas ini? Menghapus akan memutus relasi kamar.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fa-solid fa-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">Belum ada fasilitas master yang terdaftar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection