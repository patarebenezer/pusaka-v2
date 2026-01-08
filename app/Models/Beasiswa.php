<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beasiswa extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'm_beasiswa';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'jenis_lembaga_id',
        'direktorat_id',
        'ditjen_id',
        'satker_id',
        'pendis',
        'agama_id',
        'tahun',
        'penyelenggara',
        'nama_beasiswa',
        'status_publish',
        'target_penerima_beasiswa',
        'tanggal_pembukaan',
        'tanggal_penutupan',
        'kuota_penerima',
        'jenis_beasiswa',
        'deskripsi',
        'thumbnail',
        'registration_url',
        'file_url',
    ];

    public function jenisLembaga()
    {
        return $this->belongsTo(JenisLembaga::class, 'jenis_lembaga_id')->withDefault();
    }

    public function direktorat()
    {
        return $this->belongsTo(Direktorat::class, 'direktorat_id')->withDefault();
    }

    public function ditjen()
    {
        return $this->belongsTo(Ditjen::class, 'ditjen_id')->withDefault();
    }

    public function satker()
    {
        return $this->belongsTo(Satker::class, 'satker_id')->withDefault();
    }

    public function agama()
    {
        return $this->belongsTo(Agama::class, 'agama_id')->withDefault();
    }

    public function rekapBeasiswas()
    {
        return $this->hasMany(RekapBeasiswa::class, 'beasiswa_id', 'id');
    }

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'tahun' => 'integer',
        'status_publish' => 'boolean',
        // 'tanggal_pembukaan' => 'date:Y-m-d',
        // 'tanggal_penutupan' => 'date:Y-m-d',
    ];

    /**
     * Get the Thumbnail Url
     *
     * @param  string  $value
     * @return string
     */
    public function getThumbnailUrlAttribute()
    {
        return ($this->thumbnail) ? config('do.url') . $this->thumbnail : asset('mobile/assets/images/img_beasiswa.png');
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
            if (auth()->user()->level == 'satker') {
                $data->satker_id = auth()->user()->satker_id;
            } else if (auth()->user()->level == 'admin') {
                $data->satker_id = request('satker_id');
            }
        });
    }
}
