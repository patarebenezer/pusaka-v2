<?php

namespace App\Repositories;

use App\Models\Geografi;
use Illuminate\Http\Request;

class GeografiRepository extends BaseRepository
{
    /**
     * @param Geografi $model
     */
    public function __construct(Geografi $model)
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