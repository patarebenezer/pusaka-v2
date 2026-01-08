<?php

namespace App\Repositories;

use App\Models\KategoriBerita;
use Illuminate\Http\Request;

class KategoriBeritaRepository extends BaseRepository
{
    /**
     * @param KategoriBerita $model
     */
    public function __construct(KategoriBerita $model)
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