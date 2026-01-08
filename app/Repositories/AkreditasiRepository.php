<?php

namespace App\Repositories;

use App\Models\Akreditasi;
use Illuminate\Http\Request;

class AkreditasiRepository extends BaseRepository
{
    /**
     * @param Akreditasi $model
     */
    public function __construct(Akreditasi $model)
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