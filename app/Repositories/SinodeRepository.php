<?php

namespace App\Repositories;

use App\Models\Sinode;
use Illuminate\Http\Request;

class SinodeRepository extends BaseRepository
{
    /**
     * @param Sinode $model
     */
    public function __construct(Sinode $model)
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
     * @param array|null $attributes
     * @return mixed
    */
    public function public(Request $request)
    {
        return $this->model->select('m_sinode.*','m_provinsi.nama_provinsi')
        ->join('m_provinsi', 'm_provinsi.id', '=', 'm_sinode.provinsi_id')
        ->when($request->has('search'), function ($query) use ($request) {
            $query->where('m_sinode.nama_sinode', 'like', '%' . $request->search . '%');
        })
        ->when($request->has('provinsi_id'), function ($query) use ($request) {
            $query->where('m_sinode.provinsi_id', $request->provinsi_id );
        })
        ->get();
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