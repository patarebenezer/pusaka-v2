<?php

namespace App\Repositories;

use App\Models\LogHitPresensi;
use Illuminate\Http\Request;

class LogHitPresensiRepository extends BaseRepository
{
    /**
     * @param LogHitPresensi $model
     */
    public function __construct(LogHitPresensi $model)
    {
        parent::__construct($model);
    }

    /**
     * @param array|null $attributes
     * @return mixed
    */
    public function all()
    {
        return $this->model->get();
    }

}