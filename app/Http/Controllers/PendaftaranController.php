<?php

namespace App\Http\Controllers;

use App\Models\Pelatihan;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PendaftaranController extends Controller
{
    public function index(Request $request)
    {
        $pelatihans = Pelatihan::withCount('pendaftarans')
            ->where('status', 'buka')
            ->get();

        $terpilih = $request->query('pelatihan');

        return view('pendaftaran', compact('pelatihans', 'terpilih'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pelatihan_id' => 'required|exists:pelatihans,id',
            'nama'         => 'required|string|max:255',
            'nim'          => 'required|string|max:50',
            'kelas'        => 'required|string|max:50',
        ]);

        $pelatihan = Pelatihan::withCount('pendaftarans')->findOrFail($data['pelatihan_id']);

        if ($pelatihan->pendaftarans_count >= $pelatihan->kuota) {
            return back()->withInput()->withErrors(['pelatihan_id' => 'Kuota pelatihan ini sudah penuh.']);
        }

        $sudah = Pendaftaran::where('user_id', Auth::id())
            ->where('pelatihan_id', $data['pelatihan_id'])
            ->exists();

        if ($sudah) {
            return back()->withInput()->withErrors(['pelatihan_id' => 'Kamu sudah mendaftar di pelatihan ini.']);
        }

        $data['user_id'] = Auth::id();
        Pendaftaran::create($data);

        return redirect()->route('pendaftaran')->with('success', 'Pendaftaran berhasil dikirim!');
    }
};