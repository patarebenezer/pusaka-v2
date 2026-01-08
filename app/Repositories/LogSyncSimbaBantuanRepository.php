<?php

namespace App\Repositories;

use App\Models\LogSyncSimbaBantuan;
use Illuminate\Http\Request;

class LogSyncSimbaBantuanRepository extends BaseRepository
{
    /**
     * @param LogSyncSimbaBantuan $model
     */
    public function __construct(LogSyncSimbaBantuan $model)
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

    public function whereByLembagaIdAndJenisLembaga($lembaga_id,$jenis_lembaga)
    {
        return $this->model->where('lembaga_id',$lembaga_id)->where('jenis_lembaga',$jenis_lembaga);
    }
  
}