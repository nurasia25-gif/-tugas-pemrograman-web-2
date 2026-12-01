<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'nama_aktor',
    'tanggal_lahir',
    'negara',
    'jenis_kelamin',
    'biografi'
])]
class Aktor extends Model
{
    use HasFactory;

    public function perans(): HasMany
    {
        return $this->hasMany(Peran::class);
    }
}

