<?php

namespace App\Models;

use Akaunting\Money\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RekapBeasiswa extends Model
{
    use HasFactory;

    protected $table = 'm_rekap_beasiswa';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'provinsi_id',
        'kabupaten_id',
        'agama_id',
        'satker_id',
        'kategori_beasiswa_bantuan_id',
        'beasiswa_id',
        'nama',
        'asal_sekolah',
        'alamat',
        'nama_provinsi',
        'nama_kabupaten',
        'jenis_bantuan',
        'jumlah',
        'tahun',
        'no_telp',
        'nik',
        'jenis_kelamin',
        'thumbnail',
        'status_publish',
        'type',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'status_publish' => 'boolean',
        'jumlah' => 'integer',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = ['jumlah_format'];

    /**
     * Get the Total Curency
     *
     * @return string
     */
    public function getJumlahFormatAttribute()
    {
        if (isset($this->jumlah))
            return Money::IDR($this->jumlah)->format();
    }

    public function agama()
    {
        return $this->belongsTo(Agama::class, 'agama_id')->withDefault();
    }

    public function satker()
    {
        return $this->belongsTo(Satker::class, 'satker_id')->withDefault();
    }

    public function provinsi()
    {
        return $this->belongsTo(Provinsi::class, 'provinsi_id')->withDefault();
    }

    public function kabupaten()
    {
        return $this->belongsTo(Kabupaten::class, 'kabupaten_id')->withDefault();
    }

    public function beasiswa()
    {
        return $this->belongsTo(Beasiswa::class, 'beasiswa_id')->withDefault();
    }

    /**
     * The "booting" method of the model.
     *
     * @return void
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($data) {
            $data->satker_id = auth()->user()->satker_id;
            $data->agama_id = $data->beasiswa->agama_id;
        });
    }
}
