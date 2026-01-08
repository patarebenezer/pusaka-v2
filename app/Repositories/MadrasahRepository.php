<?php

namespace App\Repositories;

use App\Models\Madrasah;
use Illuminate\Http\Request;

class MadrasahRepository extends BaseRepository
{
    /**
     * @param Madrasah $model
     */
    public function __construct(Madrasah $model)
    {
        parent::__construct($model);
    }

    /**
     * @param array|null $attributes
     * @return mixed
    */
    public function all($attributes = [])
    {
        return $this->model->get();
    }

    /**
     * @param array|null $attributes
     * @return mixed
    */
    public function public(Request $request)
    {
        return $this->model->when($request->has('search'), function ($query) use ($request) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        })
        ->when($request->has('prov'), function ($query) use ($request) {
            $query->whereIn('propinsi_id', $request->prov );
        }) 
        ->orderBy('nama')
        ->paginate(10);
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