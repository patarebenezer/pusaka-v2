<?php

namespace App\Repositories;

use App\Models\Banner;
use Illuminate\Http\Request;

class BannerRepository extends BaseRepository
{
    /**
     * @param Banner $model
     */
    public function __construct(Banner $model)
    {
        parent::__construct($model);
    }

    /**
     * @return mixed
    */
    public function all()
    {
        return $this->model->get();
    }

    /**
     * @return mixed
    */
    public function isPublish()
    {
        return $this->model
        ->where('status_publish',1)
        ->get();
    }
    
}