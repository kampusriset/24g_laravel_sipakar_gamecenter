<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RekomendasiAi extends Model
{
    use HasFactory;

    protected $table = 'rekomendasi_ai';

    protected $primaryKey = 'id_rekomendasi';

    protected $fillable = [
        'id_pelanggan',
        'cpu',
        'gpu',
        'ram',
        'status',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }
}