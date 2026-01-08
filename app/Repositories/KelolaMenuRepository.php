<?php

namespace App\Repositories;

use App\Models\KelolaMenu;
use Illuminate\Http\Request;

class KelolaMenuRepository extends BaseRepository
{
    /**
     * @param KelolaMenu $model
     */
    public function __construct(KelolaMenu $model)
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

    
}