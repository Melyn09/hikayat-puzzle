<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hasil extends Model
{
    protected $guarded = [];

    protected $casts = ['jawaban' => 'array', 'uraian' => 'array', 'skor_uraian' => 'array'];

    public function getSkorPgAttribute(): int
    {
        return $this->benar * 4;
    }

    public function getSkorUraianTotalAttribute(): int
    {
        return array_sum($this->skor_uraian ?? []);
    }

    public function getTotalAttribute(): int
    {
        return $this->skor_pg + $this->skor_uraian_total;
    }
}
