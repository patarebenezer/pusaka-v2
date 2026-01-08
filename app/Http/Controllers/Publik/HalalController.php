<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;
use Carbon\Carbon;
use App\Traits\Redis;

class HalalController extends Controller
{
    use Redis;
    private $url_dev_halal;

    public function __construct(){  
        $this->url_dev_halal = config('services.halal_url_dev.endpoint');
    }

    public function index()
    {
        $title = "Halal";
        return view('mobile.page.keagamaan.halal.index',compact("title"));
    }

    public function cari_produk_halal()
    {
        $title = "Cari Produk Halal";
        return view('mobile.page.keagamaan.halal.cari_produk_halal',compact("title"));
    }

    public function data_halal(Request $request)
    {
        //  Services Halal
        $endpoint = config('services.halal_url_search.endpoint'). 'sertifikat?size=10&'.'page='.$request->page.'&nama_produk='.$request->nama;
        $key = config('services.halal_url_search.token');
       
        try {

            if($this->checkCache('sertifikat_'.$request->page.'_'.$request->nama)) {
                $data = $this->getCache('sertifikat_'.$request->page.'_'.$request->nama);
            }else{
                $response = Http::withHeaders(['Authorization' => 'Bearer' . $key])->retry(5, 100)->timeout(20)->get($endpoint);
          
                if ($response->clientError()) {
                    return $this->oops('Data tidak ditemukan');
                }
    
                $statusCode = $response->getStatusCode();
                $result = $response->getBody();
                $data = json_decode($result);
                
                $this->cache('sertifikat_'.$request->page.'_'.$request->nama, $data);
            }

            $html = '';

            if(count($data->data->datas)==0){
                return $html;
            }    

            $html.='<div class="cart-items-wrapper"><ul class="cart-item-list">';

            foreach ($data->data->datas as $k) {
                $html.=' <li class="single-cart-item" onclick="pindah(`'.route('public.halal.detail_produk_halal', ['namaProduk' => $k->reg_prod_name]).'`)">
                        <div class="image">
                            <img width="90" height="90" src="'.asset('mobile').'/assets/images/img_tokoh_agama.svg" alt="image">
                        </div>
                        <div class="content">
                            <a class="title" data-cy="lihat">'.$k->reg_prod_name.'</a>
                            <div class="details">
                                <div class="left">
                                    <span class="brand">'.$k->sertifikat->no_sert.'</span>
                                    <span class="price">'.$k->pelaku_usaha->nama_pu.'</span>
                                </div>
                            </div>
                        </div>
                    </li>';
            }

            $html.='</ul></div>';

            return $html;

        } catch(\Exception  $e)
        {
            error_log($e);
            return '';    
        }
    }
    
    public function detail_produk_halal(string $namaProduk)
    {
        $endpoint = config('services.halal_url_search.endpoint'). 'sertifikat?'.'nama_produk='.$namaProduk;
        $key = config('services.halal_url_search.token');
       
        try {

            if($this->checkCache('sertifikat_produk_'.$namaProduk)) {
                $resp = $this->getCache('sertifikat_produk_'.$namaProduk);
                $data = $resp->data->datas[0];
            }else{
                $response = Http::withHeaders(['Authorization' => 'Bearer' . $key])->retry(5, 100)->timeout(20)->get($endpoint);

                if($response->clientError()) {
                    return $this->oops('Data tidak ditemukan');
                }

                $statusCode = $response->getStatusCode();
                $result = $response->getBody();
                $resp = json_decode($result);
                $data = $resp->data->datas[0];
                
                $this->cache('sertifikat_produk_'.$namaProduk, $resp);
            }


            $title = "Detail Produk Halal";
            return view('mobile.page.keagamaan.halal.detail_produk_halal',compact("title","data"));

        } catch(\Exception  $e)
        {
            error_log($e);
            return $this->oops('Coba beberapa saat lagi.');    
        }
       
    }

    public function cek_sertifikat_halal()
    {
        $title = "Cek Sertifikat Halal";
        return view('mobile.page.keagamaan.halal.cek_sertifikat_halal',compact("title"));
    }

    public function data_sertifikat_halal(Request $request)
    {
         //  Services Halal
         $endpoint = config('services.halal_url_search.endpoint'). 'sertifikat?page=1&size=100&no_sertifikat='.$request->nomor;
         $key = config('services.halal_url_search.token');
       
         try {

            if($this->checkCache('sertifikat_nomor_'.$request->nomor)) {
                $data = $this->getCache('sertifikat_nomor_'.$request->nomor);
            }else{
                $response = Http::withHeaders(['Authorization' => 'Bearer' . $key])->retry(5, 100)->timeout(20)->get($endpoint);
 
                if ($response->clientError()) {
                    return $this->oops('Data tidak ditemukan');
                }
    
                $statusCode = $response->getStatusCode();
                $result = $response->getBody();
                $data = json_decode($result);
                
                $this->cache('sertifikat_nomor_'.$request->nomor, $data);
            }
 
             $html = '';
 
             $html.='<ul class="billing-information-lists alert-default" style="margin-bottom:40px;" >
                    <li class="billing-information-list"> 
                        <span>Nama Pelaku Usaha</span>
                        <span>'.$data->data->datas[0]->pelaku_usaha->nama_pu.'</span>
                    </li>
                    <li class="billing-information-list"> 
                        <span>Merek Dagang</span>
                        <span>'.$data->data->datas[0]->pelaku_usaha->merek_dagang.'</span>
                    </li>
                    <li class="billing-information-list"> 
                        <span>Nomor Sertifikat</span>
                        <span>'.$data->data->datas[0]->sertifikat->no_sert.'</span>
                    </li>
                    <li class="billing-information-list"> 
                        <span></span>
                    </li>
                    <li class="billing-information-list"> 
                        <span>List Data Produk</span>
                    </li>';
                    

             $no = 1;
             foreach ($data->data->datas as $k) {
                $html.='<li class="billing-information-list"> 
                            <span>'.$no++.'. '.$k->reg_prod_name.'</span>
                        </li>';
             }
 
             $html.='</ul>';

             $html.='<a href="'. $data->data->datas[0]->sertifikat->file .'"
             style="background:#55DBC6;color:#FFFFFF;font-size:14px;margin-top:20px;padding:10px;border-radius:6px;width:100%;display:inline-block;text-align:center;">
             Lihat Sertifikat</a>';
 
             return $html;
 
         } catch(\Exception  $e)
         {
             error_log($e);
             return '';  
         }
       
    }

    // Manage Data API
    public static function get_data_static($url){
        $response = Http::get($url);

        if($response->status() == 200) {
            return json_decode($response);
        }else{
            return response()->json([
                'message' => 'error'
            ], 400);
        }
    }
    public static function validate_request($request){
        return $request->validate(((array) json_decode($request->validate)), (((array) json_decode($request->msg_error)) ?? null));
    }
    public static function return_request($response, $return_data = true){
        if ($response->collect()['statusCode'] >= 200 && $response->collect()['statusCode'] < 300) {
            if ($return_data) {
                return response()->json([
                    'status' => true,
                    'datas' => $response->collect()
                ], 200);
            }else{
                return response()->json([
                    'status' => true,
                ], 200);
            }
        }else{
            return response()->json([
                'status' => false,
                'message' => $response->collect()
            ], 400);
        }
    }
    public static function parse_null($datas){
        $result = [];
        foreach ($datas as $key => $data) {
            if ($data) {
                $result[$key] = $data;
            }else{
                $result[$key] = '';
            }
        }
        return $result;
    }
    public function get_data(Request $request){
        $request->validate([
            'url' => 'required'
        ]);

        if ($request->validate) {
            $validatedData = $this->validate_request($request);

            $curl = curl_init();

            curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://dev-api.halal.go.id/v1/'.$request->url ,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_POSTFIELDS => $request->data_get,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json'
            ),
            ));

            $response = curl_exec($curl);
            $response = json_decode($response);

            curl_close($curl);

            if ($response->statusCode >= 200 && $response->statusCode <= 205) {
                return response()->json([
                    'datas' => $response
                ], 200);
            } else {
                return response()->json([
                    'message' => 'Gagal Mengambil Data'
                ], 200);
            }
        }else{
            $response = Http::get($this->url_dev_halal . $request->url);
        }

        if($response->status() == 200) {
            return response()->json([
                'datas' => json_decode($response)
            ], 200);
        }else{
            return response()->json([
                'message' => $response->collect()
            ], 400);
        }
    }
    public function store_api(Request $request){
        
        $data = [
            "id_reg" => "329781",
            "kode_fac" => "SEHATI22",
            "area_pemasaran" => "MKT01",
            "email_pj" => "pj@gmail.com",
            "jenis_produk" => "B0001",
            "merek_dagang" => "brand dagang",
            "nama_pj" => "nama pj",
            "no_kontak_pj" => "no kontak",
            "jenis_layanan" => "B0000",
            "lph_id" => "A364E084-A089-47FC-A7E6-BA4F4FFD81C4",
            "id_lembaga" => "2B0AA59D-3B29-4F9A-96A8-E2D41A0D0331",
            "no_permohonan"=> "123",
            "tgl_mohon"=> "2026-01-03T00:00:00.000Z",
            "lokasi_pendamping"=> "Kabupaten"
        ];

        // $data = [
        //     "id_reg" => "329781",
        //     "kode_fac" => "SEHATI22",
        //     "area_pemasaran" => "MKT00",
        //     "email_pj" => "asdae@gmail.com",
        //     "jenis_produk" => "A0002",
        //     "merek_dagang" => "asd",
        //     "nama_pj" => "asd",
        //     "no_kontak_pj" => "123",
        //     "jenis_layanan" => "A0000",
        //     "lph_id" => "174B6D83-1975-47B7-BC27-733E330521F9",
        //     "id_lembaga" => "1132132F-F4D1-4A4D-B903-02A9196A06B1",
        //     "no_permohonan" => "123",
        //     "tgl_mohon" => "2022-12-12",
        //     "lokasi_pendamping" => "Provinsi",
        // ];
        $validatedData = $this->validate_request($request);
        // dd($validatedData);
        $response = Http::post($this->url_dev_halal . $request->url, $validatedData);
        // dd($response->collect());
        return $this->return_request($response);
    }
    public function update_api(Request $request){
        $validatedData = $this->parse_null($this->validate_request($request));
        $response = Http::put($this->url_dev_halal . $request->url, $validatedData);
        return $this->return_request($response, $request->return_data ? filter_var($request->return_data, FILTER_VALIDATE_BOOLEAN) : true);
    }
    public function delete_api(Request $request){
        $validatedData = $this->validate_request($request);
        $response = Http::delete($this->url_dev_halal . $request->url, $validatedData);
        return $this->return_request($response);
    }
    public function upload_api(Request $request){
        if ($request->validate) {
            $this->validate_request($request);
        }else{
            $validatedData = $request->validate([
                'file' => 'required|file|mimes:png,jpg,jpeg|max:2048',
                'name_folder' => 'required'
            ]);
        }
        
        $result = uploadFile($request->name_folder, ($request->name_file) ? $request->file($request->name_file) : $request->file('file'), $request->name_folder); 

        return response()->json([
            'datas' => 'https://pusaka.s3.ap-southeast-3.amazonaws.com/public' . $result
        ], 200);
    }

    // View
    public function register_halal(){
        $title = 'Daftar Akun Halal';
        return view('mobile.page.keagamaan.islam.pendaftaran_halal.register_page', compact('title'));
    }
    public function registrasi_umk(){
        $title = 'Daftar Pelaku Usaha';
        
        // Get Provinsi
        $dataProvinsi = $this->get_data_static($this->url_dev_halal . 'provinsi');
        // Get Status Pabrik
        $dataStatusPabrik = $this->get_data_static($this->url_dev_halal . 'referensi/status_pabrik')->data;
        // Get Jenis Dokumen
        $get_jenis_dokumen = $this->get_data_static($this->url_dev_halal . 'referensi/jenis_dokumen')->data;
        // Get Agama
        $get_agama = $this->get_data_static($this->url_dev_halal . 'referensi/agama')->data;

        return view('mobile.page.keagamaan.islam.pendaftaran_halal.reg_pelaku_usaha', compact('title', 'dataProvinsi', 'dataStatusPabrik', 'get_jenis_dokumen', 'get_agama'));
    }
    public function reg_selfdeclare(){
        $title = 'Daftar Pelaku Usaha';

        // Get Jenis Layanan Self Declare
        $layanan_selfdeclares = $this->get_data_static($this->url_dev_halal .'referensi/jenis_layanan_selfdeclare');
        // Get Area Pemasaran
        $area_pemasarans = $this->get_data_static($this->url_dev_halal .'referensi/area_pemasaran');
        // Get Lembaga Pendamping
        $lembaga_pendampings = $this->get_data_static($this->url_dev_halal .'lembaga_pendamping?page=1&size=50000000000')->data->datas;

        return view('mobile.page.keagamaan.islam.pendaftaran_halal.sertifikat_halal', compact('title', 'area_pemasarans', 'lembaga_pendampings', 'layanan_selfdeclares'));
    }
    public function pernyataan_pu(){
        $title = 'Pernyataan Pelaku Usaha';
        return view('mobile.page.keagamaan.islam.pendaftaran_halal.pernyataan_pu', compact('title'));
    }

}
