<?php

namespace App\Repositories;

use App\Models\JenisDoa;
use Illuminate\Http\Request;

class JenisDoaRepository extends BaseRepository
{
    /**
     * @param JenisDoa $model
     */
    public function __construct(JenisDoa $model)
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
        return $this->model->with(['agama'])->get()->map(function ($item) use ($value) {
            $item['item'] = $item->agama->nama_agama.' - '.$item->$value;
            return $item;
        })->pluck('item', 'id');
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