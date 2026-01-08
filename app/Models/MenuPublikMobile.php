<?php

namespace App\Models;

use Gurgentil\LaravelEloquentSequencer\Traits\Sequenceable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Staudenmeir\LaravelAdjacencyList\Eloquent\HasRecursiveRelationships;

class MenuPublikMobile extends Model
{
    use HasFactory;
    use HasRecursiveRelationships;
    use Sequenceable;

    protected $table = 'm_menu_publik_mobile';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'parent_id',
        'kategori_layanan_id',
        'title',
        'link',
        'icon',
        'status_publish',
        'nomor_urutan',
    ];

    protected static $sequenceable = 'nomor_urutan';

    protected static $sequenceableKeys = [
        'kategori_layanan_id',
        'parent_id',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'status_publish' => 'boolean',
    ];

    public function kategoriLayanan()
    {
        return $this->belongsTo(KategoriLayanan::class, 'kategori_layanan_id')->withDefault();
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
            if (request()->hasFile('icon')) {
                $icon = uploadFile('icon_menu_publik', request()->file('icon'), 'icon');
                $data->icon = $icon;
            }
        });

        static::updating(function ($data) {
            if (request()->hasFile('icon')) {
                if ($data->icon) {
                    removeFile($data->icon);
                }

                $icon = uploadFile('icon_menu_publik', request()->file('icon'), 'icon');
                $data->icon = $icon;
            }
        });
    }
}
