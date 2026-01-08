<?php

namespace App\Repositories;

use App\Models\Topografi;
use Illuminate\Http\Request;

class TopografiRepository extends BaseRepository
{
    /**
     * @param Topografi $model
     */
    public function __construct(Topografi $model)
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