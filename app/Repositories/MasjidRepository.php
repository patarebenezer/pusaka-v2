<?php

namespace App\Repositories;

use App\Models\Masjid;
use Illuminate\Http\Request;
use DB;

class MasjidRepository extends BaseRepository
{
    /**
     * Repository constructor.
     * define repository as variable
     * @param Masjid $model
    */
    public function __construct(Masjid $model)
    {
        parent::__construct($model);
    }

    /**
     * Function to get all data 
     * @param array|null $attributes
     * @return mixed
    */
    public function all()
    {
        return $this->model->get();
    }


    /**
     * Function to get data where latitude longitude is null and limit 500 data
     * @param array|null $attributes
     * @return mixed
    */
    public function getLimitLatLongIsNull()
    {
        return $this->model->where('latitude',null)
        ->where('longitude',null)
        ->limit(500)
        ->get();
    }

    /**
     * Function to count data where latitude longitude is null
     * @param array|null $attributes
     * @return mixed
    */
    public function countLimitLatLongIsNull()
    {
        return $this->model->where('latitude',null)
        ->where('longitude',null)
        ->count();
    }

    /**
     * Function to get data where provinsi_id kabupaten_id is null and limit 5000 data
     * @param array|null $attributes
     * @return mixed
    */
    public function getLimitProvKabIdIsNull()
    {
        return $this->model->where('provinsi_id',null)
        ->where('kabupaten_id',null)
        ->limit(5000)
        ->get();
    }

    /**
     * Function to count data where provinsi_id kabupaten_id is null
     * @param array|null $attributes
     * @return mixed
    */
    public function countLimitProvKabIdIsNull()
    {
        return $this->model->where('provinsi_id',null)
        ->where('kabupaten_id',null)
        ->count();
    }

    /**
     * Function to get data where id with parameter
     * @param $value (id) required
     * @return data model
    */
    public function getById($value)
    {
        return $this->model->where('id', $value)
        ->first();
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
                'm_masjid.*'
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
                $query->where('m_masjid.provinsi_id', $request->provinsi_id)
                    ->when($request->has('kabupaten_id') && $request->kabupaten_id != "", function ($query) use ($request) {
                            return $query->where('m_masjid.kabupaten_id', $request->kabupaten_id);
                    });
            })
            ->when($request->has('search') && $request->search != "", function ($query) use ($request) {
                $query->where('m_masjid.nama_masjid', "LIKE", "%". $request->search ."%");
            });
    }

}