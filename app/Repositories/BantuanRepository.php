<?php

namespace App\Repositories;

use App\Models\Bantuan;
use Illuminate\Http\Request;

class BantuanRepository extends BaseRepository
{
    /**
     * @param Bantuan $model
     */
    public function __construct(Bantuan $model)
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
            ->where('nama_bantuan', 'like', '%' .$searchValue . '%') 
            ->when($request->has('jenis'), function ($query) use ($request) {
                $query->where('jenis', $request->jenis);
            })
            ->when($request->has('status_publish'), function ($query) use ($request) {
                $query->where('status_publish', $request->status_publish);
            })
            ->when($request->has('satker_id'), function ($query) use ($request) {
                $query->where('satker_id', $request->satker_id);
            })
            ->orderBy('id', 'DESC')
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