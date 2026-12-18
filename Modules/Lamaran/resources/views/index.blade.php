@extends('layouts.main')
@section('title', 'Lamaran')
@section('content')
@php $isAdmin = auth()->user()->role === 'admin'; @endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h2 class="h4 mb-0">{{ $isAdmin ? 'Semua Lamaran' : 'Lamaran Saya' }}</h2>
    @if (! $isAdmin)
        <button type="button" class="btn btn-primary" id="btn-add"><i class="bi bi-plus-lg"></i> Kirim Lamaran</button>
    @endif
</div>

<div id="alert-box"></div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    @if ($isAdmin)<th>Pelamar</th>@endif
                    <th>Lowongan</th><th>Deskripsi</th><th>CV</th><th>Tanggal</th><th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody id="tbody">
                <tr><td colspan="7" class="text-center py-4 text-body-secondary">Memuat data...</td></tr>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="lamaranModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="form-lamaran" class="modal-content ajax-form" enctype="multipart/form-data" novalidate>
            <div class="modal-header">
                <h5 class="modal-title" id="modal-title">Kirim Lamaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="lowongan_id" class="form-label">Lowongan</label>
                    <select id="lowongan_id" name="lowongan_id" class="form-select">
                        <option value="">-- Pilih lowongan --</option>
                        @foreach ($lowongans as $l)
                            <option value="{{ $l->id }}">{{ $l->posisi }} – {{ $l->perusahaan }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback" id="err-lowongan_id"></div>
                </div>
                <div class="mb-3">
                    <label for="deskripsi_lamaran" class="form-label">Deskripsi Singkat</label>
                    <textarea id="deskripsi_lamaran" name="deskripsi_lamaran" rows="4" class="form-control" placeholder="Ceritakan singkat tentang diri Anda"></textarea>
                    <div class="invalid-feedback" id="err-deskripsi_lamaran"></div>
                </div>
                <div class="mb-1">
                    <label for="cv" class="form-label">CV (pdf/doc/docx, maks. 2 MB)</label>
                    <input type="file" id="cv" name="cv" class="form-control" accept=".pdf,.doc,.docx">
                    <div class="invalid-feedback" id="err-cv"></div>
                    <div class="form-text" id="cv-hint"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary" id="btn-submit">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">Yakin ingin menghapus lamaran ini?</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="btn-confirm-delete">Ya, Hapus</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const IS_ADMIN = @json($isAdmin);
    const URL_DATA = @json(route('lamaran.data'));
    const URL_STORE = @json(route('lamaran.store'));
    const URL_BASE = @json(url('lamaran'));

    const lamaranModal = new bootstrap.Modal('#lamaranModal');
    const deleteModal = new bootstrap.Modal('#deleteModal');
    let editingId = null;
    let deleteId = null;
    let rows = {};

    function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }

    function showAlert(msg, type = 'success') {
        $('#alert-box').html(
            `<div class="alert alert-${type} alert-dismissible fade show" role="alert">${esc(msg)}
             <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>`
        );
    }

    function clearErrors() {
        $('#form-lamaran .is-invalid').removeClass('is-invalid');
        $('#form-lamaran .invalid-feedback').text('');
    }

    function loadData() {
        $.ajax({ url: URL_DATA, method: 'GET', dataType: 'json' })
            .done(function (res) {
                rows = {};
                const cols = IS_ADMIN ? 7 : 6;
                if (!res.data.length) {
                    $('#tbody').html(`<tr><td colspan="${cols}" class="text-center py-4 text-body-secondary">Belum ada data lamaran.</td></tr>`);
                    return;
                }
                let html = '';
                res.data.forEach(function (r, i) {
                    rows[r.id] = r;
                    html += `<tr>
                        <td>${i + 1}</td>
                        ${IS_ADMIN ? `<td>${esc(r.pelamar)}</td>` : ''}
                        <td>${esc(r.lowongan)}</td>
                        <td>${esc(r.deskripsi_lamaran.length > 60 ? r.deskripsi_lamaran.substring(0, 60) + '...' : r.deskripsi_lamaran)}</td>
                        <td>${r.cv_url ? `<a href="${esc(r.cv_url)}" target="_blank" class="btn btn-sm btn-outline-primary">Lihat CV</a>` : '-'}</td>
                        <td class="text-nowrap">${esc(r.tanggal)}</td>
                        <td class="text-end text-nowrap">
                            ${IS_ADMIN ? '' : `<button class="btn btn-sm btn-warning btn-edit" data-id="${r.id}">Edit</button>`}
                            <button class="btn btn-sm btn-danger btn-delete" data-id="${r.id}">Hapus</button>
                        </td>
                    </tr>`;
                });
                $('#tbody').html(html);
            })
            .fail(function () {
                $('#tbody').html('<tr><td colspan="7" class="text-center text-danger py-4">Gagal memuat data.</td></tr>');
            });
    }

    function openAdd(lowonganId) {
        editingId = null;
        clearErrors();
        $('#form-lamaran')[0].reset();
        $('#modal-title').text('Kirim Lamaran');
        $('#cv-hint').text('');
        if (lowonganId) { $('#lowongan_id').val(lowonganId); }
        lamaranModal.show();
    }
    $('#btn-add').on('click', function () { openAdd(null); });

    $(document).on('click', '.btn-edit', function () {
        const r = rows[$(this).data('id')];
        editingId = r.id;
        clearErrors();
        $('#form-lamaran')[0].reset();
        $('#modal-title').text('Ubah Lamaran');
        $('#lowongan_id').val(r.lowongan_id);
        $('#deskripsi_lamaran').val(r.deskripsi_lamaran);
        $('#cv-hint').text(r.nama_cv ? 'CV saat ini: ' + r.nama_cv + ' (kosongkan jika tidak ingin mengganti)' : '');
        lamaranModal.show();
    });

    
    $('#form-lamaran').on('submit', function (e) {
        e.preventDefault();
        clearErrors();

        const fd = new FormData(this);
        let url = URL_STORE;
        if (editingId) {
            url = URL_BASE + '/' + editingId;
            fd.append('_method', 'PUT'); 
        }

        $('#btn-submit').prop('disabled', true);
        $.ajax({ url: url, method: 'POST', data: fd, processData: false, contentType: false, dataType: 'json' })
            .done(function (res) {
                lamaranModal.hide();
                showAlert(res.message);
                loadData();
            })
            .fail(function (xhr) {
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    $.each(xhr.responseJSON.errors, function (field, msgs) {
                        $('#' + field).addClass('is-invalid');
                        $('#err-' + field).text(msgs[0]);
                    });
                } else {
                    showAlert((xhr.responseJSON && xhr.responseJSON.message) || 'Terjadi kesalahan pada server.', 'danger');
                }
            })
            .always(function () { $('#btn-submit').prop('disabled', false); });
    });

    $(document).on('click', '.btn-delete', function () {
        deleteId = $(this).data('id');
        deleteModal.show();
    });
    $('#btn-confirm-delete').on('click', function () {
        $.ajax({ url: URL_BASE + '/' + deleteId, method: 'DELETE', dataType: 'json' })
            .done(function (res) { deleteModal.hide(); showAlert(res.message); loadData(); })
            .fail(function (xhr) {
                deleteModal.hide();
                showAlert((xhr.responseJSON && xhr.responseJSON.message) || 'Gagal menghapus data.', 'danger');
            });
    });

    loadData();
    const pre = new URLSearchParams(window.location.search).get('lowongan');
    if (pre && !IS_ADMIN) { openAdd(pre); }
</script>
@endpush