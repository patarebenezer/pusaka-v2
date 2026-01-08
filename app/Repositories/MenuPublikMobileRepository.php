<?php

namespace App\Repositories;

use App\Models\MenuPublikMobile;
use Illuminate\Http\Request;

class MenuPublikMobileRepository extends BaseRepository
{
    /**
     * @param MenuPublikMobile $model
     */
    public function __construct(MenuPublikMobile $model)
    {
        parent::__construct($model);
    }

    /**
     * @return mixed
    */
    public function all()
    {
        return $this->model->get();
    }

    public function where($attribute_1, $value_1)
    {
        return $this->model
            ->where($attribute_1, $value_1) 
            ->first();
    }
}