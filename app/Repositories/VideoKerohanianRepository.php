<?php

namespace App\Repositories;

use App\Models\VideoKerohanian;
use Illuminate\Http\Request;

class VideoKerohanianRepository extends BaseRepository
{
    /**
     * @param VideoKerohanian $model
     */
    public function __construct(VideoKerohanian $model)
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
     * Get data where 'status_publish' is true
     * @return mixed
    */
    public function isPublish()
    {
        return $this->model->where('status_publish', 1)->get();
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