<?php

namespace App\Repositories;

use App\Models\PemberianRohaniawan;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PemberianRohaniawanRepository extends BaseRepository
{
    /**
     * @param PemberianRohaniawan $model
     */
    public function __construct(PemberianRohaniawan $model)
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
     *  Extract certain values from the collection.
     *
     * @param string $value
     * @return mixed
     */
    public function getById($value)
    {
        return $this->model->where('id', $value)->first();
    }


    /**
     * @param array|null $attributes
     * @return mixed
    */
    public function public($agama , Request $request)
    {
        return $this->model->select('m_pemberian_rohaniawan.*','m_agama.nama_agama')
        ->join('m_agama', 'm_agama.id', '=', 'm_pemberian_rohaniawan.agama_id')
        ->where('m_agama.nama_agama',$agama)
        ->when($request->has('search'), function ($query) use ($request) {
            $query->where('m_pemberian_rohaniawan.nama_rohaniwan', 'like', '%' . $request->search . '%');
        })
        ->get();
    }


}