<?php

namespace App\Repositories;

use App\Models\ProvInet;
use Illuminate\Http\Request;

class ProvInetRepository extends BaseRepository
{
    /**
     * @param ProvInet $model
     */
    public function __construct(ProvInet $model)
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