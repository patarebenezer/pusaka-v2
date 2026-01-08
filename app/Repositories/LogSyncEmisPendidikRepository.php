<?php

namespace App\Repositories;

use App\Models\LogSyncEmisPendidik;
use Illuminate\Http\Request;

class LogSyncEmisPendidikRepository extends BaseRepository
{
    /**
     * @param LogSyncEmisPendidik $model
     */
    public function __construct(LogSyncEmisPendidik $model)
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