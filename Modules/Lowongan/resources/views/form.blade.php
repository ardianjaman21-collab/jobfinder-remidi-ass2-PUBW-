@extends('layouts.main')
@section('title', $lowongan->exists ? 'Edit Lowongan' : 'Tambah Lowongan')
@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h2 class="h4 mb-3">{{ $lowongan->exists ? 'Edit Lowongan' : 'Tambah Lowongan' }}</h2>

                <form method="POST" action="{{ $lowongan->exists ? route('lowongan.update', $lowongan) : route('lowongan.store') }}" novalidate>
                    @csrf
                    @if ($lowongan->exists) @method('PUT') @endif

                    <div class="mb-3">
                        <label for="posisi" class="form-label">Posisi</label>
                        <input type="text" id="posisi" name="posisi" value="{{ old('posisi', $lowongan->posisi) }}" class="form-control @error('posisi') is-invalid @enderror">
                        @error('posisi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="perusahaan" class="form-label">Perusahaan</label>
                        <input type="text" id="perusahaan" name="perusahaan" value="{{ old('perusahaan', $lowongan->perusahaan) }}" class="form-control @error('perusahaan') is-invalid @enderror">
                        @error('perusahaan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="lokasi_kerja" class="form-label">Lokasi Kerja</label>
                        <input type="text" id="lokasi_kerja" name="lokasi_kerja" value="{{ old('lokasi_kerja', $lowongan->lokasi_kerja) }}" class="form-control @error('lokasi_kerja') is-invalid @enderror">
                        @error('lokasi_kerja') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="gaji" class="form-label">Gaji (Rp) <small class="text-body-secondary">opsional</small></label>
                        <input type="text" id="gaji" name="gaji" value="{{ old('gaji', $lowongan->gaji) }}" class="form-control @error('gaji') is-invalid @enderror" placeholder="contoh: 4500000">
                        @error('gaji') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi <small class="text-body-secondary">opsional</small></label>
                        <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $lowongan->deskripsi) }}</textarea>
                        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-primary">Simpan</button>
                        <a href="{{ route('lowongan.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection