<?php

namespace App\Repositories;

use App\Models\Kabupaten;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KabupatenRepository extends BaseRepository
{
    /**
     * @param Kabupaten $model
     */
    public function __construct(Kabupaten $model)
    {
        parent::__construct($model);
    }

    /**
     * @param array|null $attributes
     * @return mixed
    */
    public function all($attributes = [])
    {
        return $this->model
        ->when(isset($attributes['provinsi_id']), function ($query) use ($attributes) {
            $query->where('provinsi_id', $attributes['provinsi_id']);
        })
        ->get();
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
     * get kabupaten in limit
     *
     * @param number $number
     * @return mixed
     */
    public function limit($number)
    {
        return $this->model->limit(5)->get();
    }
    /**
    *
    * @return mixed
    */
    public function getToSelect($provId)
    {
        return $this->model->where('provinsi_id',$provId)->get(["nama_kabupaten","id"]);
    }
    /**
     * get kabupaten by provinsi
     *
     * @param array $provId
     * @return mixed
     */
    public function selectByProv($provId)
    {
        return  $this->model->whereIn('provinsi_id',$provId)->get();
    }
     /**
     * get kabupaten by provinsi and limit
     *
     * @param array $provId
     * @return mixed
     */
    public function selectByProvLimit($provId)
    {
        return $this->model->whereIn('provinsi_id',$provId)->limit(6)->get();
    }

    /**
    * get by id
    * @param Integer $id
    * @return mixed
    */
    public function getById($id)
    {
        return $this->model->where('id',$id)->first();
    }

    /**
     * search kabupaten by id prov arr 
     *
     * @param string|null $search
     * @param array|null $prov_arr
     * @return mixed
     */
    public function search($search,$prov_arr)
    {
        if (count($prov_arr) === 0) {
            # code...
            return  $this->model->where('nama_kabupaten','like',"%".$search."%")->get();

        }else{

            return  $this->model->whereIn('provinsi_id',$prov_arr)->where('nama_kabupaten','like',"%".$search."%")->get();
        }
    }

    /**
     * get data lembaga by jenis lembaga dan prov
     *
     * @param Integer $id_prov
     * @param Integer $id_jenis_lembaga
     * @return mixed
     */
    public function daftarSebaranByIdProv($id_prov,$id_jenis_lembaga)
    {

        $jmlSantri = $this->model->leftJoin('m_lembaga', 'm_lembaga.kabupaten_id','m_kabupaten.id')
        ->leftJoin('m_siswa', 'm_siswa.lembaga_id','m_lembaga.id')
        ->select('m_kabupaten.id as kabupaten_id', DB::raw('
            COUNT(m_siswa.id) as jml_santri
        '))
        ->where('m_kabupaten.provinsi_id','=', $id_prov)
        ->where('m_lembaga.jenis_lembaga_id','=', $id_jenis_lembaga)
        ->groupBy('m_kabupaten.id');

        $jmlUstadz = $this->model->leftJoin('m_lembaga', 'm_lembaga.kabupaten_id','m_kabupaten.id')
        ->leftJoin('m_pendidik', 'm_pendidik.lembaga_id','m_lembaga.id')
        ->select('m_kabupaten.id as kabupaten_id', DB::raw('
            COUNT(m_pendidik.id) as jml_ustadz
        '))
        ->where('m_kabupaten.provinsi_id','=', $id_prov)
        ->where('m_lembaga.jenis_lembaga_id','=', $id_jenis_lembaga)
        ->groupBy('m_kabupaten.id');
          
        return $this->model->leftJoin('m_lembaga', 'm_lembaga.kabupaten_id','m_kabupaten.id')
            ->leftJoinSub($jmlSantri, 'js', function ($q){
                $q->on('m_kabupaten.id', 'js.kabupaten_id');
            })
            ->leftJoinSub($jmlUstadz, 'ju', function ($q){
                $q->on('m_kabupaten.id', 'ju.kabupaten_id');
            })
             ->select(
                'm_kabupaten.id',
                'm_kabupaten.nama_kabupaten', 
                'js.jml_santri',
                'ju.jml_ustadz',
                DB::raw('
                 COUNT(m_lembaga.id) as jml_lembaga,
                 '.$id_jenis_lembaga.' as jenis_lembaga_id

                '
                ))
            ->groupBy('m_kabupaten.id')
            ->where('m_kabupaten.provinsi_id','=', $id_prov)
            ->where('m_lembaga.jenis_lembaga_id','=', $id_jenis_lembaga)
            ->orderBy('m_kabupaten.id','ASC')
            ->get();
    }

    public function daftarAsatidzByIdProv($id_prov,$id_jenis_lembaga)
    {
        $jmlUstadz = $this->model->leftJoin('m_lembaga', 'm_lembaga.kabupaten_id','m_kabupaten.id')
        ->leftJoin('m_pendidik', 'm_pendidik.lembaga_id','m_lembaga.id')
        ->select('m_kabupaten.id as kabupaten_id', DB::raw('
            COUNT(m_pendidik.id) as jml_ustadz
        '))
        ->where('m_lembaga.jenis_lembaga_id','=', $id_jenis_lembaga)
        ->groupBy('m_kabupaten.id');

        $jmlUstadzTersertifikasi = $this->model->leftJoin('m_lembaga', 'm_lembaga.kabupaten_id','m_kabupaten.id')
        ->leftJoin('m_provinsi', 'm_provinsi.id','m_kabupaten.provinsi_id')
        ->leftJoin('m_pendidik', 'm_pendidik.lembaga_id','m_lembaga.id')
        ->select('m_kabupaten.id as kabupaten_id', DB::raw('
            COUNT(m_pendidik.id) as jml_ustadz_tersertifikasi
        '))
        ->where('m_lembaga.jenis_lembaga_id','=', $id_jenis_lembaga)
        ->where('m_pendidik.sertifikasi','1') 
        ->groupBy('m_kabupaten.id');


        $jmlUstadzBelumTersertifikasi = $this->model->leftJoin('m_lembaga', 'm_lembaga.kabupaten_id','m_kabupaten.id')
        ->leftJoin('m_pendidik', 'm_pendidik.lembaga_id','m_lembaga.id')
        ->select('m_kabupaten.id as kabupaten_id', DB::raw('
            COUNT(m_pendidik.id) as jml_ustadz_belumtersertifikasi
        '))
        ->where('m_pendidik.sertifikasi','!=', 1)
        ->where('m_lembaga.jenis_lembaga_id','=', $id_jenis_lembaga)
        ->groupBy('m_kabupaten.id');

      

        return $this->model->leftJoin('m_lembaga', 'm_lembaga.kabupaten_id','m_kabupaten.id')
            // ->leftJoin('m_provinsi', 'm_provinsi.id','m_kabupaten.provinsi_id')
            ->leftJoinSub($jmlUstadz, 'ju', function ($q){
                $q->on('m_kabupaten.id', 'ju.kabupaten_id');
            })
            ->leftJoinSub($jmlUstadzTersertifikasi, 'ju_tersertifikasi', function ($q){
                $q->on('m_kabupaten.id', 'ju_tersertifikasi.kabupaten_id');
            })
            ->leftJoinSub($jmlUstadzBelumTersertifikasi, 'ju_belumtersertifikasi', function ($q){
                $q->on('m_kabupaten.id', 'ju_belumtersertifikasi.kabupaten_id');
            })
          
             ->select(
                'm_kabupaten.id',
                'm_kabupaten.nama_kabupaten', 
                'ju.jml_ustadz',
                'ju_tersertifikasi.jml_ustadz_tersertifikasi',
                'ju_belumtersertifikasi.jml_ustadz_belumtersertifikasi',
                DB::raw('
                 COUNT(m_lembaga.id) as jml_lembaga,
                 '.$id_jenis_lembaga.' as jenis_lembaga_id
                '
               ))
            
            ->groupBy('m_kabupaten.id')
            ->where('m_lembaga.jenis_lembaga_id','=', $id_jenis_lembaga)
            ->where('m_kabupaten.provinsi_id','=', $id_prov)
            ->orderBy('m_kabupaten.id','ASC')
            ->get();
        # code...
    }

    /**
     *  calculate distance
     * @param Request $request
     * @return mixed
    */
    public function terdekat(Request $request)
    {
        $longitude = $request->longitude;
        $latitude  = $request->latitude;
        $isLanLon  = $request->has('latitude') && $latitude != "" && $request->has('longitude') && $longitude != "";

        return $this->model
            ->when($isLanLon, function ($query) {
                $query->whereRaw("
                    longitude BETWEEN (SELECT MIN(longitude)) AND (SELECT MAX(longitude)) AND 
                    latitude BETWEEN (SELECT MIN(latitude)) AND (SELECT MAX(latitude))
                ");
            })
            ->select(
                'm_kabupaten.*'
            )
            ->when($isLanLon, function ($query) use ($longitude, $latitude) {
                $query->orderBy(DB::raw("POW(longitude -($longitude), 2) + POW((latitude -($latitude)), 2)"));
            })
            ->limit(1)
            ->first();
    }
}