<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departemen extends Model
{
    use HasFactory;

    protected $table = 'departemen';

    protected $primaryKey = 'kodedepartemen';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['kodedepartemen', 'nama_departemen'];

    public function karyawan()
    {
        return $this->hasMany('App\Models\Karyawan');
    }
}
