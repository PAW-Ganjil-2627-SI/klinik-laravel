<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    protected $table = 'pasien';

    public $timestamps = false;

    protected $fillable = [
        'rm', 'nama', 'tgl_lahir', 'domisili', 'kontak_nama', 'kontak_telp'
    ];

    protected $casts = [
        'tgl_lahir' => 'date',
    ];

    protected $guarded = [];
}