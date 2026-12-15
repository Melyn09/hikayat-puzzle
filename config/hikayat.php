<?php

return [
    // Ganti lewat file .env: GURU_PASSWORD=passwordkamu
    'password' => env('GURU_PASSWORD', 'guru123'),

    // Kunci pilihan ganda (0 = A, 1 = B, 2 = C, 3 = D, 4 = E)
    'kunci' => [1,2,2,1,2,2,0,2,1,2],

    'pokok' => [
        1 => 'Menilai amanat berdasarkan tindakan tokoh dan bukti peristiwa; amanat mencerminkan sikap mempertimbangkan keterangan dan bukti sebelum mengambil keputusan.',
        2 => 'Merujuk peristiwa yang benar-benar ada dalam Hikayat Ke\' Lesap; mengidentifikasi nilai, menilai relevansinya masa kini, dan memberi alasan logis. Penilaian dapat beragam.',
        3 => 'Kriteria: ketepatan makna, konteks, kejelasan kata; kejelasan dan keefektifan kalimat. Perbaikan tidak menghapus ciri khas bahasa hikayat.',
        4 => 'Mengevaluasi keterkaitan tema dengan peristiwa, tindakan tokoh, konflik, dan penyelesaian; memberi saran perbaikan yang mendukung tema keberanian.',
        5 => 'Presentasi harus didukung bukti (ucapan, tindakan, peristiwa), membandingkan persamaan dan perbedaan karakter, dan alasan yang runtut.',
    ],
];
