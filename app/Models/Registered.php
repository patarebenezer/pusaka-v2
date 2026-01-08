<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Registered extends Model
{
    use HasFactory;

    protected $table = 'm_registered';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'pendidikan_id',
        'profesi_id',
        'golongan_id',
        'pangkat_id',
        'agama_id',
        'nik',
        'nip',
        'nama_lengkap',
        'jenis_kelamin',
        'email',
        'no_hp',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'disabilitas',
        'is_asn'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'tanggal_lahir' => 'date:Y-m-d',
    ];

    public function agama()
    {
        return $this->belongsTo(Agama::class, 'agama_id')->withDefault();
    }

    public function user()
    {
        return $this->hasOne(User::class, 'registered_id', 'id');
    }

    public function pendidikan()
    {
        return $this->belongsTo(Pendidikan::class, 'pendidikan_id');
    }

    public function profesi()
    {
        return $this->belongsTo(Profesi::class, 'profesi_id');
    }

    public function golongan()
    {
        return $this->belongsTo(Golongan::class, 'golongan_id');
    }

    public function pangkat()
    {
        return $this->belongsTo(Pangkat::class, 'pangkat_id');
    }
}
