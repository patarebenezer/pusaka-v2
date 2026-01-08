<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use GuzzleHttp\Client;
use App\Models\JenisLembaga;
use App\Repositories\{
    JenisLembagaRepository,
    LembagaRepository,
    JenjangRepository,
    LogSyncEmisLembagaRepository
};
use PhpParser\JsonDecoder;
use PHPUnit\Util\Json;
use Illuminate\Support\Facades\DB;

use Carbon\Carbon;
class FetchApiEmisLembaga extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fetch:apiemislembaga';
    
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';
    
    public function __construct(
        JenisLembagaRepository $jenis_lembaga,
        LembagaRepository $lembaga,
        JenjangRepository $jenjang,
        LogSyncEmisLembagaRepository $log_sync_lembaga

    )
    {
        $this->jenis_lembaga = $jenis_lembaga;
        $this->lembaga = $lembaga;
        $this->jenjang = $jenjang;
        $this->log_sync_lembaga = $log_sync_lembaga;
        $this->client = new \GuzzleHttp\Client();
        parent::__construct();
    }
    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        
   
        DB::beginTransaction();
        try {
            $token = json_decode($this->getToken())->token;
            // print_r($token);
            
                        $this->info("\n Loading.......");
         
            $data_provinsi = json_decode(json_encode($this->getDataprovince('/Wilayah',$token)), true) ;
            // dd($data_provinsi);
            $data_jenis_lembaga = $this->jenis_lembaga->all()->toArray();
            foreach ($data_jenis_lembaga as $key_jenis_lembaga => $value_jenis_lembaga) {
                foreach ($data_provinsi as $key_provinsi => $value_provinsi) {
                    $data_kabko = json_decode(json_encode($this->getDatakabko($value_provinsi['id'],'/Wilayah',$token)), true) ;
                    // dd($data_kabko);
                    foreach ($data_kabko as $key_kabko => $value_kabko) {
                        // $cek_log =  $this->log_sync_lembaga->whereByJenisLembagaAndKabKoId($value_jenis_lembaga['jenis_lembaga'],$value_kabko['id']);
                            // if (!$cek_log)   {
                                $status = $this->getDataLembagaBerdasarkanProvinsiKabko($value_jenis_lembaga['jenis_lembaga'],$value_provinsi['id'],$value_kabko['id'],'/Lembaga/propkabko',$token)['status']; 
                                if ($status == 200 ) {
                                    $data_lembaga = json_decode(json_encode(json_decode($this->getDataLembagaBerdasarkanProvinsiKabko($value_jenis_lembaga['jenis_lembaga'],$value_provinsi['id'],$value_kabko['id'],'/Lembaga/propkabko',$token)['response'])->data),true);
                                    $kabko = $value_provinsi['id'].$value_kabko['id'];
                                    $count = count($data_lembaga);
                                    $progressBar = $this->output->createProgressBar($count);
                                    $this->info("\r\n.................Information..............................");
                                    $this->info("\r\n Lembaga");
                                    $this->info("\r\n Status $status");
                                    $this->info("\r\n Jenis Lembaga :".$value_jenis_lembaga['jenis_lembaga']);
                                    $this->info("\r\n Provinsi :".$value_provinsi['desc']);
                                    $this->info("\r\n Kabupaten :".$value_kabko['desc']);
                                    $progressBar->start();
                                    $cek_lembaga_by_kabko = $this->lembaga->getByKabko($kabko);
                                    if ($cek_lembaga_by_kabko != null) {
                                            $this->lembaga->deleteByKabko($kabko);
                                    }
                                    foreach ($data_lembaga as $key => $value_lembaga) {
                                        if ($value_lembaga['jenjang_id'] == null) {
                                            $jenjang_id = $value_lembaga['jenjang_id'];
                                        }else{
                                            $jenjang = $this->jenjang->whereBy('jenis_lembaga_id',$value_jenis_lembaga['id']);
                                            // dd($jenjang);
                                            foreach ($jenjang as $key_jenjang => $value_jenjang) {
                                               if ($value_lembaga['jenjang_id'] == $value_jenjang['urutan'] ) {
                                                   $jenjang_id = $value_jenjang['id'];
                                               }
                                            }
                                        }
                                        if (strpos($value_lembaga['lokasi_kord_lintang'], "’") !== false) {
                                            $value_lembaga['lokasi_kord_lintang'] =  str_replace('’',"'",$value_lembaga['lokasi_kord_lintang']);
                                            $value_lembaga['lokasi_kord_lintang'] =  str_replace("'","'",$value_lembaga['lokasi_kord_lintang']);
                                            $value_lembaga['lokasi_kord_lintang'] =  str_replace("''",'"',$value_lembaga['lokasi_kord_lintang']);
                                            $value_lembaga['lokasi_kord_lintang'] =  str_replace('”','"',$value_lembaga['lokasi_kord_lintang']);
                                         }
                                         if (strpos($value_lembaga['lokasi_kord_bujur'], "’") !== false) {
                                            $value_lembaga['lokasi_kord_bujur'] =  str_replace('’',"'",$value_lembaga['lokasi_kord_bujur']);
                                            $value_lembaga['lokasi_kord_bujur'] =  str_replace("'","'",$value_lembaga['lokasi_kord_bujur']);
                                            $value_lembaga['lokasi_kord_bujur'] =  str_replace("''",'"',$value_lembaga['lokasi_kord_bujur']);
                                            $value_lembaga['lokasi_kord_bujur'] =  str_replace('”','"',$value_lembaga['lokasi_kord_bujur']);
                                         }
                                         $value_lembaga['lokasi_kord_bujur'] = preg_replace("/[^0-9.-]/", "", $value_lembaga['lokasi_kord_bujur']);
                                         $value_lembaga['lokasi_kord_lintang'] = preg_replace("/[^0-9.-]/", "", $value_lembaga['lokasi_kord_lintang']);
                             
                                             //----------------------------------------
                                             // Rumus
                                             // 
                                             // Convert 30 degrees 15 minutes and 50 seconds angle to decimal degrees:
                                             // 30° 15' 50"
                                             //  dd = d + m/60 + s/3600 
                                             //     = 30° + 15'/60 + 50"/3600 
                                             //     = 30.263888889°
                                             //----------------------------------------
                                            //  DMS to dd Latitude
                                               if (strpos($value_lembaga['lokasi_kord_lintang'], '°') !== false && strpos($value_lembaga['lokasi_kord_lintang'], "'") !== false &&  strpos($value_lembaga['lokasi_kord_lintang'], '"') !== false ) {
                                                 $derajat = filter_var(substr($value_lembaga['lokasi_kord_lintang'], 0, strpos($value_lembaga['lokasi_kord_lintang'], '°')), FILTER_SANITIZE_NUMBER_INT);   
                                                 $menit = filter_var(substr(substr($value_lembaga['lokasi_kord_lintang'], strpos($value_lembaga['lokasi_kord_lintang'], "°") + 1), 0, strpos(substr($value_lembaga['lokasi_kord_lintang'], strpos($value_lembaga['lokasi_kord_lintang'], "°") + 1), "'")), FILTER_SANITIZE_NUMBER_INT);   
                                                 $detik = filter_var(substr(substr($value_lembaga['lokasi_kord_lintang'], strpos($value_lembaga['lokasi_kord_lintang'], "'") + 1), 0, strpos(substr($value_lembaga['lokasi_kord_lintang'], strpos($value_lembaga['lokasi_kord_lintang'], "'") + 1), '"')), FILTER_SANITIZE_NUMBER_INT);   
                                                
                                                 $degrees = (int)$derajat; 
                                                 $minutes =  (int)$menit/60;
                                                 $second =  (int)$detik/3600;
                                                 $dd_lat = $degrees + $minutes + $second ;
                                               }elseif(strpos($value_lembaga['lokasi_kord_lintang'], '°') !== false && strpos($value_lembaga['lokasi_kord_lintang'], '"') !== false){
                                                 $derajat = filter_var(substr($value_lembaga['lokasi_kord_lintang'], 0, strpos($value_lembaga['lokasi_kord_lintang'], '°')), FILTER_SANITIZE_NUMBER_INT);   
                                                 $detik = filter_var(substr($value_lembaga['lokasi_kord_lintang'], strpos($value_lembaga['lokasi_kord_lintang'], "°")), FILTER_SANITIZE_NUMBER_INT);
                                            
                                                 $degrees = (int)$derajat; 
                                                 $second =  (int)$detik/3600;
                                                 $dd_lat = $degrees +  $second ;
                                               }else{
                                                 $dd_lat = $value_lembaga['lokasi_kord_lintang'];
                                               } 
        
                                               //DMS to dd Longitude
                                               if (strpos($value_lembaga['lokasi_kord_bujur'], '°') !== false && strpos($value_lembaga['lokasi_kord_bujur'], "'") !== false &&  strpos($value_lembaga['lokasi_kord_bujur'], '"') !== false ) {
                                                $derajat = filter_var(substr($value_lembaga['lokasi_kord_bujur'], 0, strpos($value_lembaga['lokasi_kord_bujur'], '°')), FILTER_SANITIZE_NUMBER_INT);   
                                                $menit = filter_var(substr(substr($value_lembaga['lokasi_kord_bujur'], strpos($value_lembaga['lokasi_kord_bujur'], "°") + 1), 0, strpos(substr($value_lembaga['lokasi_kord_bujur'], strpos($value_lembaga['lokasi_kord_bujur'], "°") + 1), "'")), FILTER_SANITIZE_NUMBER_INT);   
                                                $detik = filter_var(substr(substr($value_lembaga['lokasi_kord_bujur'], strpos($value_lembaga['lokasi_kord_bujur'], "'") + 1), 0, strpos(substr($value_lembaga['lokasi_kord_bujur'], strpos($value_lembaga['lokasi_kord_bujur'], "'") + 1), '"')), FILTER_SANITIZE_NUMBER_INT);   
                                               
                                                $degrees = (int)$derajat; 
                                                $minutes =  (int)$menit/60;
                                                $second =  (int)$detik/3600;
                                                $dd_long = $degrees + $minutes + $second ;
                                              }elseif(strpos($value_lembaga['lokasi_kord_bujur'], '°') !== false && strpos($value_lembaga['lokasi_kord_bujur'], '"') !== false){
                                                $derajat = filter_var(substr($value_lembaga['lokasi_kord_bujur'], 0, strpos($value_lembaga['lokasi_kord_bujur'], '°')), FILTER_SANITIZE_NUMBER_INT);   
                                                $detik = filter_var(substr($value_lembaga['lokasi_kord_bujur'], strpos($value_lembaga['lokasi_kord_bujur'], "°")), FILTER_SANITIZE_NUMBER_INT);
                                                $degrees = (int)$derajat; 
                                                $second =  (int)$detik/3600;
                                                $dd_long = $degrees +  $second ;
                                              }else{
                                                $dd_long = $value_lembaga['lokasi_kord_bujur'];
                                              } 
        
                                        $data[] = [
                                            'jenis_lembaga_id'  => $value_jenis_lembaga['id'],  
                                            'ditjen_id'  => 1,
                                            'direktorat_id'  => 1,
                                            'agama_id'  => 1, 
                                            'provinsi_id'  => $value_provinsi['id'], 
                                            'kabupaten_id'  => $value_provinsi['id'].$value_kabko['id'],
                                            'kec_id'  => $value_lembaga['ckec'],
                                            'npsn'  => $value_lembaga['pp_npsn'],
                                            'nsm'  => $value_lembaga['pp_nsm'], 
                                            'kode_pt'  => null, 
                                            'nama_lembaga'  => $value_lembaga['nama_lembaga'], 
                                            'status_lembaga'  => $value_lembaga['status_aktif'], 
                                            'akreditasi_id'  => null, 
                                            'tanggal_berdiri'  => null, 
                                            'nomor_sk_lembaga'  => $value_lembaga['ijop_sk_no'], 
                                            'tanggal_sk_lembaga'  => $value_lembaga['ijop_sk_tgl'], 
                                            'tahun_h'  => $value_lembaga['tahun_h'], 
                                            'tahun_m'  => $value_lembaga['tahun_m'], 
                                            'alamat'  => $value_lembaga['lokasi_jalan'], 
                                            'rt'  => $value_lembaga['lokasi_rt'], 
                                            'rw'  => $value_lembaga['lokasi_rw'], 
                                            'kode_pos'  => $value_lembaga['lokasi_kodepos'], 
                                            'telepon'  => $value_lembaga['kontak_telp'], 
                                            'fax'  => $value_lembaga['kontak_fax'], 
                                            'email'  => $value_lembaga['kontak_email'],  
                                            'website'  => $value_lembaga['kontak_website'],  
                                            'latitude'  => $dd_lat, 
                                            'longitude'  => $dd_long, 
                                            'nama_pimpinan'  => null, 
                                            'topografi_id'  => $value_lembaga['topografi_id'], 
                                            'lokasi_geografi_id'  => $value_lembaga['lokasi_geografi_id'], 
                                            'potensi_ekonomi_id'  => $value_lembaga['lokasi_potensi_ekonomi_id'], 
                                            'potensi_keagamaan_id'  => null, 
                                            'sumber_listrik_id'  => null, 
                                            'provider_internet_id'  => null, 
                                            'lembaga_profile_id'  => $value_lembaga['lembaga_profile_id'], 
                                            'jenjang_id'  => $jenjang_id, 
                                        ];
                                        $progressBar->advance();
                                    }
                                        $chunk = array_chunk($data,50);
                                        // dd($chunk);
                                        foreach ($chunk as $key => $value) {
                                            $this->lembaga->insertMultiData($chunk[$key]);
                                            DB::commit();
                                        }
                                    $this->info("\r\n................./Information..............................");
                                    $this->info("\r\n\r\n");
                                    // $this->log_sync_lembaga->create([
                                    //     'kabupaten_id'  => $value_kabko['id'],
                                    //     'status'  => 1,
                                    //     'tgl_sync'  => Carbon::now(),
                                    //     'jenis_lembaga'  => $value_jenis_lembaga['jenis_lembaga']
                                    // ]);
                                }
                            // }else{
                                // if (Carbon::parse($cek_log->tgl_sync) > Carbon::parse($cek_log->tgl_sync)->addMonth(3)) {
                                //     $status = $this->getDataLembagaBerdasarkanProvinsiKabko($value_jenis_lembaga['jenis_lembaga'],$value_provinsi['id'],$value_kabko['id'],'/Lembaga/propkabko',$token)['status']; 
                                //     if ($status == 200 ) {
                                //         $data_lembaga = json_decode(json_encode(json_decode($this->getDataLembagaBerdasarkanProvinsiKabko($value_jenis_lembaga['jenis_lembaga'],$value_provinsi['id'],$value_kabko['id'],'/Lembaga/propkabko',$token)['response'])->data),true);
                                //         $count = count($data_lembaga);
                                //         $progressBar = $this->output->createProgressBar($count);
                                //         $this->info("\r\n.................Information..............................");
                                //         $this->info("\r\n Lembaga");
                                //         $this->info("\r\n Status $status");
                                //         $this->info("\r\n Jenis Lembaga :".$value_jenis_lembaga['jenis_lembaga']);
                                //         $this->info("\r\n Provinsi :".$value_provinsi['desc']);
                                //         $this->info("\r\n Kabupaten :".$value_kabko['desc']);
                                //         $progressBar->start();
                                //         foreach ($data_lembaga as $key => $value_lembaga) {
                                //             $cek = $this->lembaga->getByLembagaProfileId($value_lembaga['lembaga_profile_id']);
                                            
                                //             if ($value_lembaga['jenjang_id'] == null) {
                                //                 $jenjang_id = $value_lembaga['jenjang_id'];
                                //             }else{
                                //                 $jenjang = $this->jenjang->whereBy('jenis_lembaga_id',$value_jenis_lembaga['id']);
                                //                 foreach ($jenjang as $key_jenjang => $value_jenjang) {
                                //                    if ($value_lembaga['jenjang_id'] == $value_jenjang['urutan'] ) {
                                //                        $jenjang_id = $value_jenjang['id'];
                                //                    }
                                //                 }
                                //             }
                                //             if (strpos($value_lembaga['lokasi_kord_lintang'], "’") !== false) {
                                //                 $value_lembaga['lokasi_kord_lintang'] =  str_replace('’',"'",$value_lembaga['lokasi_kord_lintang']);
                                //                 $value_lembaga['lokasi_kord_lintang'] =  str_replace("'","'",$value_lembaga['lokasi_kord_lintang']);
                                //                 $value_lembaga['lokasi_kord_lintang'] =  str_replace("''",'"',$value_lembaga['lokasi_kord_lintang']);
                                //                 $value_lembaga['lokasi_kord_lintang'] =  str_replace('”','"',$value_lembaga['lokasi_kord_lintang']);
                                //              }
                                //              if (strpos($value_lembaga['lokasi_kord_bujur'], "’") !== false) {
                                //                 $value_lembaga['lokasi_kord_bujur'] =  str_replace('’',"'",$value_lembaga['lokasi_kord_bujur']);
                                //                 $value_lembaga['lokasi_kord_bujur'] =  str_replace("'","'",$value_lembaga['lokasi_kord_bujur']);
                                //                 $value_lembaga['lokasi_kord_bujur'] =  str_replace("''",'"',$value_lembaga['lokasi_kord_bujur']);
                                //                 $value_lembaga['lokasi_kord_bujur'] =  str_replace('”','"',$value_lembaga['lokasi_kord_bujur']);
                                //              }
                                //              $value_lembaga['lokasi_kord_bujur'] = preg_replace("/[^0-9.-]/", "", $value_lembaga['lokasi_kord_bujur']);
                                //              $value_lembaga['lokasi_kord_lintang'] = preg_replace("/[^0-9.-]/", "", $value_lembaga['lokasi_kord_lintang']);
                                 
                                //                  //----------------------------------------
                                //                  // Rumus
                                //                  // 
                                //                  // Convert 30 degrees 15 minutes and 50 seconds angle to decimal degrees:
                                //                  // 30° 15' 50"
                                //                  //  dd = d + m/60 + s/3600 
                                //                  //     = 30° + 15'/60 + 50"/3600 
                                //                  //     = 30.263888889°
                                //                  //----------------------------------------
                                //                 //  DMS to dd Latitude
                                //                    if (strpos($value_lembaga['lokasi_kord_lintang'], '°') !== false && strpos($value_lembaga['lokasi_kord_lintang'], "'") !== false &&  strpos($value_lembaga['lokasi_kord_lintang'], '"') !== false ) {
                                //                      $derajat = filter_var(substr($value_lembaga['lokasi_kord_lintang'], 0, strpos($value_lembaga['lokasi_kord_lintang'], '°')), FILTER_SANITIZE_NUMBER_INT);   
                                //                      $menit = filter_var(substr(substr($value_lembaga['lokasi_kord_lintang'], strpos($value_lembaga['lokasi_kord_lintang'], "°") + 1), 0, strpos(substr($value_lembaga['lokasi_kord_lintang'], strpos($value_lembaga['lokasi_kord_lintang'], "°") + 1), "'")), FILTER_SANITIZE_NUMBER_INT);   
                                //                      $detik = filter_var(substr(substr($value_lembaga['lokasi_kord_lintang'], strpos($value_lembaga['lokasi_kord_lintang'], "'") + 1), 0, strpos(substr($value_lembaga['lokasi_kord_lintang'], strpos($value_lembaga['lokasi_kord_lintang'], "'") + 1), '"')), FILTER_SANITIZE_NUMBER_INT);   
                                                    
                                //                      $degrees = (int)$derajat; 
                                //                      $minutes =  (int)$menit/60;
                                //                      $second =  (int)$detik/3600;
                                //                      $dd_lat = $degrees + $minutes + $second ;
                                //                    }elseif(strpos($value_lembaga['lokasi_kord_lintang'], '°') !== false && strpos($value_lembaga['lokasi_kord_lintang'], '"') !== false){
                                //                      $derajat = filter_var(substr($value_lembaga['lokasi_kord_lintang'], 0, strpos($value_lembaga['lokasi_kord_lintang'], '°')), FILTER_SANITIZE_NUMBER_INT);   
                                //                      $detik = filter_var(substr($value_lembaga['lokasi_kord_lintang'], strpos($value_lembaga['lokasi_kord_lintang'], "°")), FILTER_SANITIZE_NUMBER_INT);
                                                
                                //                      $degrees = (int)$derajat; 
                                //                      $second =  (int)$detik/3600;
                                //                      $dd_lat = $degrees +  $second ;
                                //                    }else{
                                //                      $dd_lat = $value_lembaga['lokasi_kord_lintang'];
                                //                    } 
            
                                //                    //DMS to dd Longitude
                                //                    if (strpos($value_lembaga['lokasi_kord_bujur'], '°') !== false && strpos($value_lembaga['lokasi_kord_bujur'], "'") !== false &&  strpos($value_lembaga['lokasi_kord_bujur'], '"') !== false ) {
                                //                     $derajat = filter_var(substr($value_lembaga['lokasi_kord_bujur'], 0, strpos($value_lembaga['lokasi_kord_bujur'], '°')), FILTER_SANITIZE_NUMBER_INT);   
                                //                     $menit = filter_var(substr(substr($value_lembaga['lokasi_kord_bujur'], strpos($value_lembaga['lokasi_kord_bujur'], "°") + 1), 0, strpos(substr($value_lembaga['lokasi_kord_bujur'], strpos($value_lembaga['lokasi_kord_bujur'], "°") + 1), "'")), FILTER_SANITIZE_NUMBER_INT);   
                                //                     $detik = filter_var(substr(substr($value_lembaga['lokasi_kord_bujur'], strpos($value_lembaga['lokasi_kord_bujur'], "'") + 1), 0, strpos(substr($value_lembaga['lokasi_kord_bujur'], strpos($value_lembaga['lokasi_kord_bujur'], "'") + 1), '"')), FILTER_SANITIZE_NUMBER_INT);   
                                                   
                                //                     $degrees = (int)$derajat; 
                                //                     $minutes =  (int)$menit/60;
                                //                     $second =  (int)$detik/3600;
                                //                     $dd_long = $degrees + $minutes + $second ;
                                //                   }elseif(strpos($value_lembaga['lokasi_kord_bujur'], '°') !== false && strpos($value_lembaga['lokasi_kord_bujur'], '"') !== false){
                                //                     $derajat = filter_var(substr($value_lembaga['lokasi_kord_bujur'], 0, strpos($value_lembaga['lokasi_kord_bujur'], '°')), FILTER_SANITIZE_NUMBER_INT);   
                                //                     $detik = filter_var(substr($value_lembaga['lokasi_kord_bujur'], strpos($value_lembaga['lokasi_kord_bujur'], "°")), FILTER_SANITIZE_NUMBER_INT);
                                               
                                //                     $degrees = (int)$derajat; 
                                //                     $second =  (int)$detik/3600;
                                //                     $dd_long = $degrees +  $second ;
                                //                   }else{
                                //                     $dd_long = $value_lembaga['lokasi_kord_bujur'];
                                //                   } 
            
                                //             $data = [
                                //                 'jenis_lembaga_id'  => $value_jenis_lembaga['id'],  
                                //                 'ditjen_id'  => 1,
                                //                 'direktorat_id'  => 1,
                                //                 'agama_id'  => 1, 
                                //                 'provinsi_id'  => $value_provinsi['id'], 
                                //                 'kabupaten_id'  => $value_provinsi['id'].$value_kabko['id'],
                                //                 'kec_id'  => $value_lembaga['ckec'],
                                //                 'npsn'  => $value_lembaga['pp_npsn'],
                                //                 'nsm'  => $value_lembaga['pp_nsm'], 
                                //                 'kode_pt'  => null, 
                                //                 'nama_lembaga'  => $value_lembaga['nama_lembaga'], 
                                //                 'status_lembaga'  => $value_lembaga['status_aktif'], 
                                //                 'akreditasi_id'  => null, 
                                //                 'tanggal_berdiri'  => null, 
                                //                 'nomor_sk_lembaga'  => $value_lembaga['ijop_sk_no'], 
                                //                 'tanggal_sk_lembaga'  => $value_lembaga['ijop_sk_tgl'], 
                                //                 'tahun_h'  => $value_lembaga['tahun_h'], 
                                //                 'tahun_m'  => $value_lembaga['tahun_m'], 
                                //                 'alamat'  => $value_lembaga['lokasi_jalan'], 
                                //                 'rt'  => $value_lembaga['lokasi_rt'], 
                                //                 'rw'  => $value_lembaga['lokasi_rw'], 
                                //                 'kode_pos'  => $value_lembaga['lokasi_kodepos'], 
                                //                 'telepon'  => $value_lembaga['kontak_telp'], 
                                //                 'fax'  => $value_lembaga['kontak_fax'], 
                                //                 'email'  => $value_lembaga['kontak_email'],  
                                //                 'website'  => $value_lembaga['kontak_website'],  
                                //                 'latitude'  => $dd_lat, 
                                //                 'longitude'  => $dd_long, 
                                //                 'nama_pimpinan'  => null, 
                                //                 'topografi_id'  => $value_lembaga['topografi_id'], 
                                //                 'lokasi_geografi_id'  => $value_lembaga['lokasi_geografi_id'], 
                                //                 'potensi_ekonomi_id'  => $value_lembaga['lokasi_potensi_ekonomi_id'], 
                                //                 'potensi_keagamaan_id'  => null, 
                                //                 'sumber_listrik_id'  => null, 
                                //                 'provider_internet_id'  => null, 
                                //                 'lembaga_profile_id'  => $value_lembaga['lembaga_profile_id'], 
                                //                 'jenjang_id'  => $jenjang_id, 
                                //                 'status'  => 1, 
                                //                 'last_sync'  => Carbon::now(), 
                                //             ];
                                            
                                //             if($cek != null) {
                                //                 $cek->update($data);
                                //             }else{
                                //                 $this->lembaga->create($data);
                                //             }
                                //             $progressBar->advance();
                                //             DB::commit();
                                //         }
                                //         $this->info("\r\n................./Information..............................");
                                //         $this->info("\r\n\r\n");
                                //         $this->log_sync_lembaga->create([
                                //             'kabupaten_id'  => $value_kabko['id'],
                                //             'status'  => 1,
                                //             'tgl_sync'  => Carbon::now(),
                                //             'jenis_lembaga'  => $value_jenis_lembaga['jenis_lembaga']
                                //         ]);
                                //     }
                                // }

                            // }
                    }
                }
            }
        } catch (\Exception $e) {
            DB::rollBack();
            $this->info($e->getMessage());
        }

        $progressBar->finish();
        $this->info("\n..............................");
        $this->info("Lembaga Berhasil di Fetching Sekaligus Mengupdate");
        $this->info("\n..............................");
        $this->info("OK");
    }
   
    /**
     * Function Mengambil Data Berdasarkan ProvinsiKabko dari dokumentasi Emis API
     *
     * @param  string form params for body api
     * @return JsonDecoder 
     */
    private function getDataLembagaBerdasarkanProvinsiKabko($group_data,$cprop,$ckabko,$url,$token)
    {
        $response = $this->client->request('POST', config('services.emis.endpoint').$url,[
            'http_errors' => false,
            'headers' => [
                'Authorization' => $token,
            ],
            'form_params' => [
                'group_data' => $group_data,
                'cprop' => $cprop,
                'ckabko' => $ckabko
            ]
        ]);

      $response_data = [
          'status' => $response->getStatusCode(),
          'response' =>   $response->getBody()->getContents()
      ];

      return $response_data;
    }


    /**
     * Function Mengambil Data Provinsi dari dokumentasi Emis API
     *
     * @param  string authorization for header api
     * @return JsonDecoder
     */
    private function getDataprovince($url,$token){
        $response = $this->client->request('POST', config('services.emis.endpoint').$url,[
                'http_errors' => false,
                'headers' => [
                    'Authorization' => $token
                ],
                'form_params' => [
                    'flag' => 'prop'
                ]
            ]);
            
          $response_data =  json_decode($response->getBody()->getContents())->data;
        return $response_data;
    }


    /**
     * Function Mengambil Data Kabko dari dokumentasi Emis API
     *
     * @param  string 
     * @return JsonDecoder
     */
    private function getDatakabko($idprop,$url,$token){
        $response = $this->client->request('POST', config('services.emis.endpoint').$url,[
                'http_errors' => false,
                'headers' => [
                    'Authorization' => $token,
                ],
                'form_params' => [
                    'idprop' => $idprop,
                    'flag' => 'kabko'
                ]
            ]);
          $response_data =  json_decode($response->getBody()->getContents())->data;
        return $response_data;
    }




     /**
     * Function Mengambil Token Authorization dari dokumentasi Emis API
     *
     * @param  string 
     * @return mixed
     */
    private function getToken()
    {

        $response = $this->client->request('POST', config('services.emis.endpoint').'/GetToken',[
            'http_errors' => false,
            'form_params' => [
                'username' => 'user-sidar',
                'password' => '@Sid4r'
            ]
        ]);

      $response_data = $response->getBody()->getContents();

      return $response_data;
    }
}
