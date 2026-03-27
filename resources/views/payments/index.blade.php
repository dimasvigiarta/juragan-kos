@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Riwayat Transaksi</h2>
    <a href="{{ route('payments.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-money-bill"></i> Input Pembayaran
    </a>
</div>

{{-- ======================= --}}
{{-- FORM FILTER BULAN TAHUN --}}
{{-- ======================= --}}
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('payments.index') }}" class="row g-3">

            {{-- PILIH BULAN --}}
            <div class="col-md-4">
                <label class="form-label">Filter Bulan</label>
                <select name="bulan" class="form-select">
                    @for($i = 1; $i <= 12; $i++)
                        <option value="{{ sprintf('%02d', $i) }}"
                            {{ $bulan == sprintf('%02d', $i) ? 'selected' : '' }}>
                            {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                        </option>
                    @endfor
                </select>
            </div>

            {{-- PILIH TAHUN --}}
            <div class="col-md-4">
                <label class="form-label">Filter Tahun</label>
                <select name="tahun" class="form-select">
                    @for($t = date('Y') - 5; $t <= date('Y') + 1; $t++)
                        <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>
                            {{ $t }}
                        </option>
                    @endfor
                </select>
            </div>

            {{-- TOMBOL --}}
            <div class="col-md-4 d-flex align-items-end">
                <button class="btn btn-primary w-100">
                    <i class="fa-solid fa-filter me-1"></i> Terapkan Filter
                </button>
            </div>

        </form>
    </div>
</div>

{{-- ======================= --}}
{{-- TABLE PEMBAYARAN --}}
{{-- ======================= --}}
<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal Bayar</th>
                        <th>Nama Penghuni</th>
                        <th>Kamar</th>
                        <th>Untuk Bulan</th>
                        <th>Jumlah</th>
                        <th class="text-center">Bukti</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                    <tr>
                        <td>{{ date('d M Y', strtotime($payment->paid_at)) }}</td>
                        <td>{{ $payment->tenant->name ?? '-' }}</td>

                        <td>
                            @if($payment->tenant && $payment->tenant->room && !$payment->tenant->trashed())
                                <span class="badge bg-primary">Kamar {{ $payment->tenant->room->number }}</span>
                            @else
                                <span class="badge bg-secondary">Ex-Kamar</span>
                            @endif
                        </td>

                        <td>{{ $payment->month }}</td>
                        <td class="fw-bold text-success">
                            Rp {{ number_format($payment->amount, 0, ',', '.') }}
                        </td>

                        {{-- KOLOM BUKTI --}}
                        <td class="text-center">
                            @if($payment->proof_image)
                                <a href="{{ asset('uploads/payment_proofs/' . $payment->proof_image) }}"
                                   target="_blank"
                                   class="btn btn-sm btn-info text-white shadow-sm">
                                    <i class="fa-solid fa-image me-1"></i> Lihat
                                </a>
                            @else
                                <span class="text-muted small fst-italic">-</span>
                            @endif
                        </td>

                        {{-- TOMBOL CETAK --}}
                        <td class="text-center">
                            <a href="{{ route('payments.print', $payment->id) }}" 
                               target="_blank" 
                               class="btn btn-danger btn-sm shadow-sm">
                                <i class="fa-solid fa-print me-1"></i> Cetak
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="fa-regular fa-folder-open fa-2x mb-2 d-block"></i>
                            Belum ada data pembayaran.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
