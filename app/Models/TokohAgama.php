<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class TokohAgama extends Model
{
    use HasFactory;

    protected $table = 'm_tokoh_agama';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'satker_id',
        'agama_id',
        'jenis_tokoh_agama_id',
        'provinsi_id',
        'kabupaten_id',
        'nik',
        'nama',
        'jenis_kelamin',
        'tanggal_lahir',
        'alamat',
        'status_publish',
        'image',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'status_publish' => 'boolean',
    ];

    public function provinsi()
    {
        return $this->belongsTo(Provinsi::class, 'provinsi_id')->withDefault();
    }

    public function kabupaten()
    {
        return $this->belongsTo(Kabupaten::class, 'kabupaten_id')->withDefault();
    }

    public function jenis_tokoh_agama()
    {
        return $this->belongsTo(JenisTokohAgama::class, 'jenis_tokoh_agama_id')->withDefault();
    }

    public function agama()
    {
        return $this->belongsTo(Agama::class, 'agama_id')->withDefault();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id')->withDefault();
    }

    public function satker()
    {
        return $this->belongsTo(Satker::class, 'satker_id')->withDefault();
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
            $data->agama_id = $data->jenis_tokoh_agama->agama_id;
        });

        static::updating(function ($data) {
            $data->agama_id = $data->jenis_tokoh_agama->agama_id;
        });
    }
}
