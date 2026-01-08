<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JenisTempatIbadah extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'm_jenis_tempat_ibadah';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'agama_id',
        'jenis_tempat_ibadah'
    ];

    /**
     * Summary of agama
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function agama():BelongsTo
    {
        return $this->belongsTo(Agama::class, 'agama_id')->withDefault();
    }
}
