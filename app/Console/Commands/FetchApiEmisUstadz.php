<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use GuzzleHttp\Client;

use App\Repositories\{
    PendidikRepository,
    JenisLembagaRepository,
    LembagaRepository,
    ProvinsiRepository,
    LogSyncEmisPendidikRepository
};
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class FetchApiEmisUstadz extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fetch:apiemisustadz';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';
    public function __construct(
        PendidikRepository $pendidik,
        JenisLembagaRepository $jenis_lembaga,
        LembagaRepository $lembaga,
        ProvinsiRepository $provinsi,
        LogSyncEmisPendidikRepository $log_sync_pendidik
    ) {
        $this->jenis_lembaga = $jenis_lembaga;
        $this->lembaga = $lembaga;
        $this->pendidik = $pendidik;
        $this->provinsi = $provinsi;
        $this->log_sync_pendidik = $log_sync_pendidik;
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
                       
                            $status = $this->getDataUstadzEmis($value_lembaga['lembaga_profile_id'],$value_jenis_lembaga['jenis_lembaga'], '/Ustadz', $token)->getStatusCode();
                            if ($status == 200) {
                                $data_ustadz = json_decode(json_encode(json_decode($this->getDataUstadzEmis($value_lembaga['lembaga_profile_id'],$value_jenis_lembaga['jenis_lembaga'], '/Ustadz', $token)->getBody()->getContents())->data), true);
                                $count = count($data_ustadz);
                                $lembaga = $value_lembaga['id'];

                                $progressBar = $this->output->createProgressBar($count);
                                
                                $this->info("\r\n.................Information..............................");
                                $this->info("\r\n Pendidik/Ustadz");
                                $this->info("\r\n Status :$status");
                                $this->info("\r\n Provinsi :". $this->provinsi->findBy('id',$value_lembaga['provinsi_id'])->first()->nama_provinsi);
                                $this->info("\r\n Jenis Lembaga :" .$value_jenis_lembaga['jenis_lembaga']);
                                $this->info("\r\n Lembaga :" . $value_lembaga['nama_lembaga']);
                                $progressBar->start();
                                $cek_pendidik_by_lembaga = $this->pendidik->getByLembaga($lembaga);
                                if ($cek_pendidik_by_lembaga != null) {
                                        $this->pendidik->deleteByLembaga($lembaga);
                                }
                                foreach ($data_ustadz as $key_ustadz => $value_ustadz) {
                                    $data[] = [
                                        'lembaga_id'  => $value_lembaga['id'],
                                        'ustadz_profil_id'  => $value_ustadz['ustadz_profil_id'],
                                        'nik'  => $value_ustadz['nik'],
                                        'nama_lengkap'  => $value_ustadz['nama_lengkap'],
                                        'jenis_kelamin'  => $value_ustadz['gender'],
                                        'tanggal_lahir'  => null,
                                        'tempat_lahir'  => null,
                                        'alamat'  => null,
                                        'lokasi_mengajar'  => null,
                                        'pp_nsm'  => $value_ustadz['pp_nsm'],
                                        'nama_lembaga'  => $value_ustadz['nama_lembaga'],
                                        'no_hp'  => $value_ustadz['no_hp'],
                                        'pendidikan_terakhir'  => $value_ustadz['pendidikan_terakhir'],
                                        'no_sk_tmt'  => null,
                                        'status'  => null,
                                        'sertifikasi'  => null,
                                        'email'  => null,
                                    ];
                                    $progressBar->advance();
                                }
                                        $chunk = array_chunk($data,20);
                                        foreach ($chunk as $key => $value) {
                                            $this->pendidik->insertMultiData($chunk[$key]);
                                            DB::commit();
                                        }
                                $data = [];

                                $this->info("\r\n................./Information..............................");
                                $this->info("\r\n\r\n");
                            }
                }
            }
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->info($e->getMessage());
        }
        // $progressBar->finish();
        $this->info("\n..............................");
        $this->info("Ustadz Berhasil di Fetching Sekaligus Mengupdate");
        $this->info("\n..............................");
        $this->info("OK");
    }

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
    private function getDataUstadzEmis($lembaga_profile_id, $group_data, $url, $token)
    {
        $response = $this->client->request('POST', config('services.emis.endpoint'). $url, [
            'http_errors' => false,
            'headers' => [
                'Authorization' => $token
            ],
            'form_params' => [
                'lembaga_profile_id' => $lembaga_profile_id,
                'group_data' => $group_data,
                'page' => 1,
                'limit' => 9999999
            ]
        ]);
        $response_data =  $response;


        return $response_data;
    }
    
}
