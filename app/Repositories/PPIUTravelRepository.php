<?php

namespace App\Repositories;

use App\Models\PpiuTravel;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PPIUTravelRepository extends BaseRepository
{
    /**
     * @param PpiuTravel $model
     */
    public function __construct(PpiuTravel $model)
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

    public function list($value)
    {
        return $this->model->pluck($value, 'id');
    }

    public function getById($value)
    {
        return $this->model->where('id', $value)
        ->first();
    }

}