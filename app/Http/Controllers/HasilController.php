<?php

namespace App\Http\Controllers;

use App\Models\Hasil;
use Illuminate\Http\Request;

class HasilController extends Controller
{
    // Dipanggil game saat siswa selesai
    public function store(Request $r)
    {
        $d = $r->validate([
            'nama' => 'required|string|max:60',
            'kelas' => 'required|string|max:12',
            'absen' => 'required|string|max:3',
            'jawaban' => 'required|array|size:10',
            'jawaban.*' => 'nullable|integer|between:0,4',
            'uraian' => 'required|array|size:5',
            'uraian.*' => 'nullable|string|max:3000',
        ]);

        $benar = 0;
        foreach (config('hikayat.kunci') as $i => $k) {
            if (($d['jawaban'][$i] ?? null) === $k) {
                $benar++;
            }
        }

        Hasil::create([
            'nama' => $d['nama'], 'kelas' => $d['kelas'], 'absen' => $d['absen'],
            'jawaban' => array_values($d['jawaban']), 'uraian' => array_values($d['uraian']),
            'benar' => $benar,
        ]);

        return response()->json(['ok' => true]);
    }

    public function login(Request $r)
    {
        if (hash_equals((string) config('hikayat.password'), (string) $r->input('password'))) {
            $r->session()->put('guru', true);
            return redirect('/guru');
        }
        return back()->withErrors(['password' => 'Password salah.']);
    }

    public function logout(Request $r)
    {
        $r->session()->forget('guru');
        return redirect('/guru/login');
    }

    public function index(Request $r)
    {
        $q = Hasil::query()->orderBy('kelas')->orderByRaw('CAST(absen AS UNSIGNED)');
        if ($r->filled('kelas')) {
            $q->where('kelas', $r->kelas);
        }
        return view('guru.index', [
            'hasil' => $q->get(),
            'daftarKelas' => Hasil::select('kelas')->distinct()->orderBy('kelas')->pluck('kelas'),
        ]);
    }

    public function show(Hasil $hasil)
    {
        return view('guru.show', ['h' => $hasil]);
    }

    public function nilai(Request $r, Hasil $hasil)
    {
        $d = $r->validate(['skor' => 'required|array|size:5', 'skor.*' => 'required|integer|between:0,12']);
        $hasil->update(['skor_uraian' => array_values($d['skor'])]);
        return redirect('/guru/' . $hasil->id)->with('ok', 'Nilai uraian tersimpan.');
    }

    public function hapus(Hasil $hasil)
    {
        $hasil->delete();
        return redirect('/guru');
    }

    public function csv()
    {
        $rows = Hasil::orderBy('kelas')->orderByRaw('CAST(absen AS UNSIGNED)')->get();
        return response()->streamDownload(function () use ($rows) {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF");
            fputcsv($f, ['Nama', 'Kelas', 'Absen', 'Benar', 'Nilai PG', 'Nilai Uraian', 'Total', 'Waktu']);
            foreach ($rows as $h) {
                fputcsv($f, [$h->nama, $h->kelas, $h->absen, $h->benar, $h->skor_pg,
                    $h->skor_uraian === null ? 'belum dinilai' : $h->skor_uraian_total, $h->total, $h->created_at]);
            }
            fclose($f);
        }, 'rekap-hikayat-puzzle.csv', ['Content-Type' => 'text/csv']);
    }
}
