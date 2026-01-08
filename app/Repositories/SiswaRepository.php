<?php

namespace App\Repositories;

use App\Models\Siswa;
use Illuminate\Http\Request;
use DB;

class SiswaRepository extends BaseRepository
{
    /**
     * @param Siswa $model
     */
    public function __construct(Siswa $model)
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
    public function getBySiswaId($value)
    {
        return $this->model->where('siswa_id', $value)->first();
        # code...
    }
    public function getByProv($value)
    {
        return $this->model->where('provinsi_id', $value)->get();
    }

    /**
     * @param int $value required
     * @return Eloquent
     */
    public function getByJenisLembagaId($value)
    {
        return $this->model->join('m_lembaga', 'm_lembaga.id', 'lembaga_id')
            ->join('m_jenis_lembaga', 'm_lembaga.jenis_lembaga_id', 'm_jenis_lembaga.id')
            ->where('m_jenis_lembaga.id', $value)->get();
    }

    public function getJmlSantri($lembaga_profile_id)
    {
        $santri_perempuan =  $this->model
            ->leftJoin('m_lembaga', 'm_lembaga.id', 'm_siswa.lembaga_id')
            ->select(
                DB::raw(
                    'COUNT(m_siswa.id) as jml_santri',
                )
            )
            ->where('m_siswa.jenis_kelamin', '=', 'P')
            ->where('m_lembaga.lembaga_profile_id', '=', $lembaga_profile_id)
            ->get();
        $santri_laki =  $this->model
            ->leftJoin('m_lembaga', 'm_lembaga.id', 'm_siswa.lembaga_id')
            ->select(
                DB::raw(
                    'COUNT(m_siswa.id) as jml_santri',
                )
            )
            ->where('m_siswa.jenis_kelamin', '=', 'L')
            ->where('m_lembaga.lembaga_profile_id', '=', $lembaga_profile_id)
            ->get();

        return $data = [
        'santri_perempuan' =>    $santri_perempuan[0]['jml_santri'],
        'santri_laki' =>    $santri_laki[0]['jml_santri'],
        'santri_total' => $santri_laki[0]['jml_santri'] + $santri_perempuan[0]['jml_santri'] 
        ];
    }
    public function getByLembaga($lembaga)
    {
        return DB::select('SELECT * FROM m_siswa where lembaga_id ='.$lembaga);
    }
    public function deleteByLembaga($lembaga)
    {
        return DB::select('DELETE  FROM m_siswa where lembaga_id ='.$lembaga);
    }
    public function insertMultiData($data)
    {
        return $this->model->insert($data);
    }
}
