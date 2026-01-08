<?php

namespace App\Repositories;

use App\Models\Panduan;
use Illuminate\Http\Request;

class PanduanRepository extends BaseRepository
{
    /**
     * @param Panduan $model
     */
    public function __construct(Panduan $model)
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
    
    /**
     *  Get Data By title from the collection.
     *
     * @param string $value
     * @return mixed
     */
    public function getByTitle($value)
    {
        return $this->model->where('judul', $value)->first();
    }
}