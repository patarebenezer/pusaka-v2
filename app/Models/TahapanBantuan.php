<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TahapanBantuan extends Model
{
    use HasFactory;
    protected $table = 'm_tahapan_bantuan';

    protected $fillable = [
        'nama',
        'status',
        'satker_id'
    ];

    public function owner()
    {
        return $this->belongsTo(Satker::class, 'satker_id');
    }
}
