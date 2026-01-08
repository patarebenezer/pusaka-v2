<?php

namespace App\Repositories;

use App\Models\TempatIbadah;
use Illuminate\Http\Request;

class TempatIbadahRepository extends BaseRepository
{
    /**
     * @param TempatIbadah $model
     */
    public function __construct(TempatIbadah $model)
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
            ->when(isset($attributes['agama_id']), function ($query) use ($attributes) {
                $query->where('agama_id', $attributes['agama_id']);
            })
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
            ->when($request->has('provinsi_id'), function ($query) use ($request) {
                $query->where('provinsi_id',$request->provinsi_id);
            })
            ->where('nama_tempat_ibadah', 'like', '%' .$searchValue . '%') 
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