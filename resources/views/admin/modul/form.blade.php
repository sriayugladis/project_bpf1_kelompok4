@extends('layouts.app')
@php $edit = $modul->exists; @endphp
@section('title', ($edit ? 'Edit' : 'Tambah') . ' Modul - Cisco Netriders')

@section('content')
<div class="page"><div class="wrap" style="max-width:760px">
  <a href="{{ route('admin.modul.index') }}" class="back">&larr; Kembali ke daftar modul</a>
  <h1>{{ $edit ? 'Edit modul' : 'Tambah modul' }}</h1>
  <p class="sub">Isi minimal judul. Materi bisa berupa teks, file upload, link, atau kombinasi ketiganya.</p>

  <form method="POST" enctype="multipart/form-data" class="box"
        action="{{ $edit ? route('admin.modul.update', $modul) : route('admin.modul.store') }}">
    @csrf
    @if ($edit) @method('PUT') @endif

    <div class="grid2">
      <div>
        <label for="pertemuan">Pertemuan ke-</label>
        <input id="pertemuan" type="number" min="1" name="pertemuan" value="{{ old('pertemuan', $modul->pertemuan) }}">
        @error('pertemuan') <div class="err">{{ $message }}</div> @enderror
      </div>
      <div>
        <label for="level">Level</label>
        <select id="level" name="level">
          @foreach (['dasar', 'menengah', 'lanjut'] as $l)
            <option value="{{ $l }}" @selected(old('level', $modul->level) === $l)>{{ ucfirst($l) }}</option>
          @endforeach
        </select>
        @error('level') <div class="err">{{ $message }}</div> @enderror
      </div>
    </div>

    <label for="judul">Judul modul</label>
    <input id="judul" name="judul" value="{{ old('judul', $modul->judul) }}" placeholder="Contoh: VLAN dan InterVLAN">
    @error('judul') <div class="err">{{ $message }}</div> @enderror

    <label for="deskripsi">Deskripsi singkat (tampil di daftar modul)</label>
    <input id="deskripsi" name="deskripsi" value="{{ old('deskripsi', $modul->deskripsi) }}" maxlength="1000">
    @error('deskripsi') <div class="err">{{ $message }}</div> @enderror

    <label for="pelatihan_id">Pelatihan terkait (opsional)</label>
    <select id="pelatihan_id" name="pelatihan_id">
      <option value="">- Tidak terkait pelatihan tertentu -</option>
      @foreach ($pelatihans as $p)
        <option value="{{ $p->id }}" @selected((string) old('pelatihan_id', $modul->pelatihan_id) === (string) $p->id)>{{ $p->judul }}</option>
      @endforeach
    </select>
    @error('pelatihan_id') <div class="err">{{ $message }}</div> @enderror

    <label for="isi">Isi materi (teks)</label>
    <textarea id="isi" name="isi" style="min-height:260px" placeholder="Tempel materi di sini">{{ old('isi', $modul->isi) }}</textarea>
    <div class="hint">Boleh format Markdown: <code>## Judul bagian</code>, <code>**tebal**</code>, <code>- poin</code>, tabel, dan blok kode dengan tiga backtick.</div>
    @error('isi') <div class="err">{{ $message }}</div> @enderror

    <label for="file">Upload file (opsional)</label>
    @if ($edit && $modul->file_path)
      <div class="hint" style="margin:0 0 8px">
        File sekarang: <a href="{{ $modul->fileUrl() }}" target="_blank" style="color:var(--blue);font-weight:600">{{ $modul->file_name }}</a>.
        Upload file baru untuk menggantinya.
      </div>
      <label style="display:flex;gap:8px;align-items:center;font-weight:400;margin:0 0 8px">
        <input type="checkbox" name="hapus_file" value="1" style="width:auto"> Hapus file ini
      </label>
    @endif
    <input id="file" type="file" name="file">
    <div class="hint">PDF, PPT/PPTX, DOC/DOCX, XLS/XLSX, ZIP, PKT (Packet Tracer), atau gambar. Maksimal 50 MB.</div>
    @error('file') <div class="err">{{ $message }}</div> @enderror

    <label for="link">Link (opsional)</label>
    <input id="link" type="url" name="link" value="{{ old('link', $modul->hasLink() ? $modul->link : '') }}" placeholder="https://drive.google.com/...">
    @error('link') <div class="err">{{ $message }}</div> @enderror

    <p style="margin:24px 0 0;display:flex;gap:10px">
      <button class="btn btn-blue">{{ $edit ? 'Simpan perubahan' : 'Simpan modul' }}</button>
      <a href="{{ route('admin.modul.index') }}" class="btn btn-ghost">Batal</a>
    </p>
  </form>
</div></div>
@endsection