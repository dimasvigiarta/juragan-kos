@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Tambah Penghuni Baru</h2>

    {{-- ALERT ERROR (TIDAK DOUBLE) --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data anda:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('tenants.store') }}" enctype="multipart/form-data">
        @csrf

        <!-- Nama -->
        <div class="mb-3">
            <label class="form-label">Nama Penghuni</label>
            <input type="text"
                name="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}"
                required>
        </div>

        <!-- Nomor WA -->
        <div class="mb-3">
            <label class="form-label">Nomor WhatsApp</label>
            <input type="text"
                name="phone"
                class="form-control @error('phone') is-invalid @enderror"
                value="{{ old('phone') }}"
                required>
        </div>

        <!-- Tanggal Masuk -->
        <div class="mb-3">
            <label class="form-label">Tanggal Masuk</label>
            <input type="date"
                name="entry_date"
                class="form-control"
                value="{{ old('entry_date') }}"
                required>
        </div>

        <!-- Pilih Kamar -->
        <div class="mb-3">
            <label class="form-label">Pilih Kamar</label>
            <select name="room_id"
                class="form-control @error('room_id') is-invalid @enderror"
                required>
                
                <option value="">-- Pilih Kamar Kosong --</option>

                @foreach ($rooms as $room)
                    <option value="{{ $room->id }}"
                        {{ old('room_id') == $room->id ? 'selected' : '' }}>
                        {{ $room->number }} - Rp {{ number_format($room->price, 0, ',', '.') }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Upload KTP -->
        <div class="mb-3">
            <label class="form-label">Upload KTP (Wajib)</label>
            <input type="file"
                name="ktp"
                class="form-control @error('ktp') is-invalid @enderror"
                accept="image/*"
                required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
