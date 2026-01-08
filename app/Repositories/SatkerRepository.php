<?php

namespace App\Repositories;

use App\Models\Satker;
use Illuminate\Http\Request;

class SatkerRepository extends BaseRepository
{
    /**
     * @param Satker $model
     */
    public function __construct(Satker $model)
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
}