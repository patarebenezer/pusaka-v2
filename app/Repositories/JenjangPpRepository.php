<?php

namespace App\Repositories;

use App\Models\JenjangPP;
use Illuminate\Http\Request;

class JenjangPpRepository extends BaseRepository
{
    /**
     * @param JenjangPP $model
     */
    public function __construct(JenjangPP $model)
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