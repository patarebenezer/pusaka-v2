<?php

namespace App\Repositories;

use App\Models\RiwayatPendidikan;
use Illuminate\Http\Request;

class RiwayatPendidikanRepository extends BaseRepository
{
    /**
     * @param RiwayatPendidik $model
     */
    public function __construct(RiwayatPendidikan $model)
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
     * get by pendidik id
     *
     * @param integer $pendidik_id
     * @return void
     */
    public function getByPendidikId($pendidik_id)
    {
        return $this->model->where('pendidik_id',$pendidik_id)->get();

        # code...
    }
     /**
     * delete by pendidik id
     *
     * @param integer $pendidik_id
     * @return void
     */
    public function getByPendidikIdDelete($pendidik_id)
    {
        return $this->model->where('pendidik_id',$pendidik_id)->delete();

        # code...
    }


    /**
     * update by  id
     *
     * @param integer $pendidik_id
     * @param array $arr
     * @return void
     */
    public function updateById($id,array $arr)
    {
        return $this->model->whereId($id)->update($arr);

        # code...
    }

  

   

}