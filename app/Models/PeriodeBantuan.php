<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class PeriodeBantuan extends Model
{
    use HasFactory;

    protected $table = 'm_periode_bantuan';

    protected $fillable = [
        'nama',
        'tahun',
        'tgl_mulai',
        'tgl_selesai',
        'is_published'
    ];
}
