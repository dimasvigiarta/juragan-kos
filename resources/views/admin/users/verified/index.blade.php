@extends('layouts.admin') 

@section('content')
<div class="container-fluid py-4" style="background-color: #f8f9fc; min-height: 100vh;">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800" style="font-weight: 600; color: #333;">Daftar User Terverifikasi</h1>
    </div>

    <div class="card shadow-sm border-0 rounded-lg">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="background-color: white;">
                    <thead style="background-color: #f4f6f9; color: #495057; border-bottom: 2px solid #dee2e6;">
                        <tr>
                            <th scope="col" class="py-3 px-4" style="font-weight: 600; width: 5%;">No</th>
                            <th scope="col" class="py-3 px-4" style="font-weight: 600;">Nama Juragan</th>
                            <th scope="col" class="py-3 px-4" style="font-weight: 600;">Alamat Email</th>
                            <th scope="col" class="py-3 px-4" style="font-weight: 600;">Tanggal Daftar</th>
                            <th scope="col" class="py-3 px-4 text-center" style="font-weight: 600;">Status Akun</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($verifiedUsers as $user)
                        <tr style="border-bottom: 1px solid #f1f1f1; transition: all 0.2s ease;">
                            <td class="py-3 px-4 text-muted">{{ $loop->iteration }}</td>
                            <td class="py-3 px-4" style="font-weight: 500; color: #2d3748;">{{ $user->name }}</td>
                            <td class="py-3 px-4 text-muted">{{ $user->email }}</td>
                            <td class="py-3 px-4 text-muted">{{ $user->created_at->format('d M Y') }}</td>
                            <td class="py-3 px-4 text-center">
                                @if ($user->is_active)
                                    <span style="background-color: #d1fae5; color: #065f46; padding: 6px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 600; display: inline-block;">
                                        <i class="fas fa-check-circle mr-1"></i> Aktif
                                    </span>
                                @else
                                    <span style="background-color: #fef3c7; color: #92400e; padding: 6px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 600; display: inline-block;">
                                        <i class="fas fa-clock mr-1"></i> Pending
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <em>Belum ada user yang terverifikasi.</em>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection