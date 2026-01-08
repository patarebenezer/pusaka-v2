<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use GuzzleHttp\Client;

use App\Repositories\{
    SiswaRepository,
    JenisLembagaRepository,
    LembagaRepository,
    ProvinsiRepository,
    LogSyncEmisSiswaRepository

};
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class FetchApiEmisSiswa extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fetch:apiemissiswa';


    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';
    public function __construct(
        SiswaRepository $siswa,
        JenisLembagaRepository $jenis_lembaga,
        LembagaRepository $lembaga,
        ProvinsiRepository $provinsi,
        LogSyncEmisSiswaRepository $log_sync_siswa


    ) {
        $this->siswa = $siswa;
        $this->jenis_lembaga = $jenis_lembaga;
        $this->lembaga = $lembaga;
        $this->provinsi = $provinsi;
        $this->log_sync_siswa = $log_sync_siswa;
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
            $data_jenis_lembaga = $this->jenis_lembaga->all()->toArray();
            foreach ($data_jenis_lembaga as $key_jenis_lembaga => $value_jenis_lembaga) {
                $data_lembaga = $this->lembaga->getByJenisLembagaId($value_jenis_lembaga['id'])->toArray();
                foreach ($data_lembaga as $key_lembaga => $value_lembaga) {
                        $status = $this->getDataSiswa($value_lembaga['lembaga_profile_id'],$value_jenis_lembaga['jenis_lembaga'], '/Santri', $token)->getStatusCode();
                        // print_r($status);
                        if ($status == 200) {
                            $data_siswa = json_decode(json_encode(json_decode($this->getDataSiswa($value_lembaga['lembaga_profile_id'],$value_jenis_lembaga['jenis_lembaga'], '/Santri', $token)->getBody()->getContents())->data), true);
                            $count = count($data_siswa);
                            $lembaga = $value_lembaga['id'];

                            $progressBar = $this->output->createProgressBar($count);
                            $this->info("\r\n.................Information..............................");
                            $this->info("\r\n Siswa/Santri");
                            $this->info("\r\n Status :$status");
                            $this->info("\r\n Provinsi :". $this->provinsi->findBy('id',$value_lembaga['provinsi_id'])->first()->nama_provinsi);
                            $this->info("\r\n Jenis Lembaga :".$value_jenis_lembaga['jenis_lembaga']);
                            $this->info("\r\n Lembaga :".$value_lembaga['nama_lembaga']);
                            
                            $progressBar->start();
                            $cek_siswa_by_lembaga = $this->siswa->getByLembaga($lembaga);
                            // dd($cek_siswa_by_lembaga);
                            if ($cek_siswa_by_lembaga != null) {
                                    $this->siswa->deleteByLembaga($lembaga);
                            }
                            foreach ($data_siswa as $key_siswa => $value_siswa) {
                                $data[] = [
                                    'lembaga_id'  => $value_lembaga['id'],
                                    'siswa_id'  => $value_siswa['siswa_id'],
                                    'pp_nsm'  => $value_siswa['pp_nsm'],
                                    'nik'  => null,
                                    'nisn'  => $value_siswa['nisn'],
                                    'nama_siswa'  => $value_siswa['nama_siswa'],
                                    'jenis_kelamin'  => $value_siswa['gender'],
                                    'tanggal_lahir'  => $value_siswa['tgl_lhr'],
                                    'alamat'  => null,
                                    'no_hp_siswa'  => $value_siswa['no_hp_siswa'],
                                    'nama_lembaga'  => $value_siswa['nama_lembaga'],
                                    'kelas'  => $value_siswa['kelas'],
                                    'telp_ayah'  => null,
                                    'tempat_lahir'  => $value_siswa['tmt_lahir'],
                                    'nama_ibu'  => $value_siswa['nama_ibu'],
                                    'nama_ayah'  => $value_siswa['nama_ayah'],
                                    'nama_wali'  => $value_siswa['nama_wali']
                                ];
                                $progressBar->advance();
                            }
                                $chunk = array_chunk($data,30);
                                        foreach ($chunk as $key => $value) {
                                            $this->siswa->insertMultiData($chunk[$key]);
                                            DB::commit();
                                        }
                                $data = [];

                            $this->info("\r\n................./Information..............................");
                            $this->info("\r\n\r\n");
                        }
                    // }else{
                    //     if (Carbon::parse($cek_log_siswa->tgl_sync) > Carbon::parse($cek_log_siswa->tgl_sync)->addMonth(3)) {
                    //         if ($status == 200) {
                    //             $data_siswa = json_decode(json_encode(json_decode($this->getDataSiswa($value_lembaga['lembaga_profile_id'],$value_jenis_lembaga['jenis_lembaga'], '/Santri', $token)->getBody()->getContents())->data), true);
                    //             $count = count($data_siswa);
                    //             $progressBar = $this->output->createProgressBar($count);
                    //             $this->info("\r\n.................Information..............................");
                    //             $this->info("\r\n Siswa/Santri");
                    //             $this->info("\r\n Status :$status");
                    //             $this->info("\r\n Provinsi :". $this->provinsi->findBy('id',$value_lembaga['provinsi_id'])->first()->nama_provinsi);
                    //             $this->info("\r\n Jenis Lembaga :".$value_jenis_lembaga['jenis_lembaga']);
                    //             $this->info("\r\n Lembaga :".$value_lembaga['nama_lembaga']);
                                
                    //             $progressBar->start();
        
                    //             foreach ($data_siswa as $key_siswa => $value_siswa) {
                    //                 $cek = $this->siswa->getBySiswaId($value_siswa['siswa_id']);
                    //                 $data = [
                    //                     'lembaga_id'  => $value_lembaga['id'],
                    //                     'siswa_id'  => $value_siswa['siswa_id'],
                    //                     'pp_nsm'  => $value_siswa['pp_nsm'],
                    //                     'nik'  => null,
                    //                     'nisn'  => $value_siswa['nisn'],
                    //                     'nama_siswa'  => $value_siswa['nama_siswa'],
                    //                     'jenis_kelamin'  => $value_siswa['gender'],
                    //                     'tanggal_lahir'  => $value_siswa['tgl_lhr'],
                    //                     'alamat'  => null,
                    //                     'no_hp_siswa'  => $value_siswa['no_hp_siswa'],
                    //                     'nama_lembaga'  => $value_siswa['nama_lembaga'],
                    //                     'kelas'  => $value_siswa['kelas'],
                    //                     'telp_ayah'  => null,
                    //                     'tempat_lahir'  => $value_siswa['tmt_lahir'],
                    //                     'nama_ibu'  => $value_siswa['nama_ibu'],
                    //                     'nama_ayah'  => $value_siswa['nama_ayah'],
                    //                     'nama_wali'  => $value_siswa['nama_wali']
                    //                 ];
                    //                 if ($cek != null) {
                    //                     $cek->update($data);
                    //                 } else {
                    //                     $this->siswa->create($data);
                    //                 }
                    //                 $progressBar->advance();
                    //                 DB::commit();
                    //             }
                    //             $this->info("\r\n................./Information..............................");
                    //             $this->log_sync_siswa->create([
                    //                 'lembaga_id' => $value_lembaga['id'],
                    //                 'status' => 1,
                    //                 'tgl_sync' => Carbon::now(),
                    //                 'jenis_lembaga' => $value_jenis_lembaga['jenis_lembaga']
                    //             ]);
                    //             $this->info("\r\n\r\n");
                    //         }
                    //     }
                    // }
                }
            }
        } catch (\Exception $e) {
            DB::rollBack();
            $this->info($e->getMessage());
        }

        $progressBar->finish();
        $this->info("\n..............................");
        $this->info("Siswa Berhasil di Fetching Sekaligus Mengupdate");
        $this->info("\n..............................");
        $this->info("OK");
    }
    /**
     * Get data siswa from emis api 
     *
     * @param String $lembaga_profile_id
     * @param String $group_data
     * @param String $url
     * @param String $token
     * @return mixed
     */
    private function getDataSiswa(String $lembaga_profile_id,String $group_data,String $url,String $token)
    {
        $response = $this->client->request('POST', config('services.emis.endpoint') . $url, [
            'http_errors' => false,
            'headers' => [
                'Authorization' => $token
                // 'Content-Type'     => 'application/json',
            ],
            'form_params' => [
                'lembaga_profile_id' => $lembaga_profile_id,
                'group_data' => $group_data,
                'page' => 1,
                'limit' => 9999999,
            ]
        ]);

        $response_data =  $response;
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
                'username' => 'user-sidar',
                'password' => '@Sid4r'
            ]
        ]);

        $response_data = $response->getBody()->getContents();

        return $response_data;
    }
}
