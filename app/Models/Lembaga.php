<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lembaga extends Model
{
    use HasFactory;
            
    protected $table = 'm_lembaga';
    public function jenisLembaga()
    {
        return $this->belongsTo(JenisLembaga::class, 'jenis_lembaga_id');
    }
    public function provinsi()
    {
        return $this->belongsTo(Provinsi::class, 'provinsi_id');
    }
    public function kabupaten()
    {
        return $this->belongsTo(Kabupaten::class, 'kabupaten_id');
    }
    public function siswa()
    {
        return $this->hasMany(Siswa::class);
    }
    public function pendidik()
    {
        return $this->hasMany(Pendidik::class,'id');
    }

    // public function jenjangLpq()
    // {
    //     return $this->belongsTo(JenjangLPQ::class,'jenjang_id');
    // }
    // public function jenjangMdt()
    // {
    //     return $this->belongsTo(JenjangMDT::class,'jenjang_id');
    // }
    // public function jenjangPp()
    // {
    //     return $this->belongsTo(JenjangPP::class,'jenjang_id');
    // }
    public function jenjang(string $jenjang)
    {
        return $this->belongsTo(Jenjang::class,'jenjang_id');
    }
    public function potensiEkonomi()
    {
        return $this->belongsTo(PotensiEkonomi::class,'potensi_ekonomi_id');

    }

    public function geografi()
    {
        return $this->belongsTo(Geografi::class,'lokasi_geografi_id');
    }

 
  
}
