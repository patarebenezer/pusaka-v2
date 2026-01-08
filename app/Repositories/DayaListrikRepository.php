<?php

namespace App\Repositories;

use App\Models\DayaListrik;
use Illuminate\Http\Request;

class DayaListrikRepository extends BaseRepository
{
    /**
     * @param DayaListrik $model
     */
    public function __construct(DayaListrik $model)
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