<?php

namespace App\Console\Commands;

use App\Models\Akreditasi;
use App\Models\PotensiEkonomi;
use Illuminate\Console\Command;
use PhpParser\Node\Stmt\TryCatch;
use App\Repositories\{
    AkreditasiRepository,
    DayaListrikRepository,
    GeografiRepository,
    HubWaliRepository,
    JenjangLpqRepository,
    JenjangMdtRepository,
    JenjangPpRepository,
    PotensiEkonomiRepository,
    ProvInetRepository,
    TopografiRepository,
    StatusSekolahRepository
};
use Illuminate\Support\Facades\DB;

class FetchApiEmisRef extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fetch:apiemisref';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';
    public function __construct(
        AkreditasiRepository $akreditasi,
        DayaListrikRepository $daya_listrik,
        GeografiRepository $geografi,
        HubWaliRepository $hub_wali,
        JenjangLpqRepository $jenjang_lpq,
        JenjangMdtRepository $jenjang_mdt,
        JenjangPpRepository $jenjang_pp,
        PotensiEkonomiRepository $potensi_ekonomi,
        ProvInetRepository $prov_inet,
        TopografiRepository $topografi,
        StatusSekolahRepository $status_sekolah
        

    ) {
        $this->akreditasi = $akreditasi;
        $this->daya_listrik = $daya_listrik;
        $this->geografi = $geografi;
        $this->hub_wali = $hub_wali;
        $this->jenjang_lpq = $jenjang_lpq;
        $this->jenjang_mdt = $jenjang_mdt;
        $this->jenjang_pp = $jenjang_pp;
        $this->potensi_ekonomi = $potensi_ekonomi;
        $this->prov_inet = $prov_inet;
        $this->topografi = $topografi;
        $this->status_sekolah = $status_sekolah;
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
            $this->info("\n.Processing.....");

         $data = [
             [
                'akreditasi',
                 $data_akreditasi = json_decode($this->getAkreditasi($token)->getBody()->getContents())->data,
                 $this->getAkreditasi($token)->getStatusCode(),
             ],
             [
                'daya_listrik' ,
                $data_daya_listrik = json_decode($this->getDayaListrik($token)->getBody()->getContents())->data,
                $this->getDayaListrik($token)->getStatusCode(),
             ],
             [
                 'geografi',
                 $data_geografi = json_decode($this->getGeografi($token)->getBody()->getContents())->data,
                $this->getGeografi($token)->getStatusCode(),

             ],
             [
                'hub_wali',
                 $data_hub_wali = json_decode($this->getHubWali($token)->getBody()->getContents())->data,
                $this->getHubWali($token)->getStatusCode(),
             ],
             [
                'jenjang_lpq',
                 $data_jenjang_lpq = json_decode($this->getJenjangLpq($token)->getBody()->getContents())->data,
                $this->getJenjangLpq($token)->getStatusCode(),
             ],
             [
                'jenjang_mdt',
                 $data_jenjang_mdt = json_decode($this->getJenjangMdt($token)->getBody()->getContents())->data,
                $this->getJenjangMdt($token)->getStatusCode(),
             ],
             [
                'jenjang_pp',
                 $data_jenjang_pp = json_decode($this->getJenjangPp($token)->getBody()->getContents())->data,
                $this->getJenjangPp($token)->getStatusCode(),

             ],
             [
                'potensi_ekonomi',
                $data_potensi_ekonomi = json_decode($this->getPotensiEkonomi($token)->getBody()->getContents())->data,
                $this->getPotensiEkonomi($token)->getStatusCode(),
             ],
             [
                'prov_inet',
                 $data_prov_inet = json_decode($this->getProvInet($token)->getBody()->getContents())->data,
                $this->getProvInet($token)->getStatusCode(),

             ],
             [
                'topografi',
                 $data_topografi = json_decode($this->getTopografi($token)->getBody()->getContents())->data,
                $this->getTopografi($token)->getStatusCode(),

             ],
             [
                'status_sekolah',
                 $data_status_sekolah = json_decode($this->getStatusSekolah($token)->getBody()->getContents())->data,
                $this->getStatusSekolah($token)->getStatusCode(),

             ]
         ];
         foreach ($data as $key => $value) {
             $count = count($value[1]);
             $progressBar = $this->output->createProgressBar($count);
             $this->info("\r\n.................Information..............................");
             $this->info("\r\n Status ".$value[2]);
             $this->info("\r\n Ref API :".$value[0]);
             
             $progressBar->start();
             $data_ref = json_decode(json_encode($value[1]),true);
             $data_old = $this->{$value[0]}->all()->toArray();
             if (count($data_ref) !=  count($this->{$value[0]}->all()->toArray())) {
                 $this->{$value[0]}->deleteAll();
                     foreach ($data_ref as $key_ref => $value_ref) {
                        $this->{$value[0]}->create([
                            'desc' => $value_ref['desc']
                        ]);
                     }
            }else{
                    foreach ($data_old as $key_old => $value_old) {
                        $this->{$value[0]}->findBy('id',$value_old['id'])->update([
                            'desc' => $value_old['desc']
                        ]);
                     }       
            }
                    $progressBar->advance();
                            
                    DB::commit();
                $this->info("\r\n................./Information..............................");

                $this->info("\r\n\r\n");
         }

         $progressBar->finish();
         $this->info("\n..............................");
         $this->info("Ref Berhasil di Fetching dan update");
         $this->info("\n..............................");
         $this->info("OK");

        } catch (\Throwable $e) {
            DB::rollBack();
            $this->info($e->getMessage());
        }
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
                'username' => 'user-pontren',
                'password' => '@123456'
            ]
        ]);

      $response_data = $response->getBody()->getContents();

      return $response_data;
    }
     /**
     * Function Mengambil Ref Akreditasi dari dokumentasi Emis API
     *
     * @param  string 
     * @return mixed
     */
    private function getAkreditasi($token)
    {

        $response = $this->client->request('POST', config('services.emis.endpoint').'/Ref',[
            'http_errors' => false,
            'headers' => [
                'Authorization' => $token
                // 'Content-Type'     => 'application/json',
            ],
            'form_params' => [
                'flag' => 'AKREDITASI'
            ]
        ]);

      $response_data = $response;

      return $response_data;
    }
      /**
     * Function Mengambil Ref Daya Listrik dari dokumentasi Emis API
     *
     * @param  string 
     * @return mixed
     */
    private function getDayaListrik($token)
    {
        $response = $this->client->request('POST', config('services.emis.endpoint').'/Ref',[
            'http_errors' => false,
            'headers' => [
                'Authorization' => $token
                // 'Content-Type'     => 'application/json',
            ],
            'form_params' => [
                'flag' => 'DAYA_LISTRIK'
            ]
        ]);

      $response_data = $response;

      return $response_data;
    }
     /**
     * Function Mengambil Ref Geografi dari dokumentasi Emis API
     *
     * @param  string 
     * @return mixed
     */
    private function getGeografi($token)
    {

        $response = $this->client->request('POST', config('services.emis.endpoint').'/Ref',[
            'http_errors' => false,
            'headers' => [
                'Authorization' => $token
                // 'Content-Type'     => 'application/json',
            ],
            'form_params' => [
                'flag' => 'GEOGRAFI'
            ]
        ]);

      $response_data = $response;

      return $response_data;
    }
     /**
     * Function Mengambil Ref Hubungan Wali dari dokumentasi Emis API
     *
     * @param  string 
     * @return mixed
     */
    private function getHubWali($token)
    {

        $response = $this->client->request('POST', config('services.emis.endpoint').'/Ref',[
            'http_errors' => false,
            'headers' => [
                'Authorization' => $token
                // 'Content-Type'     => 'application/json',
            ],
            'form_params' => [
                'flag' => 'HUB_WALI'
            ]
        ]);

      $response_data = $response;

      return $response_data;
    }
     /**
     * Function Mengambil Ref Jenjang LPQ dari dokumentasi Emis API
     *
     * @param  string 
     * @return mixed
     */
    private function getJenjangLpq($token)
    {

        $response = $this->client->request('POST', config('services.emis.endpoint').'/Ref',[
            'http_errors' => false,
            'headers' => [
                'Authorization' => $token
                // 'Content-Type'     => 'application/json',
            ],
            'form_params' => [
                'flag' => 'JENJANG_LPQ'
            ]
        ]);

      $response_data = $response;

      return $response_data;
    }
     /**
     * Function Mengambil Ref Jenjang MDT dari dokumentasi Emis API
     *
     * @param  string 
     * @return mixed
     */
    private function getJenjangMdt($token)
    {

        $response = $this->client->request('POST', config('services.emis.endpoint').'/Ref',[
            'http_errors' => false,
            'headers' => [
                'Authorization' => $token
                // 'Content-Type'     => 'application/json',
            ],
            'form_params' => [
                'flag' => 'JENJANG_MDT'
            ]
        ]);

      $response_data = $response;

      return $response_data;
    }
    /**
     * Function Mengambil Ref Jenjang PP dari dokumentasi Emis API
     *
     * @param  string 
     * @return mixed
     */
    private function getJenjangPp($token)
    {

        $response = $this->client->request('POST', config('services.emis.endpoint').'/Ref',[
            'http_errors' => false,
            'headers' => [
                'Authorization' => $token
                // 'Content-Type'     => 'application/json',
            ],
            'form_params' => [
                'flag' => 'JENJANG_PP'
            ]
        ]);

      $response_data = $response;

      return $response_data;
    }
    /**
     * Function Mengambil Ref Potensi Ekonomi dari dokumentasi Emis API
     *
     * @param  string 
     * @return mixed
     */
    private function getPotensiEkonomi($token)
    {

        $response = $this->client->request('POST', config('services.emis.endpoint').'/Ref',[
            'http_errors' => false,
            'headers' => [
                'Authorization' => $token
                // 'Content-Type'     => 'application/json',
            ],
            'form_params' => [
                'flag' => 'POTENSI_EKONOMI'
            ]
        ]);

      $response_data = $response;

      return $response_data;
    }
    /**
     * Function Mengambil Ref Provider Internet dari dokumentasi Emis API
     *
     * @param  string 
     * @return mixed
     */
    private function getProvInet($token)
    {

        $response = $this->client->request('POST', config('services.emis.endpoint').'/Ref',[
            'http_errors' => false,
            'headers' => [
                'Authorization' => $token
                // 'Content-Type'     => 'application/json',
            ],
            'form_params' => [
                'flag' => 'PROV_INET'
            ]
        ]);

      $response_data = $response;

      return $response_data;
    }
     /**
     * Function Mengambil Ref Topografi dari dokumentasi Emis API
     *
     * @param  string 
     * @return mixed
     */
    private function getTopografi($token)
    {

        $response = $this->client->request('POST', config('services.emis.endpoint').'/Ref',[
            'http_errors' => false,
            'headers' => [
                'Authorization' => $token
                // 'Content-Type'     => 'application/json',
            ],
            'form_params' => [
                'flag' => 'TOPOGRAFI'
            ]
        ]);

      $response_data = $response;

      return $response_data;
    }
     /**
     * Function Mengambil Ref Status SEkolah dari dokumentasi Emis API
     *
     * @param  string 
     * @return mixed
     */
    private function getStatusSekolah($token)
    {

        $response = $this->client->request('POST', config('services.emis.endpoint').'/Ref',[
            'http_errors' => false,
            'headers' => [
                'Authorization' => $token
                // 'Content-Type'     => 'application/json',
            ],
            'form_params' => [
                'flag' => 'STAT_SEKOLAH'
            ]
        ]);

      $response_data = $response;

      return $response_data;
    }
}
