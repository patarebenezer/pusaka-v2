<?php

namespace App\Repositories;

use App\Models\Doa;
use Illuminate\Http\Request;

class DoaRepository extends BaseRepository
{
    /**
     * @param Doa $model
     */
    public function __construct(Doa $model)
    {
        parent::__construct($model);
    }

    /**
     * @param array|null $attributes
     * @return mixed
    */
    public function all()
    {
        return $this->model->with(['jenis_doa'])->get();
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