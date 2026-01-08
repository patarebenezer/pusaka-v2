<?php

namespace App\Http\Controllers\Direktorat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\{
    ProvinsiRepository,
    KabupatenRepository,
    SiswaRepository,
    JenisLembagaRepository,
    LembagaRepository,
    PendidikRepository,
    RiwayatPendidikanRepository
};
use DataTables;
use DB;
use GrahamCampbell\ResultType\Success;
use Carbon\Carbon; 

class AsatidzController extends Controller
{
    public function __construct(
        ProvinsiRepository $provinsi,
        KabupatenRepository $kabupaten,
        SiswaRepository $siswa,
        JenisLembagaRepository $jenis_lembaga,
        LembagaRepository $lembaga,
        PendidikRepository $pendidik,
        RiwayatPendidikanRepository $riwayat_pendidik
    ) {
        $this->provinsi = $provinsi;
        $this->kabupaten = $kabupaten;
        $this->siswa = $siswa;
        $this->jenis_lembaga = $jenis_lembaga;
        $this->lembaga = $lembaga;
        $this->pendidik = $pendidik;
        $this->riwayat_pendidik = $riwayat_pendidik;
        $this->client =  new \GuzzleHttp\Client();
    }

    /**
     * for showing checkbox kabupaten in asatidz page
     *
     * @param Request $request
     * @return mixed
     */
    public function kabupaten_by_prov(Request $request )
    {
        if ($request->id_provinsi == null) {
            $data_kabupaten_inti = $this->kabupaten->selectByProv([]);
        }else{
            $data_kabupaten_inti = $this->kabupaten->selectByProv($request->id_provinsi);
            $data_kabupaten_limit = $this->kabupaten->selectByProvLimit($request->id_provinsi);
            
        }
        $data_kabupaten_front = $this->kabupaten->limit(5);
        $data_kabupaten_all = $this->kabupaten->all();
        
        if (count($data_kabupaten_inti) > 0) {
            $tag_limit = '<div class="row  p-2 '.$request->nama_lembaga.'kabupaten_group">';
            foreach ($data_kabupaten_limit as $key => $value) {
                $tag_limit .= '<div class="ml-4 col-1 d-inline ">';
                    $tag_limit .= '<input name="kabupaten" class="form-control '.$request->nama_lembaga.'kabupaten" value='.$value->id.' type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">';
                $tag_limit .= '</div>';
                $tag_limit .= '<div class="col-9 pb-5 ml-2 d-inline " style="margin-top: -10px;">';
                    $tag_limit .= '<span style="border-radius: 5px;" class=" border p-0">';
                        $tag_limit .= '<label for="" class="ml-3">'.$value->nama_kabupaten.'</label>';
                    $tag_limit .= '</span>';
                $tag_limit .= '</div>';
            }
                $tag_limit .= '</div>';
               
                
                $tag_inti = '<div class="row w-100  p-2 '.$request->nama_lembaga.'kabupaten_group">';
                foreach ($data_kabupaten_inti as $key => $value) {
                    $tag_inti .= '<div class="ml-4 col-1 d-inline ">';
                        $tag_inti .= '<input name="kabupaten" class="form-control '.$request->nama_lembaga.'kabupaten-all-box" value='.$value->id.' type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">';
                    $tag_inti .= '</div>';
                    $tag_inti .= '<div class="col-9 pb-5 ml-2 d-inline " style="margin-top: -10px;">';
                        $tag_inti .= '<span style="border-radius: 5px;" class=" border p-0">';
                            $tag_inti .= '<label for="" class="ml-3">'.$value->nama_kabupaten.'</label>';
                        $tag_inti .= '</span>';
                    $tag_inti .= '</div>';
                }
                    $tag_inti .= '</div>';
                      
           

                $response['count'] = count($data_kabupaten_inti); 
                $response['success'] = true; 
                $response['msg'] = 'success'; 
                $response['data'] = [$tag_limit,$tag_inti]; 

        }else{
            $tagg = '<div class="row  p-2  '.$request->nama_lembaga.'kabupaten_group">';
            foreach ($data_kabupaten_front as $key => $value) {
                $tagg .= '<div class="ml-4 col-1 d-inline ">';
                    $tagg .= '<input name="kabupaten" class="form-control '.$request->nama_lembaga.'kabupaten" value='.$value->id.' type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">';
                $tagg .= '</div>';
                $tagg .= '<div class="col-9  pb-5 ml-2 d-inline " style="margin-top: -10px;">';
                    $tagg .= '<span style="border-radius: 5px;" class=" border p-0">';
                        $tagg .= '<label for="" class="ml-3">'.$value->nama_kabupaten.'</label>';
                    $tagg .= '</span>';
                $tagg .= '</div>';
            }
            $tagg .= '</div>';

            $tagg_all = '<div class="row w-100  p-2  '.$request->nama_lembaga.'kabupaten_group">';
            foreach ($data_kabupaten_all as $key => $value) {
                $tagg_all .= '<div class="ml-4 col-1 d-inline ">';
                    $tagg_all .= '<input name="kabupaten" class="form-control '.$request->nama_lembaga.'kabupaten-all-box" value='.$value->id.' type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">';
                $tagg_all .= '</div>';
                $tagg_all .= '<div class="col-9  pb-5 ml-2 d-inline " style="margin-top: -10px;">';
                    $tagg_all .= '<span style="border-radius: 5px;" class=" border p-0">';
                        $tagg_all .= '<label for="" class="ml-3">'.$value->nama_kabupaten.'</label>';
                    $tagg_all .= '</span>';
                $tagg_all .= '</div>';
            }
            $tagg_all .= '</div>';

            $response['count'] = count($data_kabupaten_all); 
            $response['success'] = true; 
            $response['msg'] = 'success'; 
            $response['data'] = [$tagg,$tagg_all]; 
        }
    return response()->json($response);
    }

    /**
     * search provinsi
     *
     * @param Request $request
     * @return mixed
     */
    public function search_provinsi(Request $request)
    {
      
            $data_prov = $this->provinsi->search($request->search);
            if ($data_prov != null) {
                $tag = '<div class="'.$request->nama_lembaga.'provinsi-all w-100">';
                foreach ($data_prov as $key => $value) {
                $tag .='<div class="row  p-1 mb-1 ">';
                    $tag .='<div class="ml-5 col-1 my-auto  "><input name="" class="form-control '.$request->nama_lembaga.'provinsi-all-box" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">';
                    $tag .='</div>';
                    $tag .='<div class="col-9 ml-2">';
                        $tag .='<span style="border-radius: 5px;" class="border p-0">';
                            $tag .='<label for="" class="ml-2 my-1">'.$value->nama_provinsi.'</label>';
                        $tag .='</span>';
                    $tag .='</div>';
                $tag .='</div>';
                }
                $tag .= '</div>';
                $response['count'] = count($data_prov); 
                $response['success'] = true; 
                $response['msg'] = 'success'; 
                $response['data'] = $tag; 
            }
        if (count($data_prov) == 0) {
            $response['data'] = '<h1 class="'.$request->nama_lembaga.'provinsi-all">Data tidak ditemukan</h1>'; 
        }
        return response()->json($response);
    }
    /**
     * search kabupaten
     *
     * @param Request $request
     * @return mixed
     */
    public function search_kabupaten(Request $request)
    {
        if ($request->id_prov_arr == null) {
            $data_kab = $this->kabupaten->search($request->search, []);
        }else{
            $data_kab = $this->kabupaten->search($request->search, $request->id_prov_arr);
            
        }
            if ($data_kab != null) {
                $tag = '<div class="'.$request->nama_lembaga.'kabupaten-all w-100">';
                foreach ($data_kab as $key => $value) {
                $tag .='<div class="row  p-1 mb-1 ">';
                    $tag .='<div class="ml-5 col-1 my-auto  "><input name="" class="form-control '.$request->nama_lembaga.'kabupaten-all-box" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">';
                    $tag .='</div>';
                    $tag .='<div class="col-9 ml-2">';
                        $tag .='<span style="border-radius: 5px;" class="border p-0">';
                            $tag .='<label for="" class="ml-2 my-1">'.$value->nama_kabupaten.'</label>';
                        $tag .='</span>';
                    $tag .='</div>';
                $tag .='</div>';
                }
                $tag .= '</div>';
                $response['count'] = count($data_kab); 
                $response['success'] = true; 
                $response['msg'] = 'success'; 
                $response['data'] = $tag; 
            }
        if (count($data_kab) == 0) {
            $response['data'] = '<h1 class="'.$request->nama_lembaga.'kabupaten-all">Data tidak ditemukan</h1>'; 
        }
        return response()->json($response);
    }

    /**
     * count for  Asatidz
     *
     * @return mixed
     */
    public function asatidz_index()
    {
        $data_jenis_lembaga =  $this->jenis_lembaga->all();

        foreach ($data_jenis_lembaga as $key => $value) {
            switch ($value['jenis_lembaga']) {
                case 'PP':
                    $data_asatidz[] = [
                        'icon' => 'asset_direktorat/icons/pesantren.png',
                        'nama_lembaga' => 'Pesantren',
                        'nama_lengkap_lembaga' => 'Pesantren',
                        'jumlah' => $this->pendidik->countUstadzByLembaga($value['id'])[0]['jml_pendidik'],
                        'id' => $value['id']
                    ];
                    break;
                case 'PDF':
                    $data_asatidz[] = [
                        'icon' => 'asset_direktorat/icons/pdf.png',
                        'nama_lembaga' => $value['jenis_lembaga'],
                        'nama_lengkap_lembaga' => 'Pendidikan Diniyah Formal',
                        'jumlah' => $this->pendidik->countUstadzByLembaga($value['id'])[0]['jml_pendidik'],
                        'id' => $value['id']
                    ];
                    break;
                case 'SPM':
                    $data_asatidz[] = [
                        'icon' => 'asset_direktorat/icons/spm.png',
                        'nama_lembaga' => $value['jenis_lembaga'],
                        'nama_lengkap_lembaga' => 'Satuan Pendidikan Muadalah',
                        'jumlah' => $this->pendidik->countUstadzByLembaga($value['id'])[0]['jml_pendidik'],
                        'id' => $value['id']
                    ];
                    break;
                case "Ma'had Aly":
                    $data_asatidz[] = [
                        'icon' => 'asset_direktorat/icons/mahadaly.png',
                        'nama_lembaga' => 'Mahadaly',
                        'nama_lengkap_lembaga' => "Ma'had Aly",
                        'jumlah' => $this->pendidik->countUstadzByLembaga($value['id'])[0]['jml_pendidik'],
                        'id' => $value['id']
                    ];
                    break;
                case "LPQ":
                    $data_asatidz[] = [
                        'icon' => 'asset_direktorat/icons/tpq.png',
                        'nama_lembaga' => $value['jenis_lembaga'],
                        'nama_lengkap_lembaga' => "Lembaga Pendidikan Al Qur'an",
                        'jumlah' => $this->pendidik->countUstadzByLembaga($value['id'])[0]['jml_pendidik'],
                        'id' => $value['id']
                    ];
                    break;
                case "MDT":
                    $data_asatidz[] = [
                        'icon' => 'asset_direktorat/icons/mdt.png',
                        'nama_lembaga' => $value['jenis_lembaga'],
                        'nama_lengkap_lembaga' => 'Madarasah Diniyah Takmiliyah',
                        'jumlah' => $this->pendidik->countUstadzByLembaga($value['id'])[0]['jml_pendidik'],
                        'id' => $value['id']
                    ];
                    break;
                case "PKPPS":
                    $data_asatidz[] = [
                        'icon' => 'asset_direktorat/icons/kesetaraan.png',
                        'nama_lembaga' => $value['jenis_lembaga'],
                        'nama_lengkap_lembaga' => 'Kesetaraan',
                        'jumlah' => $this->pendidik->countUstadzByLembaga($value['id'])[0]['jml_pendidik'],
                        'id' => $value['id']
                    ];
                    break;

                default:
                    break;
            }
        }
    
      $data_provinsi = $this->provinsi->limit(6);
      $data_provinsi_search = $this->provinsi->all();


    //   $arr = [
    //     'SD/SMP/SMA',
    //     'S1',
    //     'S2',
    //     'S3',
    //     'S3',
    //     'Tidak Memiliki Pendidikan Formal'
    //   ];
    //   foreach ($arr as $key => $value) {
    //       if (strpos($value, '/') !== false) {
    //          dd($value);
    //     } else {

    //     }
    //   }
    //   dd($arr);
        return view('direktorat.asatidz.asatidz',compact('data_asatidz','data_provinsi','data_provinsi_search'));
    }
    /**
     * datatable in by jenis_lembaga
     *
     * @param Request $request
     * @return mixed
     */

    public function data_index(Request $request)
    {
        if ($request->ajax()) {
            $data = $this->provinsi->getJenisLembagaCountForAsatidz($request);
            // dd($data);
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('nama_provinsi', function ($data) {
                    $text = "<a href=" . route("direktorat.asatidz.daftar_sebaran", [$data->id, $data->jenis_lembaga_id]) . ">" . $data->nama_provinsi . "</a>";
                    return $text;
                })
                ->addColumn('jml_lembaga', function ($data) {
                    return $data->jml_lembaga != null ? _ribuanFormat($data->jml_lembaga) : 0;
                })
                ->addColumn('jml_ustadz_pns', function ($data) {
                    return $data->jml_ustadz_pns != null ? _ribuanFormat($data->jml_ustadz_pns) : 0;
                })
                ->addColumn('jml_ustadz_nonpns', function ($data) {
                    return $data->jml_ustadz_nonpns != null ? _ribuanFormat($data->jml_ustadz_nonpns) : 0;
                })
                ->addColumn('jml_ustadz_tersertifikasi', function ($data) {
                    return $data->jml_ustadz_tersertifikasi != null ? _ribuanFormat($data->jml_ustadz_tersertifikasi) : 0;
                })
                ->addColumn('jml_ustadz_belumtersertifikasi', function ($data) {
                    return $data->jml_ustadz_belumtersertifikasi  != null ? _ribuanFormat($data->jml_ustadz_belumtersertifikasi) : 0;
                })
                ->addColumn('jml_ustadz', function ($data) {
                    return $data->jml_ustadz != null ? _ribuanFormat($data->jml_ustadz) : 0;
                })
                ->rawColumns(['nama_provinsi', 'jml_lembaga', 'jml_ustadz_pns', 'jml_ustadz_nonpns','jml_ustadz_terverifikasi','jml_ustadz_belumterverifikasi','jml_ustadz'])
                ->make(true);
        }
    }

      /**
     * detail sebaran by provincies and jenis_lembaga
     *
     * @param integer $id_prov
     * @param integer $id_jenis_lembaga
     * @return mixed
     */
    public function daftar_sebaran($id_prov, $id_jenis_lembaga)
    {
      $nama_jenis_lembaga =  $this->jenis_lembaga->getById($id_jenis_lembaga)->jenis_lembaga;
        switch ($nama_jenis_lembaga) {
            case 'PP':
                $lembaga = 'Pesantren';
                break;
            case 'PDF':
                $lembaga = 'Pendidikan Diniyah Formal';
                break;
            case 'SPM':
                $lembaga = 'Satuan Pendidikan Muadalah';
                break;
            case 'MDT':
                $lembaga = 'Madrasah Diniyah Takmiliyah';
                break;
            case "LPQ";
                $lembaga = "Lembaga Pendidikan Al'quran";
                break;
            case "PKPPS";
                $lembaga = "Kesetaraan";
                break;
            default:
                $lembaga = "Ma'had Aly";
                break;
        }
        $data = "$id_prov-$id_jenis_lembaga";
        return view('direktorat.asatidz.daftar_sebaran', compact('data','lembaga'));
    }


    /**
     * datatable detail sebaran by provinsi and jenis_lembaga
     *
     * @param string $data
     * @return mixed
     */
    public function daftar_sebaran_data_index(Request $request, $data)
    {
        $arr = explode('-', $data);
        if ($request->ajax()) {
            $data = $this->kabupaten->daftarAsatidzByIdProv($arr[0], $arr[1]);
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('nama_kabupaten', function ($data) {
                    $text = "<a href=". route("direktorat.daftar_asatidz_view", ['id_kabupaten' => $data->id,'id_jenis_lembaga' => $data->jenis_lembaga_id]) .">" . $data->nama_kabupaten . "</a>";
                    return $text;
                })
                ->addColumn('jml_lembaga', function ($data) {
                    return $data->jml_lembaga != null ? _ribuanFormat($data->jml_lembaga) : 0;
                })
                ->addColumn('jml_ustadz_tersertifikasi', function ($data) {
                    return $data->jml_ustadz_tersertifikasi != null ? _ribuanFormat($data->jml_ustadz_tersertifikasi) : 0;
                })
                ->addColumn('jml_ustadz_belumtersertifikasi', function ($data) {
                    return $data->jml_ustadz_belumtersertifikasi != null  ? _ribuanFormat($data->jml_ustadz_belumtersertifikasi) : 0;
                })
                ->addColumn('jml_ustadz', function ($data) {
                    return $data->jml_ustadz ? _ribuanFormat($data->jml_ustadz) : 0;
                })
                ->rawColumns(['nama_kabupaten', 'jml_lembaga','jml_ustadz_tersertifikasi','jml_ustadz_belumtersertifikasi','jml_ustadz'])
                ->make(true);
        }
    }

    /**
     * for viewing index in asatidz by prov and kab
     *
     * @param integer $id_kabupaten
     * @param integer $id_jenis_lembaga
     * @return mixed
     */
    public function daftar_asatidz_view($id_kabupaten, $id_jenis_lembaga)
    {
        $kabupaten = $this->kabupaten->getById($id_kabupaten);
        $provinsi = $this->provinsi->getById($kabupaten->provinsi_id);
        $data  = [
            'id_kabupaten' => $kabupaten->id,
            'kabupaten' => $kabupaten->nama_kabupaten,
            'id_provinsi' => $provinsi->id,
            'provinsi' => $provinsi->nama_provinsi
        ];
        $nama_jenis_lembaga = $this->jenis_lembaga->getById($id_jenis_lembaga)->jenis_lembaga;
        switch ($nama_jenis_lembaga) {
            case 'PP':
               $data['lembaga'] = 'Pesantren';
               $data['id_lembaga'] = $id_jenis_lembaga;
                break;
            case 'PDF':
               $data['lembaga'] = 'Pendidikan Diniyah Formal';
               $data['id_lembaga'] = $id_jenis_lembaga;              
               break;
            case 'SPM':
               $data['lembaga'] = 'Satuan Pendidikan Muadalah';
               $data['id_lembaga'] = $id_jenis_lembaga;              
               break;
            case 'MDT':
               $data['lembaga'] = 'Madrasah Diniyah Takmiliyah';
               $data['id_lembaga'] = $id_jenis_lembaga;              
               break;
            case "LPQ";
               $data['lembaga'] = "Lembaga Pendidikan Al'quran";
               $data['id_lembaga'] = $id_jenis_lembaga;              
               break;
            case "PKPPS";
               $data['lembaga'] = "Kesetaraan";
               $data['id_lembaga'] = $id_jenis_lembaga;              
               break;
            default:
               $data['lembaga'] = "Ma'had Aly";
               $data['id_lembaga'] = $id_jenis_lembaga;              
               break;
        }
        $data_params = $data['id_lembaga']."-".$data['id_provinsi']."-".$data['id_kabupaten'];
        return view('direktorat.asatidz.daftar_asatidz', compact('data','data_params'));
    }


     /**
     *  datatable  all asatidz by prov and kab and jenis_lembaga
     * @param string $data
     * @param object $request
     * @return mixed
     */
    public function daftar_asatidz_data_index(Request $request, $data)
    {
        $arr = explode('-', $data);
        if ($request->ajax()) {
            $data = $this->pendidik->daftarPendidikByJenisLembagaByProvByKabko($arr[0],$arr[1],$arr[2],$request->sertifikasi);
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('nama_lengkap', function ($data) {
                    if ($data->sertifikasi == 1) {
                        # code...
                        $text =  "<div class='row'> <div class='col-3'> <img src=".asset('asset_direktorat/img/profile.png') ." alt='' srcset=''> </div> <div class='col-6 py-auto px-0'> <a href='#profileAsatidz' id='profileUstadz' data-profile-pendidik=".$data->ustadz_profil_id." data-target='#profileAsatidz' data-toggle='modal' class='text-decoration-none'>".$data->nama_lengkap."</a> </div><div class='col-3'> <img src=". asset('asset_direktorat/img/signed.png') . "  alt='' srcset=''> </div></div> ";
                    }else{
                        $text =  "<div class='row'> <div class='col-3'> <img src=".asset('asset_direktorat/img/profile.png') ." alt='' srcset=''> </div> <div class='col-6 py-auto px-0'> <a href='#profileAsatidz' id='profileUstadz' data-profile-pendidik=".$data->ustadz_profil_id." data-target='#profileAsatidz' data-toggle='modal' class='text-decoration-none'>".$data->nama_lengkap."</a> </div></div> ";

                    }
                    return $text;
                })
                ->addColumn('tempat_tanggal_lahir', function ($data) {
                    if ($data->tanggal_lahir != null) {
                        return $data->tempat_lahir.' '.Carbon::parse($data->tanggal_lahir)->isoFormat('D MMMM Y');
                    }else{
                        return $data->tempat_lahir;

                    }
                })
                ->addColumn('nama_lembaga', function ($data) {
                    return $data->nama_lembaga;
                })
                ->addColumn('kualifikasi', function ($data) {
                    return $data->kualifikasi;
                })
                ->addColumn('umur', function ($data) {
                    return $data->umur;
                })
                ->addColumn('jenis_kelamin', function ($data) {
                    return $data->jenis_kelamin;
                })
                ->addColumn('alamat', function ($data) {
                    return $data->alamat;
                })
                ->rawColumns(['nama_lengkap', 'tempat_tanggal_lahir','nama_lembaga', 'kualifikasi', 'umur', 'jenis_kelamin','alamat'])
                ->make(true);
        }

    }

    /**
     * for getting data by profil_id and showing in modal
     *
     * @param Request $request
     * @return mixed
     */
    public function asatidz_profile(Request $request)
    {
      $data_pendidik =  $this->pendidik->getByProfileId($request->ustadz_profile_id);
      $data_pendidik['no_hp'] = $data_pendidik['no_hp'] == null ? '-': $data_pendidik['no_hp'];
      $data_pendidik['status'] = $data_pendidik['status'] == null ? '-': $data_pendidik['status'];
      $data_pendidik['nama_lembaga'] = $data_pendidik['nama_lembaga'] == null ? '-': $data_pendidik['nama_lembaga'];
      $data_pendidik['sertifikasi'] = $data_pendidik['sertifikasi'] == 1 ? 'Sudah Tersertifikasi <img src='.asset("asset_direktorat/img/signed.png").' alt="" srcset="">' : 'Belum Tersertifikasi';
      return response()->json($data_pendidik);
    }

    /**
     * id ustadz profil id
     *
     * @param integer $ustadz_profil_id
     * @return mixed
     */
    public function asatidz_profile_detail($ustadz_profil_id)
    {
        $data_pendidik =  $this->pendidik->getByProfileId($ustadz_profil_id);
        $data_riwayat  = $this->riwayat_pendidik->getByPendidikId($data_pendidik->id);
        return view('direktorat.asatidz.profile_asatidz',compact('data_pendidik','data_riwayat'));
    }
}
