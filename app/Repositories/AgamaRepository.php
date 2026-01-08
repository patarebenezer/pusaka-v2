<?php

namespace App\Repositories;

use App\Models\Agama;
use Illuminate\Http\Request;

class AgamaRepository extends BaseRepository
{
    /**
     * @param Agama $model
     */
    public function __construct(Agama $model)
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
        return $this->model->where('status_publish', 1)->pluck($value, 'id');
    }

    /**
    *
    * @return mixed
    */
    public function getToSelect()
    {
        return $this->model->get(["nama_agama","id"]);
    }
}