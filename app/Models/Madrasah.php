<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Madrasah extends Model
{
    use HasFactory;
    protected $table = 'm_madrasah';

    public function provinsi()
    {
        return $this->belongsTo(Provinsi::class, 'propinsi_id');
    }

    public function kabupaten()
    {
        return $this->belongsTo(Kabupaten::class, 'kota_id');
    }

}
