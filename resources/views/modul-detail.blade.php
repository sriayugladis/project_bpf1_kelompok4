@extends('layouts.app')
@section('title', $modul->judul . ' - Cisco Netriders')

@section('content')
<div class="page"><div class="wrap narrow">
  <p style="margin:0 0 12px">
    <a href="{{ route('modul') }}" style="color:var(--blue);font-size:13px;font-weight:600">&larr; Kembali ke daftar modul</a>
  </p>

  <h1>{{ $modul->judul }}</h1>
  <p class="sub">Pertemuan {{ $modul->pertemuan }} · <span class="badge">{{ $modul->level }}</span></p>

  <div class="box" style="line-height:1.7">
    @if ($modul->isi)
      {!! nl2br(e($modul->isi)) !!}
    @else
      <p style="color:var(--muted)">Materi untuk modul ini belum tersedia.</p>
    @endif
  </div>
</div></div>
@endsection