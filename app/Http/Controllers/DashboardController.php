<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Lamaran\Models\Lamaran;
use Modules\Lowongan\Models\Lowongan;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            return view('dashboard', [
                'totalLowongan' => Lowongan::count(),
                'totalLamaran' => Lamaran::count(),
                'lamaranTerbaru' => Lamaran::with(['user', 'lowongan'])->latest()->take(5)->get(),
            ]);
        }

        return view('dashboard', [
            'lamarans' => $user->lamarans()->with('lowongan')->latest()->get(),
        ]);
    }
}