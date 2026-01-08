<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class LembagaBuddha extends Model
{
    use HasFactory;
    protected $table = 'm_lembaga_buddha';

    public function provinsi()
    {
        return $this->belongsTo(Provinsi::class, 'provinsi_id');
    }

    public function kabupaten()
    {
        return $this->belongsTo(Kabupaten::class, 'kabupaten_id');
    }

}
