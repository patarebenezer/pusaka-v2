<?php

namespace App\Repositories;

use App\Models\KategoriBantuan;
use Illuminate\Http\Request;

class RefKategoriBantuanRepository extends BaseRepository
{
    /**
     * @param KategoriBantuan $model
     */
    public function __construct(KategoriBantuan $model)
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

    
}