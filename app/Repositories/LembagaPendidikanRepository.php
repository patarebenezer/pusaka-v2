<?php

namespace App\Repositories;

use App\Models\LembagaPendidikan;
use Illuminate\Http\Request;

class LembagaPendidikanRepository extends BaseRepository
{
    /**
     * @param LembagaPendidikan $model
     */
    public function __construct(LembagaPendidikan $model)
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
     * Get data where 'status_publish' is true
     * @return mixed
    */
    public function isPublish()
    {
        return $this->model->where('status_publish', 1)->get();
    }

    /**
     *  Extract certain values from the collection.
     *
     * @param string $value
     * @return mixed
     */
    public function getById($value)
    {
        return $this->model->where('id', $value)
        ->first();
    }


    /**
     * @param array|null $attributes
     * @return mixed
    */
    public function public($agama , Request $request)
    {
        return $this->model->select('m_lembaga_pendidikan.*','m_agama.nama_agama')
        ->join('m_agama', 'm_agama.id', '=', 'm_lembaga_pendidikan.agama_id')
        ->where('m_agama.nama_agama',$agama)
        ->when($request->has('search'), function ($query) use ($request) {
            $query->where('m_lembaga_pendidikan.nama_lembaga', 'like', '%' . $request->search . '%');
        })
        ->when($request->has('prov'), function ($query) use ($request) {
            $query->whereIn('m_lembaga_pendidikan.provinsi_id', $request->prov );
        })  
        ->when($request->has('jenjang'), function ($query) use ($request) {
            $query->where('m_lembaga_pendidikan.jenjang_pendidikan', $request->jenjang );
        })
        ->when($request->has('jenjangh'), function ($query) use ($request) {
            $query->where('m_lembaga_pendidikan.nama_lembaga', 'like', '%' .$request->jenjangh . '%');
        })
        ->orderBy('m_lembaga_pendidikan.nama_lembaga')
        ->paginate(10);
    }

    

    /**
     * @param array|null $attributes
     * @return mixed
    */
    public function publicScrollPaginate($agama , Request $request)
    {
        return $this->model->select('m_lembaga_pendidikan.*','m_provinsi.nama_provinsi','m_agama.nama_agama')
        ->join('m_provinsi', 'm_provinsi.id', '=', 'm_lembaga_pendidikan.provinsi_id')
        ->join('m_agama', 'm_agama.id', '=', 'm_lembaga_pendidikan.agama_id')
        ->where('m_agama.nama_agama',$agama)
        ->when($request->has('search'), function ($query) use ($request) {
            $query->where('m_lembaga_pendidikan.nama_lembaga', 'like', '%' . $request->search . '%');
        })
        ->when($request->has('provinsi_id'), function ($query) use ($request) {
            $query->where('m_lembaga_pendidikan.provinsi_id', $request->provinsi_id );
        })   
        ->when($request->has('kabupaten_id'), function ($query) use ($request) {
            $query->where('m_lembaga_pendidikan.kabupaten_id', $request->kabupaten_id);
        }) 
        ->when($request->has('jenjang'), function ($query) use ($request) {
            $query->where('m_lembaga_pendidikan.jenjang_pendidikan', $request->jenjang );
        })
        ->paginate($request->rows ?? $this->paginate)
        ->withQueryString();
    }


    /**
     * @param array|null $attributes
     * @return mixed
    */
    public function publicScrollPaginateHindu($agama , Request $request)
    {
        return $this->model->select('m_lembaga_pendidikan.*','m_provinsi.nama_provinsi','m_agama.nama_agama')
        ->join('m_provinsi', 'm_provinsi.id', '=', 'm_lembaga_pendidikan.provinsi_id')
        ->join('m_agama', 'm_agama.id', '=', 'm_lembaga_pendidikan.agama_id')
        ->where('m_agama.nama_agama',$agama)
        ->when($request->has('search'), function ($query) use ($request) {
            $query->where('m_lembaga_pendidikan.nama_lembaga', 'like', '%' . $request->search . '%');
        })
        ->when($request->has('provinsi_id'), function ($query) use ($request) {
            $query->where('m_lembaga_pendidikan.provinsi_id', $request->provinsi_id );
        })   
        ->when($request->has('kabupaten_id'), function ($query) use ($request) {
            $query->where('m_lembaga_pendidikan.kabupaten_id', $request->kabupaten_id);
        }) 
        ->when($request->has('jenjang'), function ($query) use ($request) {
            $query->where('m_lembaga_pendidikan.jenjang_pendidikan', 'like', '%' .$request->jenjang . '%');
        })
        ->paginate($request->rows ?? $this->paginate)
        ->withQueryString();
    }



    /**
     * @param array|null $attributes
     * @return mixed
    */
    public function getJenjangHindu()
    {
        return $this->model->select('jenjang_pendidikan')
        ->join('m_agama', 'm_agama.id', '=', 'm_lembaga_pendidikan.agama_id')
        ->where('m_agama.nama_agama','Hindu')
        ->distinct()
        ->get();
    }

}