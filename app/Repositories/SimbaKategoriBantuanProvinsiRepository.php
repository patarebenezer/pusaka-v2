<?php

namespace App\Repositories;

use App\Models\SimbaRefKategoriBantuanProvinsi;
use Illuminate\Http\Request;

class SimbaKategoriBantuanProvinsiRepository extends BaseRepository
{
    /**
     * @param SimbaRefKategoriBantuanProvinsi $model
     */
    public function __construct(SimbaRefKategoriBantuanProvinsi $model)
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
 

    public function whereBy($field,$data)
    {
        return $this->model->where($field,$data);
    }

  

   

}