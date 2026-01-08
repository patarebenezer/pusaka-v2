<?php

namespace App\Repositories;

use App\Models\TokohAgama;
use Illuminate\Http\Request;

class TokohAgamaRepository extends BaseRepository
{
    /**
     * @param TokohAgama $model
     */
    public function __construct(TokohAgama $model)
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
     *  Extract certain values from the collection.
     *
     * @param string $value
     * @return mixed
     */
    public function list($value)
    {
        return $this->model->pluck($value, 'id');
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