<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Siswa extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['nim', 'nama', 'jurusan_id', 'kota_id', 'jenis_kelamin', 'tanggal_lahir'];

    public function kota()
    {
        return $this->belongsTo(Kota::class);
    }

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }


}
