<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatPendidikan extends Model
{
    use HasFactory;
    protected $table = 'm_riwayat_pendidikan';
    protected $fillable = [
        'pendidik_id',
        'jenjang_id',
        'nama_lembaga',
        'tahun_masuk',
        'tahun_lulus',
        'path_ijazah',
    ];
    public function jenjang(string $jenjang)
    {
        return $this->belongsTo(Jenjang::class,'jenjang_id');
    }

    // public function jenjangPP()
    // {
    //     return $this->belongsTo(JenjangPP::class, 'jenjang_id');
    // }
    // public function jenjangMDT()
    // {
    //     return $this->belongsTo(JenjangMDT::class, 'jenjang_id');
    // }
    // public function jenjangLPQ()
    // {
    //     return $this->belongsTo(JenjangLPQ::class, 'jenjang_id');
    // }

}
