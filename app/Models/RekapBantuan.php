<?php

namespace App\Models;

use Akaunting\Money\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RekapBantuan extends Model
{
    use HasFactory;

    protected $table = 'm_rekap_bantuan';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id_lembaga', //
        'agama_id',
        'provinsi_id', //*
        'kabupaten_id', //*
        'satker_id', //
        'kategori_beasiswa_bantuan_id',
        'bantuan_id', // *
        'nama_lembaga', //*
        'alamat', //*
        'jenis_bantuan',
        'jumlah', //*
        'email', //
        'tlp_lembaga', //
        'tahun_anggaran', //*
        'kategori_bantuan',
        'thumbnail', //
        'status_publish', //*
        'type',
        'pendis',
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

    public function bantuan()
    {
        return $this->belongsTo(Bantuan::class, 'bantuan_id')->withDefault();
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
            $data->agama_id = $data->bantuan->agama_id;
            $data->type = $data->bantuan->type;
            $data->pendis = $data->bantuan->pendis;
        });
    }
}
