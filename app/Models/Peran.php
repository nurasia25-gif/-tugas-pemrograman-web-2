<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'aktor_id',
    'judul_film',
    'nama_karakter',
    'jenis_peran',
    'tahun_film',
    'bayaran',
    'durasi_kontrak',
    'status'
])]
class Peran extends Model
{
    use HasFactory;

    public function aktor(): BelongsTo
    {
        return $this->belongsTo(Aktor::class);
    }
}
