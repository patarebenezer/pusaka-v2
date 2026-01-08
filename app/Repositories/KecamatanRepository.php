<?php

namespace App\Repositories;

use App\Models\Kecamatan;
use Illuminate\Http\Request;

class KecamatanRepository extends BaseRepository
{
    /**
     * @param Kecamatan $model
     */
    public function __construct(Kecamatan $model)
    {
        parent::__construct($model);
    }

    /**
     * @param array|null $attributes
     * @return mixed
    */
    public function all($attributes = [])
    {
        return $this->model
        ->when(isset($attributes['kabupaten_id']), function ($query) use ($attributes) {
            $query->where('kabupaten_id', $attributes['kabupaten_id']);
        })
        ->get();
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