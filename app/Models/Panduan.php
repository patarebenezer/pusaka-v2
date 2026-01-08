<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Panduan extends Model
{
    use HasFactory;

    protected $table = 'm_panduan';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'satker_id',
        'jenis_panduan_id',
        'kode',
        'judul',
        'deskripsi',
        'pdf_link',
        'path_file',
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

    public function jenis_panduan()
    {
        return $this->belongsTo(JenisPanduan::class, 'jenis_panduan_id')->withDefault();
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

            if (request()->hasFile('path_thumbnail')) {
                $data->path_thumbnail = upload_in_local('path_thumbnail', request()->file('path_thumbnail'), 'path_thumbnail');
            }
        });

        static::updating(function ($data) {
            if (request()->hasFile('path_thumbnail')) {
                if ($data->path_thumbnail) {
                    remove_in_local($data->path_thumbnail);
                }

                $data->path_thumbnail = upload_in_local('path_thumbnail', request()->file('path_thumbnail'), 'path_thumbnail');
            }
        });

        static::deleting(function ($data) {
            if ($data->path_thumbnail) {
                remove_in_local($data->path_thumbnail);
            }
        });
    }
}
