<?php

namespace App\Repositories;

use App\Models\StatusSekolah;
use Illuminate\Http\Request;

class StatusSekolahRepository extends BaseRepository
{
    /**
     * @param StatusSekolah $model
     */
    public function __construct(StatusSekolah $model)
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
     * delete all data
     *
     * @return mixed
     */
    public function deleteAll()
    {
        return $this->model->truncate();
    }
    
}