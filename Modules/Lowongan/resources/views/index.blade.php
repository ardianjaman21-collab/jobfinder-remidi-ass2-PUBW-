@extends('layouts.main')
@section('title', 'Lowongan')
@section('content')
@php $isAdmin = auth()->user()->role === 'admin'; @endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h2 class="h4 mb-0">Daftar Lowongan Kerja</h2>
    @if ($isAdmin)
        <a href="{{ route('lowongan.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Lowongan</a>
    @endif
</div>

<form method="GET" action="{{ route('lowongan.index') }}" class="row g-2 mb-3" novalidate>
    <div class="col-12 col-md-8">
        <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cari posisi, perusahaan, atau lokasi...">
    </div>
    <div class="col-6 col-md-2 d-grid"><button class="btn btn-outline-primary"><i class="bi bi-search"></i> Cari</button></div>
    <div class="col-6 col-md-2 d-grid"><a href="{{ route('lowongan.index') }}" class="btn btn-outline-secondary">Reset</a></div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th><th>Posisi</th><th>Perusahaan</th><th>Lokasi</th><th>Gaji</th><th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($lowongans as $i => $l)
                <tr>
                    <td>{{ $lowongans->firstItem() + $i }}</td>
                    <td class="fw-semibold">{{ $l->posisi }}</td>
                    <td>{{ $l->perusahaan }}</td>
                    <td>{{ $l->lokasi_kerja }}</td>
                    <td>{{ $l->gaji ? 'Rp '.number_format($l->gaji, 0, ',', '.') : '-' }}</td>
                    <td class="text-end text-nowrap">
                        @if ($isAdmin)
                            <a href="{{ route('lowongan.edit', $l) }}" class="btn btn-sm btn-warning">Edit</a>
                            <button type="button" class="btn btn-sm btn-danger btn-delete"
                                    data-url="{{ route('lowongan.destroy', $l) }}"
                                    data-name="{{ $l->posisi }} – {{ $l->perusahaan }}">Hapus</button>
                        @else
                            <a href="{{ route('lamaran.index', ['lowongan' => $l->id]) }}" class="btn btn-sm btn-success">Lamar</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-body-secondary py-4">Data lowongan tidak ditemukan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $lowongans->links() }}</div>

@if ($isAdmin)
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="deleteForm" class="modal-content">
            @csrf @method('DELETE')
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">Yakin ingin menghapus lowongan <strong id="deleteName"></strong>? Semua lamaran terkait juga akan terhapus.</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>
@push('scripts')
<script>
    $('.btn-delete').on('click', function () {
        $('#deleteForm').attr('action', $(this).data('url'));
        $('#deleteName').text($(this).data('name'));
        new bootstrap.Modal('#deleteModal').show();
    });
</script>
@endpush
@endif
@endsection