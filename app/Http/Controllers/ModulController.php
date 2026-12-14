<?php

namespace App\Http\Controllers;

use App\Models\Modul;
use Illuminate\Http\Request;

class ModulController extends Controller
{
    public function index(Request $request)
    {
        $level = $request->query('level');

        if (!in_array($level, ['dasar', 'menengah', 'lanjut'])) {
            $level = null;
        }

        $moduls = Modul::when($level, fn ($q) => $q->where('level', $level))
            ->orderBy('pertemuan')
            ->get();

        return view('modul', compact('moduls', 'level'));
    }

    public function show(Modul $modul)
    {
        $modul->load('pelatihan');

        return view('modul-detail', compact('modul'));
    }
}


