<?php

namespace App\Repositories;

use App\Models\JenisLembaga;
use Illuminate\Http\Request;

class JenisLembagaRepository extends BaseRepository
{
    /**
     * @param JenisLembaga $model
     */
    public function __construct(JenisLembaga $model)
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
        return $this->model->with(['agama'])->get()->map(function ($item) use ($value) {
            $item['item'] = $item->agama->nama_agama.' - '.$item->$value;
            return $item;
        })->pluck('item', 'id');
    }
    /**
     * get by id
     *
     * @param integer $id
     * @return mixed
     */
    public function getById($id)
    {
        return $this->model->where('id',$id)->first();
        # code...
    }

     /**
     * get by jenisLembaga
     *
     * @param integer $jenisLembaga
     * @return mixed
     */
    public function getByJenisLembaga($jenisLembaga)
    {
        return $this->model->where('jenis_lembaga',$jenisLembaga)->first();
        # code...
    }
}
