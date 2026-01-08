<?php

namespace App\Repositories;

use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiRepository extends BaseRepository
{
    /**
     * @param Pegawai $model
     */
    public function __construct(Pegawai $model)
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
}