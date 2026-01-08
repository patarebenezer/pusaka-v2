<?php

namespace App\Repositories;

use App\Models\JenisTempatIbadah;
use Illuminate\Http\Request;

class JenisTempatIbadahRepository extends BaseRepository
{
    /**
     * @param JenisTempatIbadah $model
     */
    public function __construct(JenisTempatIbadah $model)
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