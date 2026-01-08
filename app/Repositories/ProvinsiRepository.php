<?php

namespace App\Repositories;

use App\Models\Provinsi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class ProvinsiRepository extends BaseRepository
{

    /**
     * @param Provinsi $model
     */
    public function __construct(Provinsi $model)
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
     *
     * @return mixed
    */
    public function getToSelect()
    {
        return $this->model->get(["nama_provinsi","id"]);
    }

    /**
     *
     * @return mixed
    */
    public function getToSelectLimit()
    {
        return $this->model->limit(8)->get(["nama_provinsi","id"]);
    }

    /**
    * get by id
    * @param integer $id
    * @return mixed
    */
    public function getById($id)
    {
        return $this->model->where('id',$id)->first();
    }


    /**
    * get by limit
    * @param integer $number
    * @return mixed
    */
    public function limit($number)
    {
        return $this->model->limit($number)->get();
    }
     /**
    * get by where
    * @param string $search
    * @return mixed
    */
    public function search($search)
    {
        return $this->model->where('nama_provinsi','like',"%".$search."%")->get();
    }


    /**
     *   get total data recapitulation by type of institution
     *
     * @param Request [jenis_lembaga_id, santri_minimal_maksimal, ]
     * 
     * @return void
     */
    public function getJenisLembagaCountForKelembagaan(Request $request)
    {
     

        // $jmlSantriMukim = $this->model->leftJoin('m_lembaga', 'm_lembaga.provinsi_id','m_provinsi.id')
        // ->leftJoin('m_siswa', 'm_siswa.lembaga_id','m_lembaga.id')
        // ->select('m_provinsi.id as provinsi_id', DB::raw('
        //     COUNT(m_siswa.id) as jml_santri_mukim
        // '))
        // ->where('m_lembaga.jenjang_id','=', 1)
        // ->where('m_lembaga.jenis_lembaga_id','=', 1)
        // ->groupBy('m_provinsi.id');

        // $jmlSantriTidakMukim = $this->model->leftJoin('m_lembaga', 'm_lembaga.provinsi_id','m_provinsi.id')
        // ->join('m_siswa', 'm_siswa.lembaga_id','m_lembaga.id')
        // ->select('m_provinsi.id as provinsi_id', DB::raw('
        //     COUNT(m_siswa.id) as jml_santri_tidak_mukim
        // '))
        // ->where('m_lembaga.jenjang_id','=', 2)
        // ->where('m_lembaga.jenis_lembaga_id','=', 1)
        // ->groupBy('m_provinsi.id');

        $jmlSantri = $this->model->leftJoin('m_lembaga', 'm_lembaga.provinsi_id','m_provinsi.id')
        ->leftJoin('m_siswa', 'm_siswa.lembaga_id','m_lembaga.id')
        ->select('m_provinsi.id as provinsi_id', DB::raw('
            COUNT(m_siswa.id) as jml_santri
        '))
        ->where('m_lembaga.jenis_lembaga_id','=', $request->id)
        ->groupBy('m_provinsi.id');

        $jmlUstadz = $this->model->leftJoin('m_lembaga', 'm_lembaga.provinsi_id','m_provinsi.id')
        ->leftJoin('m_pendidik', 'm_pendidik.lembaga_id','m_lembaga.id')
        ->select('m_provinsi.id as provinsi_id', DB::raw('
            COUNT(m_pendidik.id) as jml_ustadz
        '))
        ->where('m_lembaga.jenis_lembaga_id','=', $request->id)
        ->groupBy('m_provinsi.id');

        
        return $this->model->leftJoin('m_lembaga', 'm_lembaga.provinsi_id','m_provinsi.id')
            ->leftJoinSub($jmlSantri, 'js', function ($q){
                $q->on('m_provinsi.id', 'js.provinsi_id');
            })
            ->leftJoinSub($jmlUstadz, 'ju', function ($q){
                $q->on('m_provinsi.id', 'ju.provinsi_id');
            })
            //  ->leftJoin('m_pendidik', 'm_pendidik.lembaga_id','m_lembaga.id')
             ->select(
                'm_provinsi.id',
                'm_provinsi.nama_provinsi', 
                'js.jml_santri',
                'ju.jml_ustadz',
                
                DB::raw('
                 COUNT(m_lembaga.id) as jml_lembaga,
                 '.$request->id.' as jenis_lembaga_id
                '
             ))
             ->when($request->asatidz_minimal_maksimal[0] != null && $request->asatidz_minimal_maksimal[1] != null, function ($query) use ($request) {
                $query->where('jml_ustadz','>=',$request->asatidz_minimal_maksimal[0])
               ->where('jml_ustadz','<=',$request->asatidz_minimal_maksimal[1]);
           })
           ->when($request->santri_minimal_maksimal[0] != null && $request->santri_minimal_maksimal[1] != null, function ($query) use ($request) {
            $query->where('jml_santri','>=',$request->santri_minimal_maksimal[0])
           ->where('jml_santri','<=',$request->santri_minimal_maksimal[1]);
        })
        ->when($request->jenjang_pp_id != null, function ($query) use ($request) {
            $query->whereIn('m_lembaga.jenjang_id',$request->jenjang_pp_id);
        })
            ->groupBy('m_provinsi.id')
            ->where('m_lembaga.jenis_lembaga_id','=', $request->id)
            ->when($request->potensi_ekonomi_id || $request->potensi_ekonomi_id != '' , function ($query) use ($request) {
                $query->whereIn('m_lembaga.potensi_ekonomi_id',$request->potensi_ekonomi_id);
           })
            ->orderBy('m_provinsi.id','ASC')
            ->get();
    }

      /**
     *   get total data recapitulation by type of institution
     *
     * @param Request [jenis_lembaga_id, santri_minimal_maksimal, ]
     * @return void
     */
    public function getJenisLembagaCountForAsatidz(Request $request)
    {
        $q = DB::select("SELECT 
        mp2.id,
        mp2.nama_provinsi,
        COUNT(DISTINCT(ml.id))  AS jml_lembaga,
        SUM(CASE WHEN mp.status  = 'PNS' THEN 1  ELSE 0 END) AS jml_ustadz_pns,
        COUNT(mp.id) - SUM(CASE WHEN mp.status  = 'PNS' THEN 1  ELSE 0 END) AS jml_ustadz_nonpns,
        SUM(CASE WHEN mp.sertifikasi  = 1 THEN 1 ELSE 0 END) AS jml_ustadz_tersertifikasi,
        COUNT(mp.id) - SUM(CASE WHEN mp.sertifikasi  = 1 THEN 1 ELSE 0 END) AS jml_ustadz_belumtersertifikasi,
        COUNT(mp.id)  AS jml_ustadz,
        ".$request->id." as jenis_lembaga_id
      FROM m_lembaga ml 
      LEFT JOIN m_pendidik mp 
          ON mp.lembaga_id = ml.id
      LEFT JOIN m_provinsi mp2 
          ON  mp2.id = ml.provinsi_id
      WHERE ml.jenis_lembaga_id = ".$request->id."
      GROUP BY mp2.id
      ORDER BY mp2.id ASC;
          ");

          $data = [];
          foreach ($q as $key => $value) {
              if($request->asatidz_minimal_maksimal[0] != null && $request->asatidz_minimal_maksimal[1] != null){
                if($value->jml_ustadz >= $request->asatidz_minimal_maksimal[0] AND $value->jml_ustadz <= $request->asatidz_minimal_maksimal[1] ){
                    $data[] = $q[$key];
                }
              }else{
                  $data[] = $q[$key];
              }
              
          }
          return $data;
          
          
     
        // $jmlUstadzUmur = $this->model->leftJoin('m_lembaga', 'm_lembaga.provinsi_id','m_provinsi.id')
        // ->leftJoin('m_pendidik', 'm_pendidik.lembaga_id','m_lembaga.id')
        // ->select('m_pendidik.nama_lengkap as pendidik_id', DB::raw('
        //     TIMESTAMPDIFF(YEAR, m_pendidik.tanggal_lahir, current_date) as age
        // '))
        // // ->whereNotNull('tanggal_lahir')
        // // ->where('age','<=',30)
        // ->groupBy('m_pendidik.id')->get()->toArray();
       
        // dd($jmlUstadzUmur);
        // $jmlUstadz = $this->model->leftJoin('m_lembaga', 'm_lembaga.provinsi_id','m_provinsi.id')
        // ->join('m_pendidik', 'm_pendidik.lembaga_id','m_lembaga.id')
        // ->select('m_provinsi.id as provinsi_id', DB::raw('
        //     COUNT(m_pendidik.id) as jml_ustadz
        // '))
        // ->where('m_lembaga.jenis_lembaga_id','=', $request->id)
        // ->when($request->id_kualifikasi || $request->id_kualifikasi != '' , function ($query) use ($request) {
        //    for ($i=0; $i < count($request->id_kualifikasi); $i++) { 
        //        if (strpos($request->id_kualifikasi[$i], '/') !== false) {
        //         $arr = explode('/', $request->id_kualifikasi[$i]);
        //         foreach ($arr as $arr_value) {
        //           $query->orWhere('m_pendidik.pendidikan_terakhir','LIKE','%'.$arr_value.'%');
        //         }

        //        } else {
        //           $query->orWhere('m_pendidik.pendidikan_terakhir','LIKE','%'.$request->id_kualifikasi[$i].'%');
   
        //        }
        //    }
        //     })
        // ->groupBy('m_provinsi.id');
        // // dd($jmlUstadz);

        // $jmlUstadzTersertifikasi = $this->model->leftJoin('m_lembaga', 'm_lembaga.provinsi_id','m_provinsi.id')
        // ->leftJoin('m_pendidik', 'm_pendidik.lembaga_id','m_lembaga.id')
        // ->select('m_provinsi.id as provinsi_id', DB::raw('
        //     COUNT(m_pendidik.id) as jml_ustadz_tersertifikasi
        // '))
        // ->where('m_pendidik.sertifikasi','=', 1)
        // ->where('m_lembaga.jenis_lembaga_id','=', $request->id)
        // ->groupBy('m_provinsi.id');

        // $jmlUstadzBelumTersertifikasi = $this->model->leftJoin('m_lembaga', 'm_lembaga.provinsi_id','m_provinsi.id')
        // ->leftJoin('m_pendidik', 'm_pendidik.lembaga_id','m_lembaga.id')
        // ->select('m_provinsi.id as provinsi_id', DB::raw('
        //     COUNT(m_pendidik.id) as jml_ustadz_belumtersertifikasi
        // '))
        // ->where('m_pendidik.sertifikasi','!=', 1)
        // ->where('m_lembaga.jenis_lembaga_id','=', $request->id)
        // ->groupBy('m_provinsi.id');

        // $jmlUstadzNonPns = $this->model->leftJoin('m_lembaga', 'm_lembaga.provinsi_id','m_provinsi.id')
        // ->leftJoin('m_pendidik', 'm_pendidik.lembaga_id','m_lembaga.id')
        // ->select('m_provinsi.id as provinsi_id', DB::raw('
        //     COUNT(m_pendidik.id) as jml_ustadz_nonpns
        // '))
        // ->where('m_pendidik.status','LIKE','%Non%')
        // ->where('m_lembaga.jenis_lembaga_id','=', $request->id)
        // ->groupBy('m_provinsi.id');
        // $jmlUstadzPns = $this->model->leftJoin('m_lembaga', 'm_lembaga.provinsi_id','m_provinsi.id')
        // ->leftJoin('m_pendidik', 'm_pendidik.lembaga_id','m_lembaga.id')
        // ->select('m_provinsi.id as provinsi_id', DB::raw('
        //     COUNT(m_pendidik.id) as jml_ustadz_pns
        // '))
        // ->where('m_pendidik.status','=','PNS')
        // ->where('m_lembaga.jenis_lembaga_id','=', $request->id)
        // ->groupBy('m_provinsi.id');

        // return $this->model->leftJoin('m_lembaga', 'm_lembaga.provinsi_id','m_provinsi.id')
        //     ->leftJoin('m_kabupaten', 'm_kabupaten.provinsi_id','m_provinsi.id')
        //     ->leftJoinSub($jmlUstadz, 'ju', function ($q){
        //         $q->on('m_provinsi.id', 'ju.provinsi_id');
        //     })
        //     ->leftJoinSub($jmlUstadzTersertifikasi, 'ju_tersertifikasi', function ($q){
        //         $q->on('m_provinsi.id', 'ju_tersertifikasi.provinsi_id');
        //     })
        //     ->leftJoinSub($jmlUstadzBelumTersertifikasi, 'ju_belumtersertifikasi', function ($q){
        //         $q->on('m_provinsi.id', 'ju_belumtersertifikasi.provinsi_id');
        //     })
        //     ->leftJoinSub($jmlUstadzNonPns, 'ju_nonpns', function ($q){
        //         $q->on('m_provinsi.id', 'ju_nonpns.provinsi_id');
        //     })
        //     ->leftJoinSub($jmlUstadzPns, 'ju_pns', function ($q){
        //         $q->on('m_provinsi.id', 'ju_pns.provinsi_id');
        //     })
        //      ->select(
        //         'm_provinsi.id',
        //         'm_provinsi.nama_provinsi', 
        //         'ju.jml_ustadz',
        //         'ju_tersertifikasi.jml_ustadz_tersertifikasi',
        //         'ju_belumtersertifikasi.jml_ustadz_belumtersertifikasi',
        //         'ju_nonpns.jml_ustadz_nonpns',
        //         'ju_pns.jml_ustadz_pns',
        //         DB::raw('
        //          COUNT(m_lembaga.id) as jml_lembaga,
        //          '.$request->id.' as jenis_lembaga_id
        //         '
        //        ))
        //      ->when($request->asatidz_minimal_maksimal[0] != null && $request->asatidz_minimal_maksimal[1] != null, function ($query) use ($request) {
        //          $query->where('jml_ustadz','>=',$request->asatidz_minimal_maksimal[0])
        //         ->where('jml_ustadz','<=',$request->asatidz_minimal_maksimal[1]);
        //     })
        //     ->when($request->provinsi_id || $request->provinsi_id != '' , function ($query) use ($request) {
        //         $query->whereIn('m_provinsi.id',$request->provinsi_id);
        //     })
        //     ->when($request->kabupaten_id || $request->kabupaten_id != '' , function ($query) use ($request) {
        //         $query->whereIn('m_kabupaten.id',$request->kabupaten_id);
        //     })
        //     ->groupBy('m_provinsi.id')
        //     ->where('m_lembaga.jenis_lembaga_id','=', $request->id)
        //     ->orderBy('m_provinsi.id','ASC')
        //     ->get();
     }
  
}