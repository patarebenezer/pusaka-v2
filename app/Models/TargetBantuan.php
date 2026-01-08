<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TargetBantuan extends Model
{
    use HasFactory;
    public $table = "m_target_bantuan";
    public $fillable = [
        'target_bantuan',
        'status',
        'satker_id'
    ];

    public function owner()
    {
        return $this->belongsTo(Satker::class, 'satker_id');
    }

}
