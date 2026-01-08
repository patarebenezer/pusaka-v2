<?php

namespace App\Repositories;

use App\Models\Registered;
use Illuminate\Http\Request;

class RegisteredRepository extends BaseRepository
{
    /**
     * @param Registered $model
     */
    public function __construct(Registered $model)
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
     * @param $value (id) required
     * @return data model
    */
    public function getById($value)
    {
        return $this->model->where('id', $value)
        ->first();
    }

}