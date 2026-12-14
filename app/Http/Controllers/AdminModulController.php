<?php

namespace App\Http\Controllers;

use App\Models\Modul;
use App\Models\Pelatihan;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AdminModulController extends Controller
{
    public function index()
    {
        $moduls = Modul::with('pelatihan')->orderBy('pertemuan')->orderBy('id')->get();

        return view('admin.modul.index', compact('moduls'));
    }

    public function create()
    {
        return view('admin.modul.form', [
            'modul'      => new Modul(['pertemuan' => (Modul::max('pertemuan') ?? 0) + 1, 'level' => 'dasar']),
            'pelatihans' => Pelatihan::orderBy('judul')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('file')) {
            [$data['file_path'], $data['file_name']] = $this->simpanFile($request->file('file'));
        }
        unset($data['file']);

        $modul = Modul::create($data);

        return redirect()->route('admin.modul.index')
            ->with('success', "Modul \"{$modul->judul}\" berhasil ditambahkan.");
    }

    public function edit(Modul $modul)
    {
        return view('admin.modul.form', [
            'modul'      => $modul,
            'pelatihans' => Pelatihan::orderBy('judul')->get(),
        ]);
    }

    public function update(Request $request, Modul $modul)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('file')) {
            $this->hapusFile($modul->file_path);
            [$data['file_path'], $data['file_name']] = $this->simpanFile($request->file('file'));
        } elseif ($request->boolean('hapus_file')) {
            $this->hapusFile($modul->file_path);
            $data['file_path'] = null;
            $data['file_name'] = null;
        }
        unset($data['file']);

        $modul->update($data);

        return redirect()->route('admin.modul.index')
            ->with('success', "Modul \"{$modul->judul}\" berhasil diperbarui.");
    }

    public function destroy(Modul $modul)
    {
        $this->hapusFile($modul->file_path);
        $judul = $modul->judul;
        $modul->delete();

        return redirect()->route('admin.modul.index')
            ->with('success', "Modul \"{$judul}\" dihapus.");
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'pelatihan_id' => 'nullable|exists:pelatihans,id',
            'pertemuan'    => 'required|integer|min:1',
            'judul'        => 'required|string|max:255',
            'deskripsi'    => 'nullable|string|max:1000',
            'level'        => 'required|in:dasar,menengah,lanjut',
            'isi'          => 'nullable|string',
            'link'         => 'nullable|url|max:500',
            'file'         => 'nullable|file|max:51200|extensions:pdf,ppt,pptx,doc,docx,xls,xlsx,zip,pkt,jpg,jpeg,png,gif,webp',
        ], [
            'file.max'        => 'Ukuran file maksimal 50 MB. Untuk file besar, pakai link Drive saja.',
            'file.extensions' => 'Format file tidak didukung (boleh: pdf, ppt/pptx, doc/docx, xls/xlsx, zip, pkt, gambar).',
            'file.uploaded'   => 'File gagal diupload. Kemungkinan lebih besar dari batas upload_max_filesize di php.ini.',
            'link.url'        => 'Link harus diawali http:// atau https://',
        ]);
    }

    private function simpanFile(UploadedFile $file): array
    {
        $asli = $file->getClientOriginalName();
        $nama = Str::slug(pathinfo($asli, PATHINFO_FILENAME)) ?: 'modul';
        $nama .= '-' . Str::lower(Str::random(6)) . '.' . strtolower($file->getClientOriginalExtension());

        File::ensureDirectoryExists(public_path('uploads/modul'));
        $file->move(public_path('uploads/modul'), $nama);

        return ['uploads/modul/' . $nama, $asli];
    }

    private function hapusFile(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/modul/')) {
            File::delete(public_path($path));
        }
    }
}