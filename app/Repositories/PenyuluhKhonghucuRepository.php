<?php

namespace App\Repositories;

use App\Models\PenyuluhKhonghucu;
use Illuminate\Http\Request;

class PenyuluhKhonghucuRepository extends BaseRepository
{
    /**
     * @param PenyuluhKhonghucu $model
     */
    public function __construct(PenyuluhKhonghucu $model)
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
            ->where('nama', 'like', '%' .$searchValue . '%') 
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
        return $this->model->join('m_provinsi', 'm_provinsi.id', '=', 'm_penyuluh_khonghucu.provinsi_id')
        ->where('m_penyuluh_khonghucu.id', $value)
        ->first();
    }

}