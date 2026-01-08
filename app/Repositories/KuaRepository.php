<?php

namespace App\Repositories;

use App\Models\Kua;
use Illuminate\Http\Request;
use DB;

class KuaRepository extends BaseRepository
{
    /**
     * @param Kua $model
     */
    public function __construct(Kua $model)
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
     * Function to get data all for public with paginate and calculate distance
     * @param Request $request
     * @return mixed
    */
    public function publicAll(Request $request)
    {
        $longitude = $request->longitude;
        $latitude  = $request->latitude;
        $isLanLon  = $request->has('latitude') && $latitude != "" && $request->has('longitude') && $longitude != "";

        return $this->query($request)
            ->when($isLanLon, function ($query) {
                $query->whereRaw("
                    longitude BETWEEN (SELECT MIN(longitude)) AND (SELECT MAX(longitude)) AND 
                    latitude BETWEEN (SELECT MIN(latitude)) AND (SELECT MAX(latitude))
                ");
            })
            ->select(
                'm_kua.*'
            )
            ->when($isLanLon, function ($query) use ($longitude, $latitude) {
                $query->orderBy(DB::raw("POW(longitude -($longitude), 2) + POW((latitude -($latitude)), 2)"));
            })
            ->when(! $isLanLon, function ($query) {
                $query->orderBy('provinsi_id')
                    ->orderBy('kabupaten_id');
            })
            ->paginate($request->rows ?? $this->paginate)
            ->withQueryString();
    }



    /**
     * Function to get data all with filter query
     * 
     * @param Request $request
    */
    private function query(Request $request)
    {
        return $this->model
            ->when($request->has('provinsi_id') && $request->provinsi_id != "", function ($query) use ($request) {
                $query->where('m_kua.provinsi_id', $request->provinsi_id)
                    ->when($request->has('kabupaten_id') && $request->kabupaten_id != "", function ($query) use ($request) {
                            return $query->where('m_kua.kabupaten_id', $request->kabupaten_id);
                    });
            })
            ->when($request->has('search') && $request->search != "", function ($query) use ($request) {
                $query->where('m_kua.nama_masjid', "LIKE", "%". $request->search ."%");
            });
    }

    public function getById($value)
    {
        return $this->model->where('id', $value)
        ->first();
    }



}