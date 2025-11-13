<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $table = 'karyawan';
    protected $fillable = [
        'nip',
        'nama_karyawan',
        'gaji_karyawan',
        'alamat',
        'jenis_kelamin',
        'foto',
        'id_departemen', // pastikan ini ikut di fillable
    ];

    public function departemen()
    {
        // asumsi: kolom foreign key di karyawan adalah id_departemen
        // dan primary key di departemen adalah kodedepartemen
        return $this->belongsTo('App\Models\Departemen', 'id_departemen', 'kodedepartemen');
    }
}
