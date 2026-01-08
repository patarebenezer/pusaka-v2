<?php

namespace App\Repositories;

use App\Models\DokumenGeneralBantuan;
use App\Repositories\BaseRepository;

class DokumenGeneralBantuanRepository extends BaseRepository
{
    public function __construct(DokumenGeneralBantuan $model)
    {
        parent::__construct($model);
    }

    public function all($satker_id = null)
    {
        if ($satker_id) {
            return $this->model->where('satker_id', $satker_id)->orderBy('id', 'desc')->get();
        }
        return $this->model->orderBy('id', 'desc')->get();
    }
}
