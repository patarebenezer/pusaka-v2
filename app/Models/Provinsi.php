<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Provinsi extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'm_provinsi';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'nama_provinsi'
    ];

    /**
     * Summary of lembaga
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function lembaga(): HasMany
    {
        return $this->hasMany(Lembaga::class);
    }

    /**
     * Summary of kabupatens
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function kabupatens(): HasMany
    {
        return $this->hasMany(Kabupaten::class, 'provinsi_id');
    }
}
