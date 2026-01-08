<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendis extends Model
{
    use HasFactory;

    public $table = 'm_pendis';
    protected $fillable = [
        'kode',
        'nama',
    ];
}
