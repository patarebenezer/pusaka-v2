<?php

namespace App\Repositories;

use App\Models\LembagaBuddha;
use Illuminate\Http\Request;

class LembagaBuddhaRepository extends BaseRepository
{
    /**
     * @param LembagaBuddha $model
     */
    public function __construct(LembagaBuddha $model)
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
        ->when(isset($attributes['jenis_lembaga']) && $attributes['jenis_lembaga'] != "", function ($query) use ($attributes)  {
            $query->where('jenis_lembaga', $attributes['jenis_lembaga']);
        })
        ->get();
    }

    /**
     * Get data where 'jenis_lembaga' same with parameter
     * @return mixed
    */
    public function whereJenisLembagaSameWithParameter($jenis_lembaga)
    {
        return $this->model->where('jenis_lembaga', $jenis_lembaga)->get();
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