<?php

namespace App\Repositories;

use App\Models\KalenderAgama;
use Illuminate\Http\Request;

class KalenderAgamaRepository extends BaseRepository
{
    /**
     * @param KalenderAgama $model
     */
    public function __construct(KalenderAgama $model)
    {
        parent::__construct($model);
    }

    /**
     * @param array|null $attributes
     * @return mixed
    */
    public function all(Request $request)
    {
        return $this->model
        ->when($request->has('agama_id'), function ($query) use ($request) {
            $query->where('agama_id', $request->agama_id);
        })
        ->when($request->has('bulan'), function ($query) use ($request) {
            $query->whereMonth('tanggal', $request->bulan);
        })
        ->when($request->has('tahun'), function ($query) use ($request) {
            $query->whereYear('tanggal', $request->tahun);
        })
        ->get();
    }


    /**
     * @return mixed
    */
    public function thisYear()
    {
        return $this->model->select('m_kalender_agama.*','m_agama.nama_agama')
        ->join('m_agama', 'm_agama.id', '=', 'm_kalender_agama.agama_id')
        ->whereYear('tanggal',date('Y'))
        ->get();
    }
    

    /**
     * @param Request $request
     * @return mixed
    */
    public function paginate(Request $request)
    {
        $draw = $request->get('draw'); 

        $start = $request->get("start"); 

        $rowperpage = $request->get("length"); // Rows display per page 

        $columnIndex_arr = $request->get('order'); 

        $columnName_arr = $request->get('columns'); 

        $order_arr = $request->get('order'); 

        $search_arr = $request->get('search'); 

        $columnIndex = $columnIndex_arr[0]['column']; // Column index 

        $columnName = $columnName_arr[$columnIndex]['data']; // Column name 

        $columnSortOrder = $order_arr[0]['dir']; // asc or desc 

        $searchValue = $search_arr['value']; // Search value 

        return $this->model
            ->where('event', 'like', '%' .$searchValue . '%') 
            ->skip($start) 
            ->take($rowperpage)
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