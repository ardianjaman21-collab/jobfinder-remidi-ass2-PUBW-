<?php

namespace Modules\Lamaran\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Modules\Lamaran\Http\Requests\LamaranRequest;
use Modules\Lamaran\Models\Lamaran;
use Modules\Lowongan\Models\Lowongan;

class LamaranController extends Controller
{
    public function index()
    {
        return view('lamaran::index', [
            'lowongans' => Lowongan::orderBy('posisi')->get(['id', 'posisi', 'perusahaan']),
        ]);
    }

    public function data()
    {
        $query = Lamaran::with(['lowongan:id,posisi,perusahaan', 'user:id,name'])->latest();

        if (auth()->user()->role !== 'admin') {
            $query->where('user_id', auth()->id());
        }

        $data = $query->get()->map(fn ($l) => [
            'id' => $l->id,
            'pelamar' => $l->user->name ?? '-',
            'lowongan_id' => $l->lowongan_id,
            'lowongan' => ($l->lowongan->posisi ?? '-').' – '.($l->lowongan->perusahaan ?? ''),
            'deskripsi_lamaran' => $l->deskripsi_lamaran,
            'nama_cv' => $l->nama_cv,
            'cv_url' => $l->cv_file ? asset('storage/'.$l->cv_file) : null,
            'tanggal' => $l->created_at->format('d M Y H:i'),
        ]);

        return response()->json(['data' => $data]);
    }

    public function store(LamaranRequest $request)
    {
        $data = $request->validated();
        unset($data['cv']);
        $data['user_id'] = auth()->id();

        if ($request->hasFile('cv')) {
            $file = $request->file('cv');
            $data['cv_file'] = $file->store('cv', 'public');
            $data['nama_cv'] = $file->getClientOriginalName();
        }

        $lamaran = Lamaran::create($data);

        return response()->json(['message' => 'Lamaran berhasil dikirim.', 'id' => $lamaran->id], 201);
    }

    public function update(LamaranRequest $request, Lamaran $lamaran)
    {
        abort_if((int) $lamaran->user_id !== (int) auth()->id(), 403, 'Anda hanya boleh mengubah lamaran milik sendiri.');

        $data = $request->validated();
        unset($data['cv']);

        if ($request->hasFile('cv')) {
            if ($lamaran->cv_file) {
                Storage::disk('public')->delete($lamaran->cv_file);
            }
            $file = $request->file('cv');
            $data['cv_file'] = $file->store('cv', 'public');
            $data['nama_cv'] = $file->getClientOriginalName();
        }

        $lamaran->update($data);

        return response()->json(['message' => 'Lamaran berhasil diubah.']);
    }

    public function destroy(Lamaran $lamaran)
    {
        $isAdmin = auth()->user()->role === 'admin';
        abort_if(! $isAdmin && (int) $lamaran->user_id !== (int) auth()->id(), 403, 'Anda hanya boleh menghapus lamaran milik sendiri.');

        if ($lamaran->cv_file) {
            Storage::disk('public')->delete($lamaran->cv_file);
        }
        $lamaran->delete();

        return response()->json(['message' => 'Lamaran berhasil dihapus.']);
    }
}