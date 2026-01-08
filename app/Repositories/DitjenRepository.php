<?php

namespace App\Repositories;

use App\Models\Ditjen;
use Illuminate\Http\Request;

class DitjenRepository extends BaseRepository
{
    /**
     * @param Ditjen $model
     */
    public function __construct(Ditjen $model)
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