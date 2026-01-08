<?php

namespace App\Repositories;

use App\Models\PotensiEkonomi;
use Illuminate\Http\Request;

class PotensiEkonomiRepository extends BaseRepository
{
    /**
     * @param PotensiEkonomi $model
     */
    public function __construct(PotensiEkonomi $model)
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