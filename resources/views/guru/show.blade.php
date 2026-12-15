@extends('guru.layout')
@section('judul',$h->nama)
@section('isi')
@php($huruf = ['A','B','C','D','E'])
<p><a href="/guru" class="mu">← Kembali ke dashboard</a></p>
<div class="card" style="display:flex;gap:20px;align-items:center;flex-wrap:wrap">
<div style="width:110px;height:110px;border-radius:50%;background:conic-gradient(var(--gold) calc({{ min($h->total,100) }}*1%),#eadbc4 0);display:grid;place-items:center;flex:none">
<div style="width:84px;height:84px;border-radius:50%;background:#fffaf3;display:grid;place-items:center;text-align:center;line-height:1.1"><div><b class="g" style="font-size:1.9rem;color:var(--br)" id="tt">{{ $h->total }}</b><br><span class="mu" style="font-size:.7rem">dari 100</span></div></div></div>
<div style="flex:1;min-width:200px"><h1 style="margin:0">{{ $h->nama }}</h1>
<div class="mu">Kelas {{ $h->kelas }} · Absen {{ $h->absen }} · dikirim {{ $h->created_at->format('d/m/Y H:i') }}</div>
<p style="margin:8px 0 0">Pilihan ganda <b>{{ $h->benar }}/10 benar ({{ $h->skor_pg }} poin)</b> · Uraian
@if($h->skor_uraian === null)<span class="pill no">belum dinilai</span>@else<span class="pill ok">{{ $h->skor_uraian_total }} poin</span>@endif</p></div></div>
@if(session('ok'))<div class="card ok" style="padding:12px 18px;font-weight:600">{{ session('ok') }}</div>@endif
<div class="card"><h2 style="margin:0 0 10px;color:var(--br)">Pilihan Ganda</h2>
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(82px,1fr));gap:10px">
@foreach(config('hikayat.kunci') as $i => $k)@php($j = $h->jawaban[$i] ?? null)@php($b = $j === $k)
<div style="border:2px solid {{ $b ? 'var(--ok)' : 'var(--bad)' }};background:{{ $b ? 'rgba(47,154,85,.1)' : 'rgba(192,57,43,.08)' }};border-radius:14px;padding:8px;text-align:center">
<div class="mu" style="font-size:.72rem">No. {{ $i + 1 }}</div>
<b class="g {{ $b ? 'ok' : 'bad' }}" style="font-size:1.4rem">{{ $j === null ? '-' : $huruf[$j] }}</b>
<div style="font-size:.72rem" class="{{ $b ? 'ok' : 'bad' }}">{{ $b ? 'Benar' : 'Kunci ' . $huruf[$k] }}</div></div>
@endforeach</div></div>
<form method="post" action="/guru/{{ $h->id }}/nilai">@csrf
@foreach($h->uraian as $i => $u)
<div class="card"><div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
<span class="av" style="margin:0;background:var(--gold);color:#3a1f08">{{ $i + 1 }}</span><b class="g" style="font-size:1.2rem;color:var(--br)">Uraian {{ $i + 1 }}</b>
<label style="margin-left:auto">Skor <input class="sk" type="number" name="skor[]" min="0" max="12" required value="{{ $h->skor_uraian[$i] ?? 0 }}" style="width:80px"> <span class="mu">/ 12</span></label></div>
<div style="background:#fff;border:2px dashed var(--ln);border-radius:14px;padding:12px 14px;margin:10px 0;white-space:pre-wrap">{{ $u ?: '(tidak diisi)' }}</div>
<div style="background:rgba(242,168,29,.15);border-left:5px solid var(--gold);border-radius:10px;padding:8px 12px;font-size:.85rem"><b>Pokok jawaban:</b> {{ config('hikayat.pokok')[$i + 1] }}</div></div>
@endforeach
<div class="card" style="position:sticky;bottom:12px;display:flex;align-items:center;gap:12px;flex-wrap:wrap;border:2px solid var(--gold)">
<span>Total uraian: <b id="su">0</b> / 60</span><button class="btn gr" style="margin-left:auto">Simpan Nilai Uraian</button></div></form>
<form method="post" action="/guru/{{ $h->id }}/hapus" onsubmit="return confirm('Hapus hasil siswa ini?')">@csrf<button class="btn red">Hapus hasil ini</button></form>
<script>const sk=[...document.querySelectorAll('.sk')],f=()=>{document.getElementById('su').textContent=sk.reduce((a,n)=>a+Math.max(0,Math.min(12,+n.value||0)),0)};sk.forEach(n=>n.oninput=f);f()</script>
@endsection
