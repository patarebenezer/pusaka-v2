<?php

namespace App\Repositories;

use App\Models\LembagaHindu;
use Illuminate\Http\Request;

class LembagaHinduRepository extends BaseRepository
{
    /**
     * @param LembagaHindu $model
     */
    public function __construct(LembagaHindu $model)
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
        ->when(isset($attributes['jenis']) && $attributes['jenis'] != "", function ($query) use ($attributes)  {
            $query->where('jenis', $attributes['jenis']);
        })
        ->get();
    }

    /**
     * Get data where 'jenis' same with parameter
     * @return mixed
    */
    public function whereJenisLembagaSameWithParameter($jenis)
    {
        return $this->model->where('jenis', $jenis)->get();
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
            ->when($request->has('jenis'), function ($query) use ($request) {
                $query->where('jenis',$request->jenis);
            })
            ->where('nama_lembaga', 'like', '%' .$searchValue . '%') 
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