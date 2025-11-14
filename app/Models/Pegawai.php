<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;
    protected $table = 'pegawai';
    protected $fillable = ['nip', 'nama', 'jabatan', 'email', 'telepon', 'alamat'];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }
}
