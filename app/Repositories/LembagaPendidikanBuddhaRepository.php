<?php

namespace App\Repositories;

use App\Models\LembagaPendidikanBuddha;
use Illuminate\Http\Request;

class LembagaPendidikanBuddhaRepository extends BaseRepository
{
    /**
     * @param LembagaPendidikanBuddha $model
     */
    public function __construct(LembagaPendidikanBuddha $model)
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
     * @param array|null $attributes
     * @return mixed
    */
    public function public(string $jenisLembaga , Request $request)
    {
        return $this->model->where('jenis_lembaga',$jenisLembaga)
        ->when($request->has('search'), function ($query) use ($request) {
            $query->where('nama_lembaga', 'like', '%' . $request->search . '%');
        })
        ->when($request->has('prov'), function ($query) use ($request) {
            $query->whereIn('provinsi_id', $request->prov );
        })  
        ->orderBy('nama_lembaga') 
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