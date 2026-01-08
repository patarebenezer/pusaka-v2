<?php

namespace App\Repositories;

use App\Models\JenjangLPQ;
use Illuminate\Http\Request;

class JenjangLpqRepository extends BaseRepository
{
    /**
     * @param JenjangLPQ $model
     */
    public function __construct(JenjangLPQ $model)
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