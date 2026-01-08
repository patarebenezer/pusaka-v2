<?php

namespace App\Repositories;

use App\Models\Jenjang;
use Illuminate\Http\Request;

class JenjangRepository extends BaseRepository
{
    /**
     * @param Jenjang $model
     */
    public function __construct(Jenjang $model)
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
     * @param array|null $attributes
     * @return mixed
    */
    public function whereBy($where,$val)
    {
        return $this->model->where($where,$val)->get();
    }
 
    
}