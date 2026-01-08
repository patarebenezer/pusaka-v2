<?php

namespace App\Repositories;

use App\Models\Pendidik;
use Illuminate\Http\Request;
use DB;
class PendidikRepository extends BaseRepository
{
    /**
     * @param Pendidik $model
     */
    public function __construct(Pendidik $model)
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
    public function getByUstadzProfileId($value)
    {
        return $this->model->where('ustadz_profil_id',$value)->first();
    }
    
    /**
     * get by find column
     *
     * @param string $ustadz_profile_id
     * @return mixed
     */
    public function getByProfileId($ustadz_profile_id)
    {
       return  $this->model->where('ustadz_profil_id',$ustadz_profile_id)->first();
    }

    /**
     * @param int $value required
     * @return Eloquent
    */
    public function getByJenisLembagaId($value)
    {
        return $this->model->join('m_lembaga', 'm_lembaga.id', 'lembaga_id')
            ->join('m_jenis_lembaga', 'm_lembaga.jenis_lembaga_id', 'm_jenis_lembaga.id')
            ->where('m_jenis_lembaga.id',$value)->get();
    }

    /**
     * Get data Pendidik By Nik
     *
     * @param integer $nik
     * @return mixed
     */
    public function getByPendidikNik($nik)
    {
        return $this->model->where('nik',$nik)->first();
    }

     /**
     * get by jenis lembaga  id for count asatidz
     *
     * @param string $lembaga_profile_id
     * @return mixed
     */
    public function countUstadzByLembaga($value_jenis_lembaga_id)
    {
       
    return  $this->model
            ->leftJoin('m_lembaga', 'm_lembaga.id','m_pendidik.lembaga_id')
            ->select(
                DB::raw(
                    'COUNT(m_pendidik.id) as jml_pendidik',
                )
            )
            ->where('m_lembaga.jenis_lembaga_id',$value_jenis_lembaga_id)
            ->get();
        # code...
    }
    /**
     * get by lembaga profile id for rakapitulasi asatidz
     *
     * @param string $lembaga_profile_id
     * @return mixed
     */
    public function getJmlPendidik($lembaga_profile_id)
    {
      
        $data_s1 = $this->model
            ->leftJoin('m_lembaga', 'm_lembaga.id','m_pendidik.lembaga_id')
            ->select(
                DB::raw(
                    'COUNT(m_pendidik.id) as jml_pendidik',
                )
            )
            ->where('m_lembaga.lembaga_profile_id', '=', $lembaga_profile_id)
            ->where('m_pendidik.pendidikan_terakhir','LIKE','%S1%')
            ->get();
            $data_s2 = $this->model
            ->leftJoin('m_lembaga', 'm_lembaga.id','m_pendidik.lembaga_id')
            ->select(
                DB::raw(
                    'COUNT(m_pendidik.id) as jml_pendidik',
                )
            )
            ->where('m_lembaga.lembaga_profile_id', '=', $lembaga_profile_id)
            ->where('m_pendidik.pendidikan_terakhir','LIKE','%S2%')
            ->get();
            $data_s3 = $this->model
            ->leftJoin('m_lembaga', 'm_lembaga.id','m_pendidik.lembaga_id')
            ->select(
                DB::raw(
                    'COUNT(m_pendidik.id) as jml_pendidik',
                )
            )
            ->where('m_lembaga.lembaga_profile_id', '=', $lembaga_profile_id)
            ->where('m_pendidik.pendidikan_terakhir','LIKE','%S3%')
            ->get();
            $data_dibawah_s1 = $this->model
            ->leftJoin('m_lembaga', 'm_lembaga.id','m_pendidik.lembaga_id')
            ->select(
                DB::raw(
                    'COUNT(m_pendidik.id) as jml_pendidik',
                )
            )
            ->where('m_lembaga.lembaga_profile_id', '=', $lembaga_profile_id)
            ->where('m_pendidik.pendidikan_terakhir','LIKE',['%SMA%','%SMP%','%SD%'])
            ->get();
            $data_pesantren = $this->model
            ->leftJoin('m_lembaga', 'm_lembaga.id','m_pendidik.lembaga_id')
            ->select(
                DB::raw(
                    'COUNT(m_pendidik.id) as jml_pendidik',
                )
            )
            ->where('m_lembaga.lembaga_profile_id', '=', $lembaga_profile_id)
            ->where('m_pendidik.pendidikan_terakhir','LIKE','%Tidak Memiliki Pendidikan Formal%')
            ->get();
            return [
                'data_s1' => $data_s1[0]['jml_pendidik'],
                'data_s2' => $data_s2[0]['jml_pendidik'],
                'data_s3' => $data_s3[0]['jml_pendidik'],
                'data_dibawah_s1' => $data_dibawah_s1[0]['jml_pendidik'],
                'data_pendidikan_pesantren' => $data_pesantren[0]['jml_pendidik']
            ];
            
    }

    /**
     * for getting data asatidz by jenis lembaga by provincies and city
     *
     * @param integer $jenis_lembaga_id 
     * @param integer $id_prov 
     * @param integer $id_kab 
     * @param integer $sertifikasi 
     * @return mixed
     */
    public function daftarPendidikByJenisLembagaByProvByKabko($jenis_lembaga_id,$id_prov,$id_kab,$sertifikasi)
    {
        return $this->model->leftJoin('m_lembaga', 'm_lembaga.id','m_pendidik.lembaga_id')
        ->leftJoin('m_provinsi', 'm_provinsi.id','m_lembaga.provinsi_id')
        ->leftJoin('m_kabupaten', 'm_kabupaten.id','m_lembaga.kabupaten_id')
             ->select(
                'm_pendidik.id',
                'm_pendidik.ustadz_profil_id',
                'm_pendidik.nama_lengkap', 
                'm_pendidik.tempat_lahir', 
                'm_pendidik.tanggal_lahir as tanggal_lahir', 
                'm_pendidik.pendidikan_terakhir as kualifikasi', 
                'm_pendidik.sertifikasi', 
                'm_pendidik.jenis_kelamin', 
                'm_pendidik.alamat', 
                 DB::raw('
                  TIMESTAMPDIFF(YEAR, m_pendidik.tanggal_lahir, current_date) as umur
                 '),
                'm_lembaga.nama_lembaga', 

                )
            ->groupBy('m_pendidik.id')
            ->when($sertifikasi != null , function ($query) use ($sertifikasi) {
                if ($sertifikasi == 0) {
                    $query->whereNull('m_pendidik.sertifikasi')
                    ->orWhere('m_pendidik.sertifikasi',0);
                }else{
                    
                    $query->where('m_pendidik.sertifikasi',$sertifikasi);
                }
                    // ->orWhereNull('m_pendidik.sertifikasi');
            })
            ->where('m_lembaga.jenis_lembaga_id','=', $jenis_lembaga_id)
            ->where('m_lembaga.provinsi_id','=', $id_prov)
            ->where('m_lembaga.kabupaten_id','=', $id_kab)
            ->orderBy('m_pendidik.id','ASC')
            ->get();

    }


    public function daftarPendidikByLembagaId($lembaga_id)
    {
        return $this->model->leftJoin('m_lembaga', 'm_lembaga.id','m_pendidik.lembaga_id')
        ->leftJoin('m_provinsi', 'm_provinsi.id','m_lembaga.provinsi_id')
        ->leftJoin('m_kabupaten', 'm_kabupaten.id','m_lembaga.kabupaten_id')
             ->select(
                'm_pendidik.id',
                'm_pendidik.ustadz_profil_id',
                'm_pendidik.nama_lengkap', 
                'm_pendidik.tempat_lahir', 
                'm_pendidik.tanggal_lahir as tanggal_lahir', 
                'm_pendidik.alamat', 
                 DB::raw('
                  TIMESTAMPDIFF(YEAR, m_pendidik.tanggal_lahir, current_date) as umur
                 '),
                'm_lembaga.nama_lembaga', 

                )
            ->groupBy('m_pendidik.id')
            ->where('m_pendidik.lembaga_id','=', $lembaga_id)
            ->orderBy('m_pendidik.id','ASC')
            ->get();

    }
    
    public function getByLembaga($lembaga)
    {
        return DB::select('SELECT * FROM m_pendidik where lembaga_id ='.$lembaga);
    }
    public function deleteByLembaga($lembaga)
    {
        return DB::select('DELETE  FROM m_pendidik where lembaga_id ='.$lembaga);
    }
    public function insertMultiData($data)
    {
        return $this->model->insert($data);
    }
    

}