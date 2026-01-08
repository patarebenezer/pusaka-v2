<?php

namespace App\Repositories;

use App\Models\RekapBantuan;
use Illuminate\Http\Request;

class RekapBantuanRepository extends BaseRepository
{
    /**
     * @param RekapBantuan $model
     */
    public function __construct(RekapBantuan $model)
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
            ->where('nama_lembaga', 'like', '%' .$searchValue . '%') 
            ->when($request->has('status_publish'), function ($query) use ($request) {
                $query->where('status_publish', $request->status_publish);
            })
            ->when($request->has('satker_id'), function ($query) use ($request) {
                $query->where('satker_id', $request->satker_id);
            })
            ->when($request->has('bantuan_id'), function ($query) use ($request) {
                $query->where('bantuan_id', $request->bantuan_id);
            })
            ->orderBy('id', 'DESC')
            ->skip($start) 
            ->take($rowperpage)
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