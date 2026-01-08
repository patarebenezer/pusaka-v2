<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profesi extends Model
{
    use HasFactory;

    protected $table = 'm_profesi';

    public function registered()
    {
        return $this->hasMany(Registered::class, 'pendidikan_id');
    }
}
