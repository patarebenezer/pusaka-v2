<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Golongan extends Model
{
    use HasFactory;

    protected $table = 'm_golongan';

    public function registered()
    {
        return $this->hasMany(Registered::class, 'pendidikan_id');
    }
}
