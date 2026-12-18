@extends('layouts.main')
@section('title', 'Dashboard')
@section('content')
<h2 class="h4 mb-3">Dashboard {{ auth()->user()->role === 'admin' ? 'Admin' : 'Pelamar' }}</h2>

@if (auth()->user()->role === 'admin')
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-6">
            <div class="card text-bg-primary shadow-sm">
                <div class="card-body">
                    <div class="small">Jumlah Lowongan</div>
                    <div class="display-5 fw-bold">{{ $totalLowongan }}</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="card text-bg-success shadow-sm">
                <div class="card-body">
                    <div class="small">Jumlah Lamaran</div>
                    <div class="display-5 fw-bold">{{ $totalLamaran }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header fw-semibold">Lamaran Terbaru</div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Pelamar</th><th>Lowongan</th><th>Tanggal</th></tr></thead>
                <tbody>
                @forelse ($lamaranTerbaru as $l)
                    <tr>
                        <td>{{ $l->user->name ?? '-' }}</td>
                        <td>{{ $l->lowongan->posisi ?? '-' }} – {{ $l->lowongan->perusahaan ?? '' }}</td>
                        <td>{{ $l->created_at->format('d M Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-body-secondary py-3">Belum ada lamaran.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@else
    <div class="card shadow-sm">
        <div class="card-header fw-semibold">Daftar Lamaran Saya</div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>#</th><th>Lowongan</th><th>Deskripsi</th><th>CV</th><th>Tanggal</th></tr></thead>
                <tbody>
                @forelse ($lamarans as $i => $l)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $l->lowongan->posisi ?? '-' }} – {{ $l->lowongan->perusahaan ?? '' }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($l->deskripsi_lamaran, 60) }}</td>
                        <td>
                            @if ($l->cv_file)
                                <a href="{{ asset('storage/'.$l->cv_file) }}" target="_blank" class="btn btn-sm btn-outline-primary">Lihat CV</a>
                            @else - @endif
                        </td>
                        <td>{{ $l->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-body-secondary py-3">Anda belum mengirim lamaran. <a href="{{ route('lowongan.index') }}">Cari lowongan</a></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection