<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class LembagaPendidikan extends Model
{
    use HasFactory;
    protected $table = 'm_lembaga_pendidikan';
    
    public function provinsi()
    {
        return $this->belongsTo(Provinsi::class, 'provinsi_id');
    }

    public function kabupaten()
    {
        return $this->belongsTo(Kabupaten::class, 'kabupaten_id');
    }

    public function agama()
    {
        return $this->belongsTo(Agama::class, 'agama_id');
    }


    
}
