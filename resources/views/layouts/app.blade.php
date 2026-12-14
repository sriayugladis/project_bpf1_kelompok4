<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'UKM Cisco Netriders Community')</title>
<style>
:root{--blue:#2f7be0;--blue-d:#1f5fb8;--navy:#0f1115;--yellow:#ffd966;--line:#2a2f36;--ink:#1c2430;--muted:#6b7686}
{box-sizing:border-box}
body{margin:0;font-family:Inter,system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--ink);background:#f4f7fb;line-height:1.5}
a{color:inherit;text-decoration:none}
.wrap{max-width:1100px;margin:0 auto;padding:0 20px}

/ Navbar /
.nav{background:var(--blue);color:#fff}
.nav .wrap{display:flex;align-items:center;gap:28px;height:64px}
.nav .logo img{height:34px;display:block}
.nav .links{display:flex;gap:22px;font-size:14px;font-weight:600;flex:1}
.nav .links a{opacity:.9;padding:4px 0;border-bottom:2px solid transparent}
.nav .links a:hover,.nav .links a.on{opacity:1;border-color:#fff}
.nav .auth{display:flex;gap:8px;align-items:center;font-size:13px}
.nav form{margin:0}

/ Tombol */
.btn{display:inline-block;padding:8px 16px;border-radius:8px;font-size:13px;font-weight:700;border:1px solid transparent;cursor:pointer;font-family:inherit}
.btn-white{background:#fff;color:var(--blue)}
.btn-line{background:transparent;color:#fff;border-color:rgba(255,255,255,.7)}
.btn-blue{background:var(--blue);color:#fff}
.btn-blue:hover{background:var(--blue-d)}
.btn-dark{background:transparent;color:#fff;border-color:rgba(255,255,255,.5)}
.btn-dark:hover{border-color:#fff;background:rgba(255,255,255,.14)}
.btn[disabled],.btn.off{opacity:.45;pointer-events:none}
﻿
.hero{background:var(--blue);color:#fff;padding:56px 0 0}
.hero-grid{display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:center}
.tag{display:inline-block;font-size:12px;font-weight:700;letter-spacing:.04em;background:rgba(255,255,255,.16);padding:6px 12px;border-radius:6px;margin-bottom:16px}
.hero h1{font-size:40px;line-height:1.1;margin:0 0 16px}
.hl{color:var(--yellow)}
.hero p{margin:0 0 24px;opacity:.9;max-width:44ch}
.hero .btns{display:flex;gap:10px;flex-wrap:wrap}
.photo{position:relative;background:#fff;border-radius:14px;padding:8px;box-shadow:0 8px 0 -2px rgba(255,255,255,.7),0 16px 0 -4px rgba(255,255,255,.45)}
.photo .lbl{position:absolute;top:14px;left:14px;background:var(--blue);color:#fff;font-size:12px;font-weight:700;padding:4px 10px;border-radius:6px}
.photo img,.photo .ph{width:100%;height:260px;object-fit:cover;border-radius:10px;display:block}
.photo .ph{background:linear-gradient(135deg,#0f3c7a,#2f7be0);display:grid;place-items:center;color:#cfe2ff;font-size:13px;text-align:center;padding:20px}
.stats{background:#fff;color:var(--ink);border-radius:14px;margin:48px auto -40px;display:grid;grid-template-columns:repeat(3,1fr);box-shadow:0 6px 20px rgba(15,40,90,.15);position:relative;max-width:820px}
.stat{padding:20px;text-align:center}
.stat+.stat{border-left:1px solid #e3e8f0}
.stat b{display:block;font-size:22px;color:var(--blue)}
.stat span{font-size:13px;color:var(--muted)}

/ Pelatihan terdekat (gradasi biru) */
.dark{background:linear-gradient(180deg,#2f7be0 0%,#1f62c4 26%,#144690 58%,#0a2760 100%);color:#fff;padding:88px 0 72px}
.dark h2{font-size:22px;margin:0 0 20px}
.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.card{border:1px solid rgba(255,255,255,.22);border-radius:12px;padding:18px;background:rgba(255,255,255,.09)}
.card h3{font-size:15px;margin:0 0 4px}
.card .meta{font-size:12px;color:#d3e3ff;margin-bottom:14px}
.bar{height:5px;border-radius:5px;background:rgba(255,255,255,.2);overflow:hidden;margin-bottom:6px}
.bar i{display:block;height:100%;background:var(--yellow)}
.card .cnt{font-size:12px;color:#d3e3ff;margin-bottom:14px}

/* Halaman dalam */
.page{padding:40px 0 64px}
.page h1{margin:0 0 4px;font-size:26px}
.page .sub{color:var(--muted);margin:0 0 24px}
.box{background:#fff;border:1px solid #e3e8f0;border-radius:12px;padding:24px}
label{display:block;font-size:13px;font-weight:600;margin:14px 0 6px}
input,select,textarea{width:100%;padding:10px 12px;border:1px solid #cfd7e3;border-radius:8px;font:inherit;background:#fff}
input:focus,select:focus,textarea:focus{outline:2px solid var(--blue);border-color:transparent}
.err{color:#c0392b;font-size:12px;margin-top:4px}
.ok{background:#e7f7ee;color:#17693c;border:1px solid #b9e4cb;border-radius:8px;padding:12px 16px;margin-bottom:16px;font-size:14px}
.narrow{max-width:440px;margin:0 auto}
table{width:100%;border-collapse:collapse;font-size:14px}
th,td{text-align:left;padding:12px 14px;border-bottom:1px solid #eef1f6}
th{font-size:12px;color:var(--muted);background:#f8fafd}
.chips{display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap}
.chip{padding:6px 14px;border-radius:20px;font-size:13px;font-weight:600;background:#fff;border:1px solid #cfd7e3}
.chip.on{background:var(--blue);color:#fff;border-color:var(--blue)}
.badge{font-size:12px;padding:2px 10px;border-radius:12px;background:#e8f0fd;color:var(--blue-d);font-weight:600}

footer{background:linear-gradient(180deg,#0a2760,#071c47);color:#c3d5f5;font-size:13px;padding:28px 0;border-top:1px solid rgba(255,255,255,.12)}
footer a{color:#fff;font-weight:600;text-decoration:underline;cursor:pointer}
footer b{color:#fff}


/* Slideshow foto hero */

.photo .slides{position:relative;height:260px;border-radius:10px;overflow:hidden;background:linear-gradient(135deg,#0f3c7a,#2f7be0)}
.photo .slides img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:0;transition:opacity .8s ease}
.photo .slides img.on{opacity:1}
.dots{position:absolute;bottom:20px;left:0;right:0;display:flex;justify-content:center;gap:6px}
.dots button{width:8px;height:8px;border-radius:8px;border:0;padding:0;background:rgba(255,255,255,.6);cursor:pointer;transition:width .2s}
.dots button.on{background:#fff;width:22px}

/ Tombol & popup Hubungi kami */
.fab{position:fixed;right:20px;bottom:20px;width:54px;height:54px;border-radius:50%;background:var(--blue);color:#fff;border:2px solid #fff;box-shadow:0 6px 18px rgba(10,39,96,.4);cursor:pointer;display:grid;place-items:center;z-index:50}
.fab:hover{background:var(--blue-d)}
.fab svg{width:26px;height:26px}
.fab:focus-visible,.dots button:focus-visible{outline:3px solid var(--yellow);outline-offset:2px}
dialog.kontak{border:0;border-radius:14px;padding:0;width:min(440px,92vw);color:var(--ink);box-shadow:0 20px 60px rgba(8,30,80,.45)}
dialog.kontak::backdrop{background:rgba(8,30,80,.6)}
.kontak-head{background:linear-gradient(135deg,#2f7be0,#144690);color:#fff;padding:20px 24px}
.kontak-head h3{margin:0 0 2px;font-size:18px}
.kontak-head p{margin:0;font-size:13px;opacity:.9}
.kontak-body{padding:20px 24px 24px}

.kontak-item{display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid #eef1f6}
.kontak-item:last-of-type{border-bottom:0}
.kontak-item small{display:block;color:var(--muted);font-size:12px}
.kontak-item b{display:block;font-size:14px}
.kontak-item .go{margin-left:auto}
.kontak-ico{width:38px;height:38px;border-radius:10px;background:#e8f0fd;color:var(--blue-d);display:grid;place-items:center;flex:none}
.kontak-ico svg{width:20px;height:20px}
.kontak-body .tutup{margin-top:14px;width:100%;background:#f4f7fb;border-color:#e3e8f0;color:var(--ink)}

/* Form, admin, rekap */
textarea{min-height:140px;resize:vertical}
.grid2{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.two{display:grid;grid-template-columns:1fr 1fr;gap:24px;align-items:start}
.hint{font-size:12px;color:var(--muted);margin-top:4px}
.btn-sm{padding:5px 12px;font-size:12px}
.btn-red{background:#fff;color:#c0392b;border-color:#e6b8b2}
.btn-red:hover{background:#fdf1ef}
.btn-ghost{background:#fff;color:var(--blue-d);border-color:#cfd7e3}
.toolbar{display:flex;justify-content:space-between;align-items:flex-end;gap:12px;flex-wrap:wrap;margin-bottom:20px}
.toolbar h1{margin:0}
.aksi{display:flex;gap:6px;flex-wrap:wrap}
.aksi form{margin:0}
.tags{display:flex;gap:4px;flex-wrap:wrap}
.tag-s{font-size:11px;padding:1px 8px;border-radius:10px;background:#eef1f6;color:var(--muted);font-weight:600}
.recap{border:1px solid #e3e8f0;border-radius:12px;padding:18px;background:#fff;margin-bottom:14px}
.recap.baru{border-color:#8fd0aa;background:#f3fbf6}
.recap h3{margin:0 0 2px;font-size:16px}
.recap .tgl{font-size:12px;color:var(--muted);margin-bottom:12px}
.dl{display:grid;grid-template-columns:120px 1fr;gap:6px 14px;font-size:14px;margin:0}
.dl dt{color:var(--muted)}

@media(max-width:800px){
 .hero-grid,.grid{grid-template-columns:1fr}
 .hero h1{font-size:30px}
 .stats{grid-template-columns:1fr}
 .two,.grid2{grid-template-columns:1fr}
 .dl{grid-template-columns:100px 1fr}
 .stat+.stat{border-left:0;border-top:1px solid #e3e8f0}
 .nav .wrap{flex-wrap:wrap;height:auto;padding-top:12px;padding-bottom:12px;gap:12px}
}
</style>
</head>
<body>

<nav class="nav">
  <div class="wrap">
    <a href="{{ route('home') }}" class="logo"><img src="{{ asset('images/cisco-logo.svg') }}" alt="Cisco"></a>
    <div class="links">
      <a href="{{ route('pendaftaran') }}" class="{{ request()->routeIs('pendaftaran') ? 'on' : '' }}">Pendaftaran</a>
      <a href="{{ route('modul') }}" class="{{ request()->routeIs('modul', 'modul.show') ? 'on' : '' }}">Modul</a>
      @auth
        @if (auth()->user()->isAdmin())
          <a href="{{ route('admin.modul.index') }}" class="{{ request()->routeIs('admin.*') ? 'on' : '' }}">Kelola Modul</a>
        @endif
      @endauth
    </div>
    <div class="auth">
      @auth
        <span>{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-line">Logout</button></form>
      @else
        <a href="{{ route('login') }}" class="btn btn-line">Login</a>
        <a href="{{ route('register') }}" class="btn btn-white">Register</a>
      @endauth
    </div>
  </div>
</nav>
@yield('content')

<footer id="kontak">
  <div class="wrap">
    <b>UKM Cisco Netriders Community</b><br>
    Ada pertanyaan? <a data-open-kontak role="button" tabindex="0">Hubungi kami</a>
  </div>
</footer>

{{-- Tombol melayang + popup kontak. Datanya diatur di config/kontak.php --}}
<button type="button" class="fab" data-open-kontak aria-label="Hubungi kami" title="Hubungi kami">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H8l-5 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
</button>

<dialog class="kontak" id="kontakModal" aria-labelledby="kontakJudul">
  <div class="kontak-head">
    <h3 id="kontakJudul">Hubungi kami</h3>
    <p>UKM Cisco Netriders Community</p>
  </div>
  <div class="kontak-body">
    <div class="kontak-item">
      <span class="kontak-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span>
      <div><small>Email</small><b>{{ config('kontak.email') }}</b></div>
      <a class="btn btn-blue btn-sm go" href="mailto:{{ config('kontak.email') }}">Kirim email</a>
    </div>
    @foreach (config('kontak.kontak_person', []) as $k)
      @php
        $digit = preg_replace('/\D/', '', $k['nomor']);
        $wa = str_starts_with($digit, '0') ? '62' . substr($digit, 1) : $digit;
      @endphp

      <div class="kontak-item">
        <span class="kontak-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg></span>
        <div><small>{{ $k['jabatan'] }}</small><b>{{ $k['nama'] }}</b><small>{{ $k['nomor'] }}</small></div>
        <a class="btn btn-ghost btn-sm go" href="https://wa.me/%7B%7B $wa }}" target="_blank" rel="noopener">WhatsApp</a>
      </div>
    @endforeach
    <button type="button" class="btn tutup" data-tutup-kontak>Tutup</button>
  </div>
</dialog>

<script>
(function () {
  var dlg = document.getElementById('kontakModal');
  if (!dlg  !dlg.showModal) return;
  document.querySelectorAll('[data-open-kontak]').forEach(function (el) {
    el.addEventListener('click', function (e) { e.preventDefault(); dlg.showModal(); });
    el.addEventListener('keydown', function (e) { if (e.key === 'Enter'  e.key === ' ') { e.preventDefault(); dlg.showModal(); } });
  });
  dlg.querySelector('[data-tutup-kontak]').addEventListener('click', function () { dlg.close(); });
  dlg.addEventListener('click', function (e) { if (e.target === dlg) dlg.close(); });
})();
</script>

</body>
</html>

