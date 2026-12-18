<?php

namespace Modules\Lowongan\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Lowongan\Http\Requests\LowonganRequest;
use Modules\Lowongan\Models\Lowongan;

class LowonganController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $lowongans = Lowongan::query()
            ->when($q, function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('posisi', 'like', "%{$q}%")
                      ->orWhere('perusahaan', 'like', "%{$q}%")
                      ->orWhere('lokasi_kerja', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('lowongan::index', compact('lowongans', 'q'));
    }

    public function create()
    {
        return view('lowongan::form', ['lowongan' => new Lowongan()]);
    }

    public function store(LowonganRequest $request)
    {
        Lowongan::create($request->validated());

        return redirect()->route('lowongan.index')->with('success', 'Lowongan berhasil ditambahkan.');
    }

    public function edit(Lowongan $lowongan)
    {
        return view('lowongan::form', compact('lowongan'));
    }

    public function update(LowonganRequest $request, Lowongan $lowongan)
    {
        $lowongan->update($request->validated());

        return redirect()->route('lowongan.index')->with('success', 'Lowongan berhasil diubah.');
    }

    public function destroy(Lowongan $lowongan)
    {
        $lowongan->delete();

        return redirect()->route('lowongan.index')->with('success', 'Lowongan berhasil dihapus.');
    }
}