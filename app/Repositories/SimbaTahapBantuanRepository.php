<?php

namespace App\Repositories;

use App\Models\SimbaMTahapBantuan;
use Illuminate\Http\Request;

class SimbaTahapBantuanRepository extends BaseRepository
{
    /**
     * @param SimbaMTahapBantuan $model
     */
    public function __construct(SimbaMTahapBantuan $model)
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