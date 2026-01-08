<?php

namespace App\Repositories;

use App\Models\Lembaga;
use Illuminate\Http\Request;
use DB;
class LembagaRepository extends BaseRepository
{
    /**
     * @param Lembaga $model
     */
    public function __construct(Lembaga $model)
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
    public function getByLembagaProfileId($value)
    {
        return $this->model->where('lembaga_profile_id',$value)->first();
    }
    public function getByJenisLembagaId($jenis_lembaga_id)
    {
        return $this->model->where('jenis_lembaga_id',$jenis_lembaga_id)->get();
    }
    

  
    
    /**
     * get lembaga by jenis lembaga in provinsi and kabupaten
     *
     * @param integer $jenis_lembaga_id
     * @return void
     */
    public function daftarLembagaByJenisLembagaByProvByKabko($jenis_lembaga_id,$id_prov,$id_kab)
    {

        
        return $this->model->leftJoin('m_provinsi', 'm_provinsi.id','m_lembaga.provinsi_id')
        ->leftJoin('m_kabupaten', 'm_kabupaten.id','m_lembaga.kabupaten_id')
             ->select(
                'm_lembaga.id',
                'm_lembaga.nama_lembaga', 
                'm_lembaga.lembaga_profile_id', 
                'm_lembaga.nsm', 
                'm_lembaga.telepon', 
                'm_lembaga.alamat', 
                'm_lembaga.tahun_m as tahun_berdiri',
                )
            ->groupBy('m_lembaga.id')
            ->where('m_lembaga.jenis_lembaga_id','=', $jenis_lembaga_id)
            ->where('m_lembaga.provinsi_id','=', $id_prov)
            ->where('m_lembaga.kabupaten_id','=', $id_kab)
            ->orderBy('m_lembaga.id','ASC')
            ->get();
    }

    /**
     * get by lembaga profile id
     *
     * @param string $lembaga_profile_id
     * @return void
     */
    public function getDetailByLembagaProfileId($lembaga_profile_id)
    {
        $santri = $this->model->leftJoin('m_siswa', 'm_siswa.lembaga_id','m_lembaga.id')
        ->select('m_siswa.id', DB::raw('
            COUNT(m_siswa.id) as jml_santri
        '))
        ->where('m_lembaga.lembaga_profile_id','=', $lembaga_profile_id)
        ->groupBy('m_siswa.id');
          
        return $this->model
            // ->leftJoin('m_lembaga', 'm_lembaga.kabupaten_id','m_kabupaten.id')
            // ->leftJoinSub($jmlSantri, 'js', function ($q){
            //     $q->on('m_kabupaten.id', 'js.kabupaten_id');
            // })
            ->leftJoinSub($santri, 'js', function ($q){
                $q->on('m_lembaga.id', 'js.lembaga_id');
            })
             ->select(
                'm_lembaga.nama_lembaga',
                'm_lembaga.alamat',
                'm_lembaga.tanggal_sk_lembaga',
                'm_lembaga.alamat',
                'm_lembaga.email',
                'm_lembaga.nsm',
                'm_lembaga.telepon',
                'js.jml_santri',
                DB::raw(
                    'COUNT(m_lembaga.id) as jml_lembaga,',
                )
                )
            // ->groupBy('m_lembaga.id')
            // ->where('m_kabupaten.provinsi_id','=', $id_prov)
            ->where('m_lembaga.lembaga_profile_id','=', $lembaga_profile_id)
            // ->orderBy('m_kabupaten.id','ASC')    
            ->get();
    }

     /**
     * get by lembaga profile id for rekapitulasi jml santri
     *
     * @param string $lembaga_profile_id
     * @return void
     */
    public function getJmlSantri($lembaga_profile_id)
    {
        $santri = $this->model->leftJoin('m_siswa', 'm_siswa.lembaga_id','m_lembaga.id')
        ->select('m_siswa.id', DB::raw('
            COUNT(m_siswa.id) as jml_santri
        '))
        ->where('m_siswa.jenis_kelamin','=', 'P')
        ->where('m_lembaga.lembaga_profile_id','=', $lembaga_profile_id)
        ->groupBy('m_siswa.id');
        return $this->model
            ->leftJoinSub($santri, 'js', function ($q){
                $q->on('m_lembaga.id', 'js.lembaga_id');
            })
            ->select(
                'js.jml_santri',
                DB::raw(
                    'COUNT(m_lembaga.id) as jml_lembaga,',
                )
            )
            // ->groupBy('m_lembaga.id')
            // ->where('m_kabupaten.provinsi_id','=', $id_prov)
            ->where('m_lembaga.lembaga_profile_id','=', $lembaga_profile_id)
            // ->orderBy('m_kabupaten.id','ASC')    
            ->get();
    }


    /**
     * @param array|null $attributes
     * @return mixed
    */
    public function public(string $agama , string $jenisLembaga , Request $request)
    {
        return $this->model->select('m_lembaga.*','m_provinsi.nama_provinsi','m_agama.nama_agama')
        ->join('m_provinsi', 'm_provinsi.id', '=', 'm_lembaga.provinsi_id')
        ->join('m_agama', 'm_agama.id', '=', 'm_lembaga.agama_id')
        ->join('m_jenis_lembaga', 'm_jenis_lembaga.id', '=', 'm_lembaga.jenis_lembaga_id')
        ->where('m_agama.nama_agama',$agama)
        ->where('m_jenis_lembaga.jenis_lembaga',$jenisLembaga)
        ->when($request->has('search'), function ($query) use ($request) {
            $query->where('m_lembaga.nama_lembaga', 'like', '%' . $request->search . '%');
        })
        ->when($request->has('prov'), function ($query) use ($request) {
            $query->whereIn('m_lembaga.provinsi_id', $request->prov );
        }) 
        ->when($request->has('jenjang'), function ($query) use ($request) {
            $query->whereIn('m_lembaga.jenjang_id', $request->jenjang );
        })
        ->orderBy('m_lembaga.nama_lembaga')
        ->paginate(10);
    }   

    public function getByKabko($kabko)
    {
        return DB::select('SELECT * FROM m_lembaga where kabupaten_id ='.$kabko);
    }
    public function deleteByKabko($kabko)
    {
        return DB::select('DELETE  FROM m_lembaga where kabupaten_id ='.$kabko);
    }
    public function insertMultiData($data)
    {
        return $this->model->insert($data);
    }

}