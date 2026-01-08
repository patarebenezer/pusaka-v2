<?php

namespace App\Repositories;

use App\Models\MateriKeagamaan;
use Illuminate\Http\Request;

class MateriKeagamaanRepository extends BaseRepository
{
    /**
     * @param MateriKeagamaan $model
     */
    public function __construct(MateriKeagamaan $model)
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
     * Get data where 'status_publish' is true
     * @return mixed
    */
    public function isPublish()
    {
        return $this->model->where('status_publish', 1)->get();
    }

    
    /**
     * @param $value (id) required
     * @return data model
    */
    public function getById($value)
    {
        return $this->model->where('id', $value)
        ->first();
    }

}