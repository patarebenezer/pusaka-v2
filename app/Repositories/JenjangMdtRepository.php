<?php

namespace App\Repositories;

use App\Models\JenjangMDT;
use Illuminate\Http\Request;

class JenjangMdtRepository extends BaseRepository
{
    /**
     * @param JenjangMDT $model
     */
    public function __construct(JenjangMDT $model)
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