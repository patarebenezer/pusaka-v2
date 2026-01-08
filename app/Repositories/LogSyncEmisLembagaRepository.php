<?php

namespace App\Repositories;

use App\Models\LogSyncEmisLembaga;
use Illuminate\Http\Request;

class LogSyncEmisLembagaRepository extends BaseRepository
{
    /**
     * @param LogSyncEmisLembaga $model
     */
    public function __construct(LogSyncEmisLembaga $model)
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

    public function whereByJenisLembagaAndKabKoId($jenis_lembaga,$kabupaten_id)
    {
        return $this->model->where('jenis_lembaga',$jenis_lembaga)->where('kabupaten_id',$kabupaten_id)->first();
        # code...
    }
  

}