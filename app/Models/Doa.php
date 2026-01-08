<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Doa extends Model
{
    use HasFactory;

    protected $table = 'm_doa';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'satker_id',
        'agama_id',
        'jenis_doa_id',
        'judul',
        'konten',
        'status_publish',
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

    public function agama()
    {
        return $this->belongsTo(Agama::class, 'agama_id')->withDefault();
    }

    public function jenis_doa()
    {
        return $this->belongsTo(JenisDoa::class, 'jenis_doa_id')->withDefault();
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
            $data->agama_id = $data->jenis_doa->agama_id;
        });
    }
}
