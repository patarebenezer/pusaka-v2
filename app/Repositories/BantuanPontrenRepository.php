<?php

namespace App\Repositories;

use App\Models\BantuanPontren;
use Illuminate\Http\Request;

class BantuanPontrenRepository extends BaseRepository
{
    /**
     * @param BantuanPontren $model
     */
    public function __construct(BantuanPontren $model)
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
    public function whereBy($attributes,$val)
    {
        return $this->model->where($attributes,$val);
        # code...
    }
    
}