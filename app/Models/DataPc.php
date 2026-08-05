<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DataPc extends Model
{
    use HasFactory;

    protected $table = 'data_pc';

    protected $primaryKey = 'id_pc';

    protected $fillable = [
        'kode_pc',
        'spek',
        'status',
    ];

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'id_pc', 'id_pc');
    }

    public function pembayaranAktif()
    {
        return $this->hasOne(Pembayaran::class, 'id_pc', 'id_pc')
            ->where('waktu_mulai', '<=', now())
            ->where('waktu_selesai', '>', now());
    }

    public function scopeTersedia($query)
    {
        return $query->whereDoesntHave('pembayaran', function ($query) {
            $query->where('waktu_mulai', '<=', now())
                  ->where('waktu_selesai', '>', now());
        });
    }
}