<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bantuan extends Model
{
    use HasFactory;

    protected $table = 'm_bantuan';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'jenis_lembaga_id',
        'ditjen_id',
        'direktorat_id',
        'satker_id',
        'agama_id',
        'tahun',
        'penyelenggara',
        'nama_bantuan',
        'registration_url',
        'file_url',
        'status_publish',
        'jenis',
        'target_penerima_bantuan',
        'tanggal_pembukaan',
        'tanggal_penutupan',
        'kuota_penerima',
        'deskripsi',
        'thumbnail',
        'type',
        'pendis'
    ];

    public function direktorat()
    {
        return $this->belongsTo(Direktorat::class, 'direktorat_id')->withDefault();
    }

    public function satker()
    {
        return $this->belongsTo(Satker::class, 'satker_id')->withDefault();
    }

    public function agama()
    {
        return $this->belongsTo(Agama::class, 'agama_id')->withDefault();
    }

    public function rekapBantuans()
    {
        return $this->hasMany(RekapBantuan::class, 'bantuan_id', 'id');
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
        return ($this->thumbnail) ? config('do.url') . $this->thumbnail : asset('mobile/assets/images/img_bantuan.png');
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
