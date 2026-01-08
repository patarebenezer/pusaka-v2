<?php

namespace App\Http\Controllers\Direktorat;

use App\Http\Controllers\Controller;
use App\Http\Requests\JenisLembagaRequest;
use App\Models\JenisLembaga;
use App\Models\Lembaga;
use Illuminate\Http\Request;
use App\Repositories\{
    ProvinsiRepository,
    KabupatenRepository,
    SiswaRepository,
    PendidikRepository,
    JenisLembagaRepository,
    LembagaRepository,
    PotensiEkonomiRepository,
    RiwayatPendidikanRepository,
    JenjangRepository
};
use DataTables;
use DB;
use PDF;
use Carbon\Carbon; 


class KelembagaanController extends Controller
{

    public function __construct(
        ProvinsiRepository $provinsi,
        KabupatenRepository $kabupaten,
        SiswaRepository $siswa,
        PendidikRepository $pendidik,
        JenisLembagaRepository $jenis_lembaga,
        LembagaRepository $lembaga,
        PotensiEkonomiRepository $potensi_ekonomi,
        RiwayatPendidikanRepository $riwayat_pendidikan,
        JenjangRepository $jenjang
    ) {
        $this->provinsi = $provinsi;
        $this->kabupaten = $kabupaten;
        $this->siswa = $siswa;
        $this->pendidik = $pendidik;
        $this->jenis_lembaga = $jenis_lembaga;
        $this->lembaga = $lembaga;
        $this->potensi_ekonomi = $potensi_ekonomi;
        $this->riwayat_pendidikan = $riwayat_pendidikan;
        $this->jenjang = $jenjang;
        $this->client =  new \GuzzleHttp\Client();
    }

    /**
     * Download PDF .
     *
     * @return \Illuminate\Http\Response
     */
    public function generatePDF()
    {
      
        $pdf = PDF::loadView('myPDF', $data);
    
        return $pdf->download('itsolutionstuff.pdf');
    }





    /**
     * count for  kelembagaan
     *
     * @return mixed
     */
    public function kelembagaan_index()
    {


  
    

        $data_jenis_lembaga =  $this->jenis_lembaga->all();

        foreach ($data_jenis_lembaga as $key => $value) {
            switch ($value['jenis_lembaga']) {
                case 'PP':
                    $data_kelembagaan[] = [
                        'icon' => 'asset_direktorat/icons/pesantren.png',
                        'nama_lembaga' => 'Pesantren',
                        'nama_lengkap_lembaga' => 'Pesantren',
                        'jumlah' => count($value->lembaga),
                        'id' => $value['id']
                    ];
                    break;
                case 'PDF':
                    $data_kelembagaan[] = [
                        'icon' => 'asset_direktorat/icons/pdf.png',
                        'nama_lembaga' => $value['jenis_lembaga'],
                        'nama_lengkap_lembaga' => 'Pendidikan Diniyah Formal',
                        'jumlah' => count($value->lembaga),
                        'id' => $value['id']
                    ];
                    break;
                case 'SPM':
                    $data_kelembagaan[] = [
                        'icon' => 'asset_direktorat/icons/spm.png',
                        'nama_lembaga' => $value['jenis_lembaga'],
                        'nama_lengkap_lembaga' => 'Satuan Pendidikan Muadalah',
                        'jumlah' => count($value->lembaga),
                        'id' => $value['id']
                    ];
                    break;
                case "Ma'had Aly":
                    $data_kelembagaan[] = [
                        'icon' => 'asset_direktorat/icons/mahadaly.png',
                        'nama_lembaga' => 'Mahadaly',
                        'nama_lengkap_lembaga' => "Ma'had Aly",
                        'jumlah' => count($value->lembaga),
                        'id' => $value['id']
                    ];
                    break;
                case "LPQ":
                    $data_kelembagaan[] = [
                        'icon' => 'asset_direktorat/icons/tpq.png',
                        'nama_lembaga' => $value['jenis_lembaga'],
                        'nama_lengkap_lembaga' => "Lembaga Pendidikan Al Qur'an",
                        'jumlah' => count($value->lembaga),
                        'id' => $value['id']
                    ];
                    break;
                case "MDT":
                    $data_kelembagaan[] = [
                        'icon' => 'asset_direktorat/icons/mdt.png',
                        'nama_lembaga' => $value['jenis_lembaga'],
                        'nama_lengkap_lembaga' => 'Madarasah Diniyah Takmiliyah',
                        'jumlah' => count($value->lembaga),
                        'id' => $value['id']
                    ];
                    break;
                case "PKPPS":
                    $data_kelembagaan[] = [
                        'icon' => 'asset_direktorat/icons/kesetaraan.png',
                        'nama_lembaga' => $value['jenis_lembaga'],
                        'nama_lengkap_lembaga' => 'Kesetaraan',
                        'jumlah' => count($value->lembaga),
                        'id' => $value['id']
                    ];
                    break;

                default:
                    break;
            }
        }
        $data_potensi_ekonomi = $this->potensi_ekonomi->all();
        return view('direktorat.kelembagaan.kelembagaan', compact('data_kelembagaan','data_potensi_ekonomi'));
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
            $data = $this->provinsi->getJenisLembagaCountForKelembagaan($request);
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('nama_provinsi', function ($data) {
                    $text = "<a href=" . route("direktorat.kelembagaan.daftar_sebaran", [$data->id, $data->jenis_lembaga_id]) . ">" . $data->nama_provinsi . "</a>";
                    return $text;
                })
                ->addColumn('jml_lembaga', function ($data) {
                    return _ribuanFormat($data->jml_lembaga);
                })
                ->addColumn('jml_santri', function ($data) {
                    return _ribuanFormat($data->jml_santri);
                })
                ->addColumn('jml_ustadz', function ($data) {
                    return _ribuanFormat($data->jml_ustadz);
                })
                ->rawColumns(['nama_provinsi', 'jml_santri', 'jml_lembaga', 'jml_ustadz'])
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
    $nama_jenis_lembaga = $this->jenis_lembaga->getById($id_jenis_lembaga)->jenis_lembaga;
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
   
        return view('direktorat.kelembagaan.daftar_sebaran', compact('data','lembaga'));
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
            $data = $this->kabupaten->daftarSebaranByIdProv($arr[0], $arr[1]);
            // dd($data);
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('nama_kabupaten', function ($data) {
                    $text = "<a href=". route("direktorat.daftar_lembaga", [$data->id, $data->jenis_lembaga_id]) .">" . $data->nama_kabupaten . "</a>";
                    return $text;
                })
                ->addColumn('jml_lembaga', function ($data) {
                    return $data->jml_lembaga != null ? _ribuanFormat($data->jml_lembaga) : 0;
                })
                ->addColumn('jml_santri', function ($data) {
                    return $data->jml_santri != null ? _ribuanFormat($data->jml_santri) : 0;
                })
                ->addColumn('jml_ustadz', function ($data) {
                    return $data->jml_ustadz != null ? _ribuanFormat($data->jml_ustadz) : 0;
                })
                ->rawColumns(['nama_kabupaten', 'jml_lembaga','jml_santri', 'jml_ustadz'])
                ->make(true);
        }
    }
    /**
     *  detail all lembaga by prov and kab and jenis_lembaga
     *
     * @return mixed
     */
    public function daftar_lembaga($id_kab, $id_jenis_lembaga)
    {
   
        $kabupaten = $this->kabupaten->getById($id_kab);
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
        return view('direktorat.kelembagaan.daftar_lembaga', compact('data','data_params'));

    }

    /**
     *  datatable  all lembaga by prov and kab and jenis_lembaga
     * @param string $data
     * @param object $request
     * @return mixed
     */
    public function daftar_lembaga_data_index(Request $request,$data)
    {
        $arr = explode('-', $data);
        if ($request->ajax()) {
            $data = $this->lembaga->daftarLembagaByJenisLembagaByProvByKabko($arr[0],$arr[1],$arr[2]);
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('nama_lembaga', function ($data) {
                    $text = "<a href=". route("direktorat.detail_lembaga", $data->lembaga_profile_id) .">" . $data->nsm . "</a> <br> 
                            <p class='text-dark'>".$data->nama_lembaga."</p>
                    ";
                    return $text;
                })
                ->addColumn('telepon', function ($data) {
                    return $data->telepon;
                })
                ->addColumn('alamat', function ($data) {
                    return $data->alamat;
                })
                ->addColumn('tahun_berdiri', function ($data) {
                    return $data->tahun_berdiri;
                })
                ->rawColumns(['nama_lembaga', 'telepon','alamat', 'tahun_berdiri'])
                ->make(true);
        }
    }


    /**
     * detail lembaga
     *
     * @param  String $lembaga_profile_id
     * @return mixed
     */
    public function detail_lembaga($lembaga_profile_id)
    {
        $detail_lembaga = $this->lembaga->findBy('lembaga_profile_id',$lembaga_profile_id);
        $nama_jenis_lembaga = $this->jenis_lembaga->getById($detail_lembaga->jenis_lembaga_id)->jenis_lembaga;
        switch ($nama_jenis_lembaga) {
            case 'PP':
               $title['lembaga'] = 'Pondok Pesantren';
                break;
            case 'PDF':
               $title['lembaga'] = 'Pendidikan Diniyah Formal';              
               break;
            case 'SPM':
               $title['lembaga'] = 'Satuan Pendidikan Muadalah';              
               break;
            case 'MDT':
               $title['lembaga'] = 'Madrasah Diniyah Takmiliyah';              
               break;
            case "LPQ";
               $title['lembaga'] = "Lembaga Pendidikan Al'quran";              
               break;
            case "PKPPS";
               $title['lembaga'] = "Kesetaraan";              
               break;
            default:
               $title['lembaga'] = "Ma'had Aly";              
               break;
        }
           $data_santri = $this->siswa->getJmlSantri($lembaga_profile_id);

            $data_santri['santri_laki'] =     $data_santri['santri_laki'] != 0 ? ['jumlah' => $data_santri['santri_laki'],'persentase' => number_format( $data_santri['santri_laki']/$data_santri['santri_total'] * 100, 2 ) . '%'] : ['jumlah' => 0,'persentase' => '0'.'%']; 
            $data_santri['santri_perempuan'] = $data_santri['santri_perempuan'] != 0  ? ['jumlah' => $data_santri['santri_perempuan'],'persentase' => number_format( $data_santri['santri_perempuan']/$data_santri['santri_total'] * 100, 2 ) . '%'] : ['jumlah' => 0,'persentase' => '0'.'%'];
            $data_santri['santri_total'] = $data_santri['santri_total'] != 0 ? ['jumlah' => $data_santri['santri_total'],'persentase' =>  100 . '%']     : ['jumlah' => 0,'persentase' => '0'.'%'];
            $data_ustadz = $this->pendidik->getJmlPendidik($lembaga_profile_id);
            // dd(empty(array_filter($data_ustadz)));
        return view('direktorat.kelembagaan.profile_lembaga',compact('detail_lembaga','title','data_santri','data_ustadz'));

    }
    public function daftar_asatidz_view(Request $request,$lembaga_id)
    {
        return view('direktorat.kelembagaan.daftar_ustadz',compact('lembaga_id'));
    }

    public function daftar_asatidz_data_index(Request $request,$lembaga_id)
    {
            if ($request->ajax()) {
                $data = $this->pendidik->daftarPendidikByLembagaId($lembaga_id);
                // dd($data);
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nama_lengkap', function ($data) {
                    
                            $text =  "<div class='row'> <div class='col-3'> <img src=".asset('asset_direktorat/img/profile.png') ." alt='' srcset=''> </div> <div class='col-6 py-auto px-0'> <a href='#profileAsatidz' id='profileUstadz' data-profile-pendidik=".$data->ustadz_profil_id." data-target='#profileAsatidz' data-toggle='modal' class='text-decoration-none'>".$data->nama_lengkap."</a> </div></div> ";
                        return $text;
                    })
                    ->addColumn('tempat_tanggal_lahir', function ($data) {
                        if ($data->tanggal_lahir != null) {
                            return $data->tempat_lahir.' '.Carbon::parse($data->tanggal_lahir)->isoFormat('D MMMM Y');
                        }else{
                            return $data->tempat_lahir;

                        }
                    })
                
                    ->addColumn('alamat', function ($data) {
                        return $data->alamat;
                    })
                    ->rawColumns(['nama_lengkap', 'tempat_tanggal_lahir','lokasi_mangajar','alamat'])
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
        $data_riwayat  = $this->riwayat_pendidikan->getByPendidikId($data_pendidik->id);
        return view('direktorat.kelembagaan.profile_asatidz',compact('data_pendidik','data_riwayat'));
    }
    
 
   
}
