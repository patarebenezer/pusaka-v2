<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\VideoPelajaran;
use App\Models\BukuPelajaran;
use App\Models\Lembaga;
use App\Models\LembagaPendidikanBuddha;
use App\Repositories\LembagaPendidikanRepository;
use App\Repositories\LembagaPendidikanBuddhaRepository;
use App\Repositories\ProvinsiRepository;
use App\Repositories\VideoPelajaranRepository;
use App\Repositories\AgamaRepository;
use App\Repositories\BukuPelajaranRepository;
use App\Repositories\LembagaRepository;
use App\Repositories\MadrasahRepository;
use App\Repositories\JenjangRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PendidikanController extends Controller
{
    /**
     * Repository constructor.
     * define repository as variable
     *
     * @param LembagaPendidikanRepository $lembagaPendidikan
     * @param LembagaPendidikanBuddhaRepository $lembagaPendidikanBuddha
     * @param ProvinsiRepository $provinsi
     * @param VideoPelajaranRepository $videoPelajaran
     * @param AgamaRepository $agama
     * @param BukuPelajaranRepository $bukuPelajaran
     * @param LembagaRepository $lembaga
     * @param MadrasahRepository $madrasah
     * @param JenjangRepository $jenjang
     * @return mixed
    */
    public function __construct(
        LembagaPendidikanRepository $lembagaPendidikan,
        LembagaPendidikanBuddhaRepository $lembagaPendidikanBuddha,
        ProvinsiRepository $provinsi,
        VideoPelajaranRepository $videoPelajaran,
        AgamaRepository $agama,
        BukuPelajaranRepository $bukuPelajaran,
        LembagaRepository $lembaga,
        MadrasahRepository $madrasah,
        JenjangRepository $jenjang){
        $this->lembagaPendidikan = $lembagaPendidikan;
        $this->lembagaPendidikanBuddha = $lembagaPendidikanBuddha;
        $this->provinsi = $provinsi;
        $this->videoPelajaran = $videoPelajaran;
        $this->agama = $agama;
        $this->bukuPelajaran = $bukuPelajaran;
        $this->lembaga = $lembaga;
        $this->madrasah = $madrasah;
        $this->jenjang = $jenjang;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
    */
    public function index()
    {
        $title = "home_pendidikan";
        return view('mobile.page.pendidikan.home',compact('title'));
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
    */
    public function epustaka()
    {
        $title = "E-Pustaka";
        $agama = $this->agama->getToSelect();
        return view('mobile.page.pendidikan.epustaka',compact('title','agama'));
    }

    /**
     * Return a responses data for pagination scroll
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
    */
    public function data_epustaka(Request $request)
	{
        $bukuPelajaran = BukuPelajaran::select('m_buku_pelajaran.*','m_agama.nama_agama')
        ->join('m_agama', 'm_agama.id', '=', 'm_buku_pelajaran.agama_id')
        ->where('m_buku_pelajaran.status_publish',1)
        ->when($request->has('search'), function ($query) use ($request) {
            $query->where('m_buku_pelajaran.judul', 'like', '%' . $request->search . '%');
        })
        ->when($request->has('agama'), function ($query) use ($request) {
            $query->where('m_buku_pelajaran.agama_id', $request->agama);
        })
        ->when($request->has('jenjang'), function ($query) use ($request) {
            $query->where('m_buku_pelajaran.jenjang', $request->jenjang);
        })
        ->when($request->has('jenis'), function ($query) use ($request) {
            $query->where('m_buku_pelajaran.jenis_buku', $request->jenis);
        })
        ->paginate(12);


        $html = '';

        if(count($bukuPelajaran)==0){
            return $html;
        }

        $html.='<div class="catagories-wrapper-content">';


        foreach ($bukuPelajaran as $k) {

            if($k->source=='cendikia'){
                $img = "https://cendikia.kemenag.go.id/storage/uploads/image_cover/".$k->path_thumbnail;
            }else{
                $img = config('do.url').$k->path_thumbnail;
            }

            $html.='<div class="single-product-item product-item--style-3" onclick="location.href='.route('public.pendidikan.detail_epustaka', ['id' => $k->id]).'">
                        <div class="image">
                            <a href="'.route('public.pendidikan.detail_epustaka', ['id' => $k->id]).'">
                                <img width="140" height="110" class="img-fluid" src="'.$img.'" alt="image">
                            </a>
                        </div>
                        <div class="content">
                            <div class="content--left">
                                <a href="'.route('public.pendidikan.detail_epustaka', ['id' => $k->id]).'" class="title">'.$k->judul.'</a>
                            </div>
                        </div>
                    </div>';
        }

        $html.='</div>';
        return $html;
	}


    /**
     * Display a listing of the resource.
     *
     * @param $id in Url object 'id'is required
     * @return \Illuminate\Http\Response
    */
    public function detail_epustaka(int $id)
    {
        $title = "Detail E-Pustaka";
        $bukuPelajaran = $this->bukuPelajaran->getById($id);
        return view('mobile.page.pendidikan.detail_epustaka',compact('title','bukuPelajaran'));
    }



    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
    */
    public function video_pembelajaran()
    {
        $title = "Video Pembelajaaran";
        $agama = $this->agama->getToSelect();
        return view('mobile.page.pendidikan.video_pembelajaran',compact('title','agama'));
    }

    /**
     * Return a responses data for pagination scroll
     *
     * @param  Request $request
     * @return \Illuminate\Http\Response
    */
    public function data_video_pembelajaran(Request $request)
	{

        $videoPelajaran = VideoPelajaran::select('m_video_pelajaran.*','m_agama.nama_agama')
        ->join('m_agama', 'm_agama.id', '=', 'm_video_pelajaran.agama_id')
        ->where('m_video_pelajaran.status_publish',1)
        ->when($request->has('search'), function ($query) use ($request) {
            $query->where('m_video_pelajaran.judul', 'like', '%' . $request->search . '%');
        })
        ->when($request->has('agama'), function ($query) use ($request) {
            $query->where('m_video_pelajaran.agama_id', $request->agama);
        })
        ->when($request->has('jenjang'), function ($query) use ($request) {
            $query->where('m_video_pelajaran.jenjang', $request->jenjang);
        })
        ->paginate(10);


        $html = '';

        if(count($videoPelajaran)==0){
            return $html;
        }

        $html.='<div class="cart-items-wrapper"><ul class="cart-item-list">';

        foreach ($videoPelajaran as $k) {

            if($k->path_thumbnail!=null){ 
                $path_image = config('do.url').$k->path_thumbnail ;
            }else{ 
               $path_image = asset('mobile/assets/images/img_video.svg') ;
            }
            $html.=' <li class="single-cart-item" onclick="location.href='.route('public.pendidikan.detail_video_pembelajaran', ['id' => $k->id]).'">
                    <a href="'.route('public.pendidikan.detail_video_pembelajaran', ['id' => $k->id]).'" class="image">
                        <img width="90" height="90" src="'.$path_image.'" alt="image">
                    </a>
                    <div class="content">
                        <a href="'.route('public.pendidikan.detail_video_pembelajaran', ['id' => $k->id]).'" class="title">'.$k->judul.'</a>
                    </div>
                </li>';
        }

        $html.='</ul></div>';
        return $html;
	}


    /**
     * Display a listing of the resource.
     *
     * @param $id in Url object 'id'is required
     * @return \Illuminate\Http\Response
    */
    public function detail_video_pembelajaran(int $id)
    {
        $title = "Detail Video Rohani";
        $videoPelajaran = $this->videoPelajaran->getById($id);
        return view('mobile.page.pendidikan.detail_video_pembelajaran',compact('title','videoPelajaran'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
    */
    public function menu_lembaga_pendidikan()
    {
        $title = "Lembaga Pendidikan";
        return view('mobile.page.pendidikan.menu_lembaga_pendidikan',compact('title'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
    */
    public function lembaga_pendidikan(string $agama , string $jenisLembaga , Request $request)
    {
        
        $title = "Lembaga Pendidikan ".ucwords($agama);
        $provLimit = $this->provinsi->getToSelectLimit();
        $prov = $this->provinsi->getToSelect();
        $jenjang = null;
        $m_jenjang_madrasah = [
            [
                'id' => 1,
            'nama_jenjang' => 'RA'
            ],
            [
                'id' => 2,
            'nama_jenjang' => 'MI'
            ],
            [
                'id' => 3,
            'nama_jenjang' => 'MTS'
            ],
            [
                'id' => 4,
            'nama_jenjang' => 'MA'
            ],
    ];
        if($jenisLembaga=="Madrasah"){
            
            $prov = [];

            array_push($prov,array(
                'id' => 11,
                'nama_provinsi' => 'Aceh' 
            ));

            array_push($prov,array(
                'id' => 12,
                'nama_provinsi' => 'Sumatera Utara' 
            ));

            array_push($prov,array(
                'id' => 13,
                'nama_provinsi' => 'Sumatera Barat' 
            ));

            array_push($prov,array(
                'id' => 14,
                'nama_provinsi' => 'Riau' 
            ));

            array_push($prov,array(
                'id' => 15,
                'nama_provinsi' => 'Jambi' 
            ));

            array_push($prov,array(
                'id' => 16,
                'nama_provinsi' => 'Sumatera Selatan' 
            ));

            array_push($prov,array(
                'id' => 17,
                'nama_provinsi' => 'Bengkulu' 
            ));

            array_push($prov,array(
                'id' => 18,
                'nama_provinsi' => 'Lampung' 
            ));

            array_push($prov,array(
                'id' => 19,
                'nama_provinsi' => 'Kepulauan Bangka Belitung' 
            ));

            array_push($prov,array(
                'id' => 21,
                'nama_provinsi' => 'Kepulauan Riau' 
            ));

            array_push($prov,array(
                'id' => 31,
                'nama_provinsi' => 'DKI Jakarta' 
            ));

            array_push($prov,array(
                'id' => 32,
                'nama_provinsi' => 'Jawa Barat' 
            ));

            array_push($prov,array(
                'id' => 33,
                'nama_provinsi' => 'Jawa Tengah' 
            ));

            array_push($prov,array(
                'id' => 34,
                'nama_provinsi' => 'DI Yogyakarta' 
            ));

            array_push($prov,array(
                'id' => 35,
                'nama_provinsi' => 'Jawa Timur' 
            ));

            array_push($prov,array(
                'id' => 36,
                'nama_provinsi' => 'Banten' 
            ));

            array_push($prov,array(
                'id' => 51,
                'nama_provinsi' => 'Bali' 
            ));

            array_push($prov,array(
                'id' => 52,
                'nama_provinsi' => 'Nusa Tenggara Barat' 
            ));

            array_push($prov,array(
                'id' => 53,
                'nama_provinsi' => 'Nusa Tenggara Timur' 
            ));

            array_push($prov,array(
                'id' => 61,
                'nama_provinsi' => 'Kalimantan Barat' 
            ));

            array_push($prov,array(
                'id' => 62,
                'nama_provinsi' => 'Kalimantan Tengah' 
            ));

            array_push($prov,array(
                'id' => 63,
                'nama_provinsi' => 'Kalimantan Selatan' 
            ));

            array_push($prov,array(
                'id' => 64,
                'nama_provinsi' => 'Kalimantan Timur' 
            ));

            array_push($prov,array(
                'id' => 65,
                'nama_provinsi' => 'Kalimantan Utara' 
            ));

            array_push($prov,array(
                'id' => 71,
                'nama_provinsi' => 'Sulawesi Utara' 
            ));

            array_push($prov,array(
                'id' => 72,
                'nama_provinsi' => 'Sulawesi Tengah' 
            ));

            array_push($prov,array(
                'id' => 73,
                'nama_provinsi' => 'Sulawesi Selatan' 
            ));

            array_push($prov,array(
                'id' => 74,
                'nama_provinsi' => 'Sulawesi Tenggara' 
            ));

            array_push($prov,array(
                'id' => 75,
                'nama_provinsi' => 'Gorontalo' 
            ));

            array_push($prov,array(
                'id' => 76,
                'nama_provinsi' => 'Sulawesi Barat' 
            ));

            array_push($prov,array(
                'id' => 81,
                'nama_provinsi' => 'Maluku' 
            ));

            array_push($prov,array(
                'id' => 82,
                'nama_provinsi' => 'Maluku Utara' 
            ));

            array_push($prov,array(
                'id' => 91,
                'nama_provinsi' => 'Papua' 
            ));

            array_push($prov,array(
                'id' => 92,
                'nama_provinsi' => 'Papua Barat' 
            ));

        }else if($agama=="islam"&&$jenisLembaga!="Madrasah"){

            $prov = null;
            
        }
        

        return view('mobile.page.pendidikan.lembaga_pendidikan.list_lembaga',compact('m_jenjang_madrasah','title','provLimit','prov','agama','jenisLembaga','request','jenjang'));
    }

    /**
     * Display a listing of the resource json.
     *
     * @param int $provId required
     * @return data json
    */
    public function get_provinsi_lembaga_islam(){

        $responseLoginEmis = Http::asForm()->post("https://emispendis.kemenag.go.id/pdpontrenv2/ws/GetToken", [
                'username' => 'user-sidar',
                'password' => '@Sid4r'
        ]);  

        $data1 = json_decode($responseLoginEmis->getBody());

        if($responseLoginEmis->getStatusCode()==200){
        
            $responseGetLembaga = Http::withHeaders([
                'Authorization' => $data1->token
            ])->asForm()->post('https://emispendis.kemenag.go.id/pdpontrenv2/ws/Wilayah', [
                'flag' => 'prop'
            ]);    

            if($responseGetLembaga->getStatusCode()==200){

                $data2 = json_decode($responseGetLembaga->getBody());

                $prov = $data2->data;
            }

            return response()->json($prov);
        }
        
    }

    /**
     * Return a responses data for datatable
     *
     * @param $agama in Url object 'agama' is required
     * @param Request $request
     * @return \Illuminate\Http\Response
    */
    public function data_lembaga_pendidikan(string $agama , string $jenisLembaga ,Request $request)
    {
        $html = '';
        
        switch ($agama) {
            case 'islam':
            if($jenisLembaga=='Madrasah'){
                    $responseLoginEmis = Http::asForm()->post("https://api-emis.kemenag.go.id/v1/accounts/partners-login", [
                            'public_key' => 'Y26WFHNiJUKfVr47prww3xT2glm1s0f1',
                            'private_key' => 'wilzP5nUq2CYmaBvyg09XgfjMD0V31sa'
                    ]);  

                    if($responseLoginEmis->getStatusCode()==200){

                        $data1 = json_decode($responseLoginEmis->getBody());

                        if($request->search!=""){
                            $responseGetLembaga = Http::withHeaders([
                                'Authorization' => 'Bearer '.$data1->results->token
                            ])->get('https://api-emis.kemenag.go.id/v1/institutions/info?province_code='.$request->prov.'&page='.$request->page.'&statistic_num='.$request->search);    

                        }else{
                            $responseGetLembaga = Http::withHeaders([
                                'Authorization' => 'Bearer '.$data1->results->token
                            ])->get('https://api-emis.kemenag.go.id/v1/institutions/info?province_code='.$request->prov.'&page='.$request->page);    
                        }

                        if($responseGetLembaga->getStatusCode()==200){

                            $data2 = json_decode($responseGetLembaga->getBody(),true)['results'];

                            foreach ($data2 as $key_2 => $val_2) {
                                if ($val_2['category'] == $request->jenjang_madrasah) {
                                    $data_fix[] = $val_2;
                                }else {
                                    $data_fix = $data2;
                                }
                            }
                            foreach ($data_fix as $k) {
                                $html.=' <a href="'.route('public.pendidikan.detail_lembaga_pendidikan',[$agama,$jenisLembaga,$k['statistic_num']]).'" class="card">
                                    <img class="img-card" src="'. asset('mobile/assets/images/img-default.svg') .'" alt="">
                                    <div class="caption">
                                        <h6>'.$k['name'].'</h6>
                                        <p class="category"> '.$k['npsn'].'</p>
                                        <p class="address">'.$k['location']['address'].'</p>
                                    </div>
                                </a>';
                            }

                        }else{
                            return $html;
                        }

                    }else{
                        return $html;
                    }

                }elseif($jenisLembaga=='PTKI'){
                    
                    $responseLoginEmis = Http::asForm()->post("https://emispendis.kemenag.go.id/ptkiws/token", [
                            'username' => 'superapps@emis.go.id',
                            'password' => '@sup3r44ps'
                    ]);  

                    $data1 = json_decode($responseLoginEmis->getBody());
                    
                    if($responseLoginEmis->getStatusCode()==200){

                        $responseGetLembaga = Http::withHeaders([
                            'Content-Type' => 'application/json',
                            'Authorization' => $data1->token
                        ])
                        ->get('https://emispendis.kemenag.go.id/ptkiws/api/lembaga/all');  
    
                        $data2 = json_decode($responseGetLembaga->getBody());

                        if($responseGetLembaga->getStatusCode()==200){
                        
                            foreach ($data2->data as $k) {
                                    $html.=' <a href="'.route('public.pendidikan.detail_lembaga_pendidikan',[$agama,$jenisLembaga,$k->nss_baru]).'" class="card">
                                        <img class="img-card" src="'. asset('mobile/assets/images/img-default.svg') .'" alt="">
                                        <div class="caption">
                                            <h6>'.$k->nama_ptki.'</h6>
                                            <p class="category"> '.$k->nss_baru.'</p>
                                            <p class="address">'.$k->alamat.'</p>
                                        </div>
                                    </a>';
                            }
    
                        }
                        
                    }

                    return $html;

                
                }else{

                    $responseLoginEmis = Http::asForm()->post("https://emispendis.kemenag.go.id/pdpontrenv2/ws/GetToken", [
                            'username' => 'user-sidar',
                            'password' => '@Sid4r'
                    ]);  

                    $data1 = json_decode($responseLoginEmis->getBody());

                    if($responseLoginEmis->getStatusCode()==200){
                        if($request->prov!=null){
                            
                            if($request->search!=null){
                                $responseGetLembaga = Http::withHeaders([
                                    'Authorization' => $data1->token
                                ])->asForm()->post('https://emispendis.kemenag.go.id/pdpontrenv2/ws/Lembaga/propkabko', [
                                    'group_data' => $jenisLembaga,
                                    'page' => $request->page,
                                    'limit' => 20,
                                    'cprop' => $request->prov,
                                    'keyword' => $request->search
                                ]);   
                            }else{
                                $responseGetLembaga = Http::withHeaders([
                                    'Authorization' => $data1->token
                                ])->asForm()->post('https://emispendis.kemenag.go.id/pdpontrenv2/ws/Lembaga/propkabko', [
                                    'group_data' => $jenisLembaga,
                                    'page' => $request->page,
                                    'limit' => 20,
                                    'cprop' => $request->prov
                                ]);
                            }

                        }else{
                            $responseGetLembaga = Http::withHeaders([
                                'Authorization' => $data1->token
                            ])->asForm()->post('https://emispendis.kemenag.go.id/pdpontrenv2/ws/Lembaga', [
                                'group_data' => $jenisLembaga,
                                'page' => $request->page,
                                'limit' => 20
                            ]);    
                        }

                        if($responseGetLembaga->getStatusCode()==200){

                            $data2 = json_decode($responseGetLembaga->getBody());

                            foreach ($data2->data as $k) {
                                    $html.=' <a href="'.route('public.pendidikan.detail_lembaga_pendidikan',[$agama,$jenisLembaga,$k->lembaga_profile_id]).'" class="card">
                                        <img class="img-card" src="'. asset('mobile/assets/images/img-default.svg') .'" alt="">
                                        <div class="caption">
                                            <h6>'.$k->nama_lembaga.'</h6>
                                            <p class="category"> '.$k->pp_nsm.'</p>
                                            <p class="address">'.$k->lokasi_jalan.'</p>
                                        </div>
                                    </a>';
                            }

                        }else{
                            return $html;
                        }


                    }

    
                }
               

            break;

            case 'kristen':

                $request['jenjang'] = $jenisLembaga;
                
                $data = $this->lembagaPendidikan->public($agama,$request);

                if(count($data)==0){
                    return $html;
                }
        
                $html.='';
        
                foreach ($data as $k) {

                    if($k->path_thumbnail!=null){
                        $thumbnail = config('do.url').$k->path_thumbnail;
                    }else{
                        $thumbnail = asset('mobile/assets/images/img-default-pendidikan-kristen.svg');
                    }

                    if ($k->alamat) {
                        $html.=' <a href="'.route('public.pendidikan.detail_lembaga_pendidikan',[$agama,$jenisLembaga,$k->id]).'" class="card">
                            <img class="img-card" src="'. $thumbnail .'" alt="">
                            <div class="caption">
                                <h6>'.$k->nama_lembaga.'</h6>
                                <p class="category"> '.$k->npsn.'</p>
                                <p class="address">'.$k->alamat.'</p>
                            </div>
                        </a>';
                    }
                }

            break;

            case 'katolik':

                $request['jenjang'] = $jenisLembaga;
                
                $data = $this->lembagaPendidikan->public($agama,$request);

                if(count($data)==0){
                    return $html;
                }
        
                $html.='';
        
                foreach ($data as $k) {

                    if($k->path_thumbnail!=null){
                        $thumbnail = config('do.url').$k->path_thumbnail;
                    }else{
                        $thumbnail = asset('mobile/assets/images/img-default-pendidikan-katolik.svg');
                    }

                    if ($k->alamat) {
                        $html.=' <a href="'.route('public.pendidikan.detail_lembaga_pendidikan',[$agama,$jenisLembaga,$k->id]).'" class="card">
                            <img class="img-card" src="'. $thumbnail .'" alt="">
                            <div class="caption">
                                <h6>'.$k->nama_lembaga.'</h6>
                                <p class="category"> '.$k->npsn.'</p>
                                <p class="address">'.$k->alamat.'</p>
                            </div>
                        </a>';
                    }
                }

            break;

            case 'khonghucu':

                $data = $this->lembagaPendidikan->public($agama,$request);

                if(count($data)==0){
                    return $html;
                }
        
                $html.='';
        
                foreach ($data as $k) {

                    if($k->path_thumbnail!=null){
                        $thumbnail = config('do.url').$k->path_thumbnail;
                    }else{
                        $thumbnail = asset('mobile/assets/images/img-default-pendidikan-khonghucu.svg');
                    }

                    if ($k->alamat) {
                        $html.=' <a href="'.route('public.pendidikan.detail_lembaga_pendidikan',[$agama,$jenisLembaga,$k->id]).'" class="card">
                            <img class="img-card" src="'. $thumbnail .'" alt="">
                            <div class="caption">
                                <h6>'.$k->nama_lembaga.'</h6>
                                <p class="category"> '.$k->npsn.'</p>
                                <p class="address">'.$k->alamat.'</p>
                            </div>
                        </a>';
                    }
                }

            break;

            case 'hindu':

                $data = $this->lembagaPendidikan->public($agama,$request);

                if(count($data)==0){
                    return $html;
                }
        
                $html.='';
        
                foreach ($data as $k) {

                    if($k->path_thumbnail!=null){
                        $thumbnail = config('do.url').$k->path_thumbnail;
                    }else{
                        $thumbnail = asset('mobile/assets/images/img-default-pendidikan-hindu.svg');
                    }

                    if ($k->alamat) {
                        $html.=' <a href="'.route('public.pendidikan.detail_lembaga_pendidikan',[$agama,$jenisLembaga,$k->id]).'" class="card">
                            <img class="img-card" src="'. $thumbnail .'" alt="">
                            <div class="caption">
                                <h6>'.$k->nama_lembaga.'</h6>
                                <p class="category"> '.$k->npsn.'</p>
                                <p class="address">'.$k->alamat.'</p>
                            </div>
                        </a>';
                    }
                }

            break;

            case 'buddha':

                $data = $this->lembagaPendidikanBuddha->public($jenisLembaga,$request);

                if(count($data)==0){
                    return $html;
                }
        
                $html.='';
        
                foreach ($data as $k) {

                    if($k->path_thumbnail!=null){
                        $thumbnail = config('do.url').$k->path_thumbnail;
                    }else{
                        $thumbnail = asset('mobile/assets/images/img-default-pendidikan-buddha.svg');
                    }

                    if ($k->alamat && $k->alamat != 'io') {
                        $html.=' <a href="'.route('public.pendidikan.detail_lembaga_pendidikan',[$agama,$jenisLembaga,$k->id]).'" class="card">
                            <img class="img-card" src="'. $thumbnail .'" alt="">
                            <div class="caption">
                                <h6>'.$k->nama_lembaga.'</h6>
                                <p class="category"> '.$k->npsn.'</p>
                                <p class="address">'.$k->alamat.'</p>
                            </div>
                        </a>';
                    }
                }

            break;
            
            default:

            break;
        }

        return $html;
       
    }


    /**
     * Display a listing of the resource.
     *
     * @param $agama in Url object 'agama' is required
     * @param $id in Url object 'id' is required
     * @return \Illuminate\Http\Response
    */
    public function detail_lembaga_pendidikan(string $agama , string $jenisLembaga ,string $id)
    {
        $title = "Detail Lembaga Pendidikan";
        $img = "";
        $sarpras = null;

        switch ($agama) {
            case 'islam':

                if($jenisLembaga=="Madrasah"){

                    $responseLoginEmis = Http::asForm()->post("https://api-emis.kemenag.go.id/v1/accounts/partners-login", [
                        'public_key' => 'Y26WFHNiJUKfVr47prww3xT2glm1s0f1',
                            'private_key' => 'wilzP5nUq2CYmaBvyg09XgfjMD0V31sa'
                    ]);  

                    if($responseLoginEmis->getStatusCode()==200){

                        $data1 = json_decode($responseLoginEmis->getBody());

                        $responseGetLembaga = Http::withHeaders([
                            'Authorization' => 'Bearer '.$data1->results->token
                        ])->get('https://api-emis.kemenag.go.id/v1/institutions/info?statistic_num='.$id);    


                        $responseGetSarprasLembaga = Http::withHeaders([
                            'Authorization' => 'Bearer '.$data1->results->token
                        ])->get('https://api-emis.kemenag.go.id/v1/partners/institution/assets?statistic_num='.$id);    

                        $data2 = json_decode($responseGetLembaga->getBody());

                        $data3 = json_decode($responseGetSarprasLembaga->getBody());
                        
                        $data = $data2->results[0];

                        if(sizeof($data3->results->assets)>0){
                            $sarpras = $data3->results->assets[0];
                        }

                    }
                
                }elseif($jenisLembaga=="PTKI"){

                    $responseLoginEmis = Http::asForm()->post("https://emispendis.kemenag.go.id/ptkiws/token", [
                        'username' => 'superapps@emis.go.id',
                        'password' => '@sup3r44ps'
                    ]);  

                    if($responseLoginEmis->getStatusCode()==200){

                        $data1 = json_decode($responseLoginEmis->getBody());

                        $responseGetLembaga = Http::withHeaders([
                            'Authorization' => $data1->token
                        ])->get('https://emispendis.kemenag.go.id/ptkiws/api/lembaga/nss/'.$id);  
                        
                        $data = json_decode($responseGetLembaga->getBody())->data;
                    }

                    $img = asset('mobile/assets/images/img-default.svg');
                
                }else{

                    $responseLoginEmis = Http::asForm()->post("https://emispendis.kemenag.go.id/pdpontrenv2/ws/GetToken", [
                            'username' => 'user-sidar',
                            'password' => '@Sid4r'
                    ]);  
        
                    $data1 = json_decode($responseLoginEmis->getBody());
        
                    if($responseLoginEmis->getStatusCode()==200){
                    
                        $responseGetLembaga = Http::withHeaders([
                            'Authorization' => $data1->token
                        ])->get('https://emispendis.kemenag.go.id/pdpontrenv2/ws/Lembaga/'.$id);    
        
                        if($responseGetLembaga->getStatusCode()==200){
                            $data2 = json_decode($responseGetLembaga->getBody());
                            $data = $data2->data[0];   
                        }
                    }
                  
                }

                $img = asset('mobile/assets/images/img-default.svg');

            break;

            case 'kristen':
                $data = $this->lembagaPendidikan->getById($id);
                if($data->path_thumbnail!=null){
                    $img = config('do.url').$data->path_thumbnail;
                }else{
                    $img = asset('mobile/assets/images/img-default-pendidikan-kristen.svg');
                }
            break;

            case 'katolik':
                $data = $this->lembagaPendidikan->getById($id);
                if($data->path_thumbnail!=null){
                    $img = config('do.url').$data->path_thumbnail;
                }else{
                    $img = asset('mobile/assets/images/img-default-pendidikan-katolik.svg');
                }
            break;

            case 'khonghucu':
                $data = $this->lembagaPendidikan->getById($id);
                if($data->path_thumbnail!=null){
                    $img = config('do.url').$data->path_thumbnail;
                }else{
                    $img = asset('mobile/assets/images/img-default-pendidikan-khonghucu.svg');
                }
            break;

            case 'hindu':
                $data = $this->lembagaPendidikan->getById($id);
                if($data->path_thumbnail!=null){
                    $img = config('do.url').$data->path_thumbnail;
                }else{
                    $img = asset('mobile/assets/images/img-default-pendidikan-hindu.svg');
                }
            break;

            case 'buddha':
                $data = $this->lembagaPendidikanBuddha->getById($id);
                if($data->path_thumbnail!=null){
                    $img = config('do.url').$data->path_thumbnail;
                }else{
                    $img = asset('mobile/assets/images/img-default-pendidikan-buddha.svg');
                }
            break;
            
            default:
                $data = null;
            break;
        }
      

        return view('mobile.page.pendidikan.lembaga_pendidikan.detail_lembaga',compact('title','data','agama','jenisLembaga','img','sarpras'));
    }


    public function islam()
    {
        $title = "Lembaga Pendidikan Islam";
        return view('mobile.page.pendidikan.lembaga_pendidikan.islam',compact('title'));
    }

   
    public function kristen()
    {
        $title = "Lembaga Pendidikan Kristen";
        return view('mobile.page.pendidikan.lembaga_pendidikan.kristen',compact('title'));
    }

    public function katolik()
    {
        $title = "Lembaga Pendidikan Katolik";
        return view('mobile.page.pendidikan.lembaga_pendidikan.katolik',compact('title'));
    }

    public function hindu()
    {
        $title = "Lembaga Pendidikan Hindu";
        return view('mobile.page.pendidikan.lembaga_pendidikan.hindu',compact('title'));
    }

    public function buddha()
    {
        $title = "Lembaga Pendidikan Buddha";
        return view('mobile.page.pendidikan.lembaga_pendidikan.buddha',compact('title'));
    }

    public function khonghucu()
    {
        $title = "Lembaga Pendidikan Khonghucu";
        return view('mobile.page.pendidikan.lembaga_pendidikan.khonghucu',compact('title'));
    }


}
