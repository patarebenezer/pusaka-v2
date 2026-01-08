<?php

namespace App\Repositories;

use App\Models\SimbaMProposal;
use Illuminate\Http\Request;

class SimbaProposalRepository extends BaseRepository
{
    /**
     * @param SimbaMProposal $model
     */
    public function __construct(SimbaMProposal $model)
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
 
    public function whereBy($field,$data)
    {
        return $this->model->where($field,$data);
    }

  

   

}