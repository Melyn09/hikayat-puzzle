@extends('guru.layout')
@section('judul','Masuk')
@section('isi')
<div class="card" style="max-width:400px;margin:50px auto;text-align:center;padding:30px 24px">
<div class="logo g" style="justify-content:center;color:var(--br);margin:0 0 6px"><i style="background:var(--br)"><svg width="22" height="22" viewBox="0 0 24 24" fill="#fffaf3"><path d="M3 3h7a2.5 2.5 0 1 1 4 0h7v7a2.5 2.5 0 1 0 0 4v7H3z"/></svg></i></div>
<h1 style="margin-bottom:4px">Masuk Mode Guru</h1><p class="mu" style="margin-top:0">Periksa jawaban dan nilai uraian siswa</p>
<form method="post" action="/guru/login">@csrf
<p><input type="password" name="password" placeholder="Password guru" style="width:100%;text-align:center" autofocus></p>
@error('password')<p class="bad" style="margin:0 0 10px">{{ $message }}</p>@enderror
<button class="btn" style="width:100%;padding:12px">Masuk</button></form><a href="/" class="btn" style="display:block;margin-top:10px;background:transparent;color:var(--br);border:2px solid var(--br2);border-bottom-width:4px">← Kembali ke Awal</a></div>
@endsection