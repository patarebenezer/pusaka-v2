<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use GuzzleHttp\Client;
use App\Repositories\{
    ProvinsiRepository,
    KabupatenRepository,
};
use Illuminate\Support\Facades\DB;

class FetchApiWilayah extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fetch:apiemiswilayah';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';
    public function __construct(ProvinsiRepository $provinsi,KabupatenRepository $kabupaten)
    {
        $this->provinsi = $provinsi;
        $this->kabupaten = $kabupaten;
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
            $count = 1;
            $progressBar = $this->output->createProgressBar($count);
            $progressBar->start();
            $data_provinsi = json_decode(json_encode($this->getDataprovince('/Wilayah',$token)), true) ;

            foreach ($data_provinsi as $key_pronvisi => $value_provinsi) {
                $prop = $this->provinsi->create([
                     'id' => $value_provinsi['id'],
                     'nama_provinsi' => $value_provinsi['desc']
                 ]);
                 $data_kabko = json_decode(json_encode($this->getDatakabko($value_provinsi['id'],'/Wilayah',$token)), true) ;
                 foreach ($data_kabko as $key_kabko => $value_kabko) {
                      $this->kabupaten->create([
                         'id' => $value_provinsi['id'].$value_kabko['id'],
                         'nama_kabupaten' => $value_kabko['desc'],
                         'provinsi_id' => $prop['id']
                     ]);
                 }
                DB::commit();

                $progressBar->advance();
             }

           
        } catch (\Exception $e) {
            DB::rollBack();
            $this->info($e->getMessage());
        }

        $progressBar->finish();
        $this->info("\n..............................");
        $this->info("Wilayah Berhasil di Fetching!");
        $this->info("\n..............................");
        $this->info("OK");
    }

    private function getDataprovince($url,$token){
        $response = $this->client->request('POST', config('services.emis.endpoint').$url,[
                'http_errors' => false,
                'headers' => [
                    'Authorization' => $token,
                ],
                'form_params' => [
                    'flag' => 'prop'
                ]
            ]);

          $response_data =  json_decode($response->getBody()->getContents())->data;
        return $response_data;
    }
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
     * Get Token for getting data in emis
     *
     * @return mixed
     */
    private function getToken()
    {

        $response = $this->client->request('POST', config('services.emis.endpoint').'/GetToken', [
            'http_errors' => false,

            'form_params' => [
                'username' => 'user-pontren',
                'password' => '@123456'
            ]
        ]);

        $response_data = $response->getBody()->getContents();

        return $response_data;
    }
}
