<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DokumenGeneralBantuan extends Model
{
    use HasFactory;
    public $table = 'm_dokumen_general_bantuan';
    protected $fillable = [
        'nama',
        'tipe',
        'ukuran',
        'note',
        'status',
        'satker_id'
    ];

    public function owner()
    {
        return $this->belongsTo(Satker::class, 'satker_id');
    }
}
