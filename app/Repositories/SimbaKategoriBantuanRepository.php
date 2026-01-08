<?php

namespace App\Repositories;

use App\Models\SimbaRefKategoriBantuan;
use Illuminate\Http\Request;

class SimbaKategoriBantuanRepository extends BaseRepository
{
    /**
     * @param SimbaRefKategoriBantuan $model
     */
    public function __construct(SimbaRefKategoriBantuan $model)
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