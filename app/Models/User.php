<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'akun',
        'email',
        'password',
        'level',
        'ditjen_id',
        'direktorat_id',
        'pegawai_id',
        'registered_id',
        'satker_id',
        'image_profile'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Summary of oauthToken
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function oauthToken(): HasOne
    {
        return $this->hasOne(OauthToken::class, 'user_id', 'id');
    }

    /**
     * Summary of ditjen
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function ditjen(): HasOne
    {
        return $this->hasOne(Ditjen::class, 'id', 'ditjen_id');
    }

    /**
     * Summary of direktorat
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function direktorat(): HasOne
    {
        return $this->hasOne(Direktorat::class, 'id', 'direktorat_id');
    }

    /**
     * Summary of pegawai
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function pegawai(): HasOne
    {
        return $this->hasOne(Pegawai::class, 'id', 'direktorat_id');
    }

    /**
     * Summary of satker
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function satker(): HasOne
    {
        return $this->hasOne(Satker::class, 'id', 'satker_id');
    }

    /**
     * Summary of register
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function register(): BelongsTo
    {
        return $this->belongsTo(Registered::class, 'registered_id')->withDefault();
    }

    /**
     * Summary of employee
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class, 'user_id', 'id');
    }

    /**
     * Summary of mappingServer
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function mappingServer(): BelongsTo
    {
        return $this->belongsTo(TMappingServer::class, 'email', 'NIP')->withDefault();
    }
}
