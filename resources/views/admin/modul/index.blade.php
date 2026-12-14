@extends('layouts.app')
@section('title', 'Kelola Modul - Cisco Netriders')

@section('content')
<div class="page"><div class="wrap">
  <div class="toolbar">
    <div>
      <h1>Kelola modul</h1>
      <p class="sub" style="margin:4px 0 0">Tambah modul, upload file, atau pasang link. Semua tersimpan di database.</p>
    </div>
    <a href="{{ route('admin.modul.create') }}" class="btn btn-blue">+ Tambah modul</a>
  </div>

  @if (session('success')) <div class="ok">{{ session('success') }}</div> @endif

  <div class="box" style="padding:0;overflow-x:auto">
    <table>
      <thead><tr><th>Pertemuan</th><th>Judul</th><th>Level</th><th>Isi</th><th>Aksi</th></tr></thead>
      <tbody>
        @forelse ($moduls as $m)
          <tr>
            <td>{{ $m->pertemuan }}</td>
            <td><b>{{ $m->judul }}</b>@if ($m->pelatihan)<div style="font-size:12px;color:var(--muted)">{{ $m->pelatihan->judul }}</div>@endif</td>
            <td><span class="badge">{{ $m->level }}</span></td>
            <td>
              <div class="tags">
                @if ($m->isi)<span class="tag-s">Materi</span>@endif
                @if ($m->file_path)<span class="tag-s">File</span>@endif
                @if ($m->hasLink())<span class="tag-s">Link</span>@endif
                @if (!$m->isi && !$m->file_path && !$m->hasLink())<span class="tag-s">Kosong</span>@endif
              </div>
            </td>
            <td>
              <div class="aksi">
                <a href="{{ route('modul.show', $m) }}" class="btn btn-ghost btn-sm">Lihat</a>
                <a href="{{ route('admin.modul.edit', $m) }}" class="btn btn-ghost btn-sm">Edit</a>
                <form method="POST" action="{{ route('admin.modul.destroy', $m) }}" onsubmit="return confirm('Hapus modul ini? File yang diupload juga ikut terhapus.')">
                  @csrf @method('DELETE')
                  <button class="btn btn-red btn-sm">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" style="text-align:center;color:var(--muted)">Belum ada modul. Klik "Tambah modul" untuk mulai.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div></div>
@endsection