<?php

namespace App\Repositories;

use App\Models\SimbaMTahapBantuanProvinsi;
use Illuminate\Http\Request;

class SimbaTahapBantuanProvinsiRepository extends BaseRepository
{
    /**
     * @param SimbaMTahapBantuanProvinsi $model
     */
    public function __construct(SimbaMTahapBantuanProvinsi $model)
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