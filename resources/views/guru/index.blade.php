@extends('guru.layout')
@section('judul','Dashboard')
@section('isi')
@php($tot = $hasil->map(fn($h) => $h->total))
<h1>Dashboard Guru</h1>
<div class="stats">
<div class="st"><span>Siswa mengerjakan</span><b>{{ $hasil->count() }}</b></div>
<div class="st"><span>Rata-rata nilai</span><b>{{ $hasil->count() ? round($tot->avg(), 1) : 0 }}</b></div>
<div class="st"><span>Nilai tertinggi</span><b>{{ $tot->max() ?? 0 }}</b></div>
<div class="st warn"><span>Uraian belum dinilai</span><b>{{ $hasil->whereNull('skor_uraian')->count() }}</b></div>
</div>
<div class="card bar">
<input type="search" id="q" placeholder="Cari nama siswa…" style="flex:1;min-width:160px">
<form method="get" style="margin:0"><select name="kelas" onchange="this.form.submit()"><option value="">Semua kelas</option>
@foreach($daftarKelas as $k)<option value="{{ $k }}" @selected(request('kelas') === $k)>Kelas {{ $k }}</option>@endforeach</select></form>
<a class="btn gr" href="/guru/rekap.csv">Unduh Rekap Excel</a>
</div>
<div class="tw"><table>
<thead><tr><th>Siswa</th><th>Kelas</th><th>Absen</th><th>PG (40)</th><th>Uraian (60)</th><th>Total</th><th></th></tr></thead><tbody id="tb">
@forelse($hasil as $h)
<tr data-n="{{ strtolower($h->nama) }}"><td><span class="av">{{ strtoupper(mb_substr($h->nama, 0, 1)) }}</span>{{ $h->nama }}</td><td>{{ $h->kelas }}</td><td>{{ $h->absen }}</td>
<td>{{ $h->skor_pg }} <span class="mu">({{ $h->benar }}/10)</span></td>
<td>@if($h->skor_uraian === null)<span class="pill no">Belum dinilai</span>@else<span class="pill ok">{{ $h->skor_uraian_total }}</span>@endif</td>
<td><b>{{ $h->total }}</b></td><td style="text-align:right"><a class="btn" href="/guru/{{ $h->id }}">Periksa</a></td></tr>
@empty<tr><td colspan="7" class="mu" style="text-align:center;padding:30px">Belum ada siswa yang mengirim jawaban.</td></tr>@endforelse
</tbody></table></div>
<script>document.getElementById('q').oninput=e=>{const v=e.target.value.toLowerCase();document.querySelectorAll('#tb tr[data-n]').forEach(r=>r.hidden=!r.dataset.n.includes(v))}</script>
@endsection
