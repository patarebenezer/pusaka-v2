<?php

namespace App\Repositories;

use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaRepository extends BaseRepository
{
    /**
     * @param Berita $model
     */
    public function __construct(Berita $model)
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
     * Get data where 'status' is 'publish'
     * @return mixed
    */
    public function isPublish()
    {
        return $this->model
        ->where('status', 'publish')
        ->orderBy('id', 'DESC')
        ->limit(5)
        ->get();
    }


    /**
     * Get data where 'status' is 'publish' and where 'nama_agama'
     * @param string agama
     * @return mixed
    */
    public function isPublishByAgama(string $agama)
    {
        return $this->model
        ->select('m_berita.*','m_kategori_berita.kategori','m_agama.nama_agama')
        ->join('m_agama', 'm_agama.id', '=', 'm_berita.agama_id')
        ->join('m_kategori_berita', 'm_kategori_berita.id', '=', 'm_berita.kategori_berita_id')
        ->where('status', 'publish')
        ->where('m_agama.nama_agama',$agama)
        ->orderBy('m_berita.id', 'DESC')
        ->limit(5)
        ->get();
    }

    /**
     * @param $value (id) required
     * @return data model
    */
    public function getById($value)
    {
        return $this->model->where('id', $value)
        ->first();
    }


}