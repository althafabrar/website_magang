<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Kendaraan extends Model
{
    use HasFactory;
    protected $table = 'kendaraan';
    protected $fillable = ['nomor_polisi', 'merk', 'tipe', 'tahun', 'status'];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }
}
