<?php

namespace App\Repositories;

use App\Models\JenjangMDT;
use Illuminate\Http\Request;

class RefJenjangMdtRepository extends BaseRepository
{
    /**
     * @param JenjangMDT $model
     */
    public function __construct(JenjangMDT $model)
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
     public function getByDesc($desc)
    {
        return $this->model->where('desc',$desc)->first();
    }
 
    
}