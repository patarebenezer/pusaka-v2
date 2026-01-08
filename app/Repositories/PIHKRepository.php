<?php

namespace App\Repositories;

use App\Models\Pihk;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PIHKRepository extends BaseRepository
{
    /**
     * @param Pihk $model
     */
    public function __construct(Pihk $model)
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
     *  Extract certain values from the collection.
     *
     * @param string $value
     * @return mixed
     */
    public function getById($value)
    {
        return $this->model->where('id', $value)
        ->first();
    }

}