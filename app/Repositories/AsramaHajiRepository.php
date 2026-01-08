<?php

namespace App\Repositories;

use App\Models\AsramaHaji;
use Illuminate\Http\Request;

class AsramaHajiRepository extends BaseRepository
{
    /**
     * @param AsramaHaji $model
     */
    public function __construct(AsramaHaji $model)
    {
        parent::__construct($model);
    }

    /**
     * @param array|null $attributes
     * @return mixed
    */
    public function all(Request $request)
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
     *  Get data by ID from the collection.
     *
     * @param int $value
     * @return mixed
     */
    public function getById($value)
    {
        return $this->model->select('m_asrama_haji.*','m_kabupaten.nama_kabupaten')
        ->join('m_kabupaten', 'm_kabupaten.id', '=', 'm_asrama_haji.kabupaten_id')
        ->where('m_asrama_haji.id', $value)
        ->first();
    }
    
}