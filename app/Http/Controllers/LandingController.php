<?php

namespace App\Http\Controllers;

use App\Models\Penyakit;
use App\Models\Gejala;
use App\Models\Rule;
use App\Models\Konsultasi;

class LandingController extends Controller
{
    public function index()
    {
        $totalPenyakit   = Penyakit::count();
        $totalGejala     = Gejala::count();
        $totalRule       = Rule::count();
        $totalKonsultasi = Konsultasi::count();

        // Ambil 6 penyakit untuk ditampilkan di landing page
        $penyakitList = Penyakit::withCount('rules')
            ->orderBy('kode')
            ->limit(6)
            ->get();

        return view('landing', compact(
            'totalPenyakit',
            'totalGejala',
            'totalRule',
            'totalKonsultasi',
            'penyakitList'
        ));
    }
}