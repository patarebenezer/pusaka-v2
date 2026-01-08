<?php

namespace App\Repositories;

use App\Models\JenisPanduan;
use Illuminate\Http\Request;

class JenisPanduanRepository extends BaseRepository
{
    /**
     * @param JenisPanduan $model
     */
    public function __construct(JenisPanduan $model)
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
}