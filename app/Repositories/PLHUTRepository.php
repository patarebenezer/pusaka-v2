<?php

namespace App\Repositories;

use App\Models\Plhut;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PLHUTRepository extends BaseRepository
{
    /**
     * @param Plhut $model
     */
    public function __construct(Plhut $model)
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