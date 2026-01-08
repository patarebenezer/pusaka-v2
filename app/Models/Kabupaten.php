<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kabupaten extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'm_kabupaten';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'provinsi_id',
        'nama_kabupaten',
        'latitude',
        'longitude',
        'kabkoKode',
        'provKode',
    ];

    /**
     * Summary of provinsi
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function provinsi(): BelongsTo
    {
        return $this->belongsTo(Provinsi::class, 'provinsi_id')->withDefault();
    }

    /**
     * Summary of lembaga
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function lembaga(): HasMany
    {
        return $this->hasMany(Lembaga::class);
    }

    /**
     * Summary of kecamatans
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function kecamatans(): HasMany
    {
        return $this->hasMany(Kecamatan::class, 'kabupaten_id');
    }
}
