<?php

namespace App\Repositories;

use App\Models\HubWali;
use Illuminate\Http\Request;

class HubWaliRepository extends BaseRepository
{
    /**
     * @param HubWali $model
     */
    public function __construct(HubWali $model)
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