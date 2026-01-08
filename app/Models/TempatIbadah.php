<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class TempatIbadah extends Model
{
    use HasFactory;

    protected $table = 'm_tempat_ibadah';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'satker_id',
        'agama_id',
        'provinsi_id',
        'kabupaten_id',
        'jenis_tempat_ibadah_id',
        'nama_provinsi',
        'nama_kabupaten',
        'nama_tempat_ibadah',
        'alamat',
        'telepon',
        'kode_pos',
        'fax',
        'email',
        'latitude',
        'longitude',
        'status_publish',
        'keuskupan',
        'paroki',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'status_publish' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id')->withDefault();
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

    public function agama()
    {
        return $this->belongsTo(Agama::class, 'agama_id')->withDefault();
    }

    public function jenis_tempat_ibadah()
    {
        return $this->belongsTo(JenisTempatIbadah::class, 'jenis_tempat_ibadah_id')->withDefault();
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
            $data->user_id = auth()->id();
            $data->satker_id = auth()->user()->satker_id;
            $data->agama_id = $data->jenis_tempat_ibadah->agama_id;
        });
    }
}
