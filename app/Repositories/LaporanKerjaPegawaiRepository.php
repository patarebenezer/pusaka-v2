<?php

namespace App\Repositories;

use App\Models\LaporanKerjaPegawai;
use Illuminate\Http\Request;

class LaporanKerjaPegawaiRepository extends BaseRepository
{
    /**
     * @param LaporanKerjaPegawai $model
     */
    public function __construct(LaporanKerjaPegawai $model)
    {
        parent::__construct($model);
    }

    /**
     * @return mixed
    */
    public function all()
    {
        return $this->model->get();
    }


    /**
     * @return mixed
    */
    public function getByRangeDate($from,$to,$userId)
    {
        return $this->model->whereBetween('tanggal', [$from, $to])
        ->where('user_id',$userId)
        ->get();
    }

}