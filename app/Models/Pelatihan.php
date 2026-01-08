<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelatihan extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'satker_id',
        'nama_pelatihan',
        'penyelenggara',
        'tanggal_mulai_daftar',
        'tanggal_akhir_daftar',
        'tanggal_mulai_pelaksanaan',
        'tanggal_akhir_pelaksanaan',
        'jenis',
        'target',
        'kuota',
        'is_publish',
        'tempat',
        'deskripsi',
        'thumbnail',
        'file_url',
        'registration_url',
    ];

    public function satker()
    {
        return $this->belongsTo(Satker::class, 'satker_id')->withDefault();
    }

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'tanggal_mulai_daftar' => 'date:Y-m-d',
        'tanggal_akhir_daftar' => 'date:Y-m-d',
        'tanggal_mulai_pelaksanaan' => 'date:Y-m-d',
        'tanggal_akhir_pelaksanaan' => 'date:Y-m-d',
        'is_publish' => 'boolean'
    ];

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
        });

        static::updated(function ($data) {
            if ($data->satker_id == null) {
                $data->satker_id = auth()->user()->satker_id;
            }
        });
    }
}
