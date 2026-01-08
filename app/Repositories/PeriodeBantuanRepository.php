<?php

namespace App\Repositories;

use App\Models\PeriodeBantuan;
use Illuminate\Http\Request;

class PeriodeBantuanRepository extends BaseRepository
{
    /**
     * @param PeriodeBantuan $model
     */
    public function __construct(PeriodeBantuan $model)
    {
        parent::__construct($model);
    }

    /**
     * @param array|null $attributes
     * @return mixed
    */
    public function all()
    {
        return $this->model->orderBy('id', 'desc')->get();
    }

    /**
     * @param $value (id) required
     * @return data model
    */
    public function getById($value)
    {
        return $this->model->where('id', $value)->first();
    }
}
