<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Berita extends Model
{
    use HasFactory;

    protected $table = 'm_berita';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'agama_id',
        'kategori_berita_id',
        'user_id',
        'judul',
        'deskripsi_pendek',
        'konten',
        'path_gambar',
        'tanggal_publish',
        'penulis',
        'status',
    ];

    public function agama()
    {
        return $this->belongsTo(Agama::class, 'agama_id');
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriBerita::class, 'kategori_berita_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
