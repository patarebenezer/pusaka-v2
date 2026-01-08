<?php

namespace App\Repositories;

use App\Models\LogPresensi;
use Illuminate\Http\Request;

class LogPresensiRepository extends BaseRepository
{
    /**
     * @param LogPresensi $model
     */
    public function __construct(LogPresensi $model)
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

    /**
     * @return Model
     */
    public function masuk()
    {
        return $this->model
            ->whereDate('masuk', date('Y-m-d'))
            ->first();
    }

}