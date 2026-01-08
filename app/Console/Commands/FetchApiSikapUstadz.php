<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Repositories\{
    PendidikRepository,
    JenisLembagaRepository,
    LembagaRepository,
    RiwayatPendidikanRepository,
    JenjangRepository,
};
use Illuminate\Support\Facades\DB;

class FetchApiSikapUstadz extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fetch:apisikapustadz';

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
        RiwayatPendidikanRepository $riwayat_pendidikan,
        JenjangRepository $ref_jenjang
    ) {
        $this->jenis_lembaga = $jenis_lembaga;
        $this->lembaga = $lembaga;
        $this->pendidik = $pendidik;
        $this->riwayat_pendidikan = $riwayat_pendidikan;
        $this->ref_jenjang = $ref_jenjang;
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
            $data_ustadz = $this->pendidik->all();
            $token = json_decode(json_encode(json_decode($this->getToken())->data), true)['token'];
            $this->info("\n.Processing.....");
            foreach ($data_ustadz as $key => $value) {
                $dataApi =  $this->getDataUstadzSikap($value['nik'], $token);
                if ($dataApi['status'] == 200) {
                    $data = json_decode($dataApi['response']);

                    if (!is_null($data)) {
                        $cek_ustadz = $this->pendidik->getByPendidikNik($value['nik']);
                        $data_pendidik = [
                            'nik'  => $data->data->pendidik->nik,
                            'nama_lengkap'  => $data->data->pendidik->nama_lengkap,
                            'jenis_kelamin'  => $data->data->pendidik->jenis_kelamin,
                            'tanggal_lahir'  => $data->data->pendidik->tanggal_lahir == 0000 - 00 - 00 ? null : $data->data->pendidik->tanggal_lahir,
                            'tempat_lahir'  => $data->data->pendidik->tempat_lahir,
                            'alamat'  => $data->data->pendidik->alamat,
                            'nama_lembaga'  => $data->data->pendidik->nama_lembaga,
                            'no_hp'  => $data->data->pendidik->no_hp,
                            'no_sk_tmt'  => $data->data->pendidik->nomor_sk_tmt,
                            'status'  => $data->data->pendidik->status_pegawai,
                            'sertifikasi'  => $data->data->pendidik->is_sudah_sertifikasi,
                            'email'  => $data->data->pendidik->email,
                        ];
                        if ($cek_ustadz != null) {
                            $cek_riwayat = $data->data->riwayat_pendidikan;
                         
                            $count = 1;
                            $progressBar = $this->output->createProgressBar($count);
                            $this->info("\r\n.................Information..............................");
                            $this->info("\r\n id: ".$value['id']);
                            $this->info("\r\n NIK: " . $value['nik']);
                            $this->info("\r\n Nama Ustadz :" . $cek_ustadz->nama_lengkap);
                            
                            $cek_ustadz->update($data_pendidik);
                            if ($cek_riwayat) {
                                $jmla = json_decode($dataApi['response'],true)['data'];
                                $data_riwayat = $this->riwayat_pendidikan->getByPendidikId($cek_ustadz->id);

                                if (is_null($data_riwayat)) {
                                    foreach ($cek_riwayat as $key => $value) {
                                        if (strpos($value->jenjang, '/') !== false) {
                                            $data_jenjang = explode('/', $value->jenjang);
                                            if (end($data_jenjang) == 'Wustha') {
                                                $data_jenjang = 'Wustho';
                                            } else {
                                                $data_jenjang = end($data_jenjang);
                                            }
                                            $jenjang = $this->ref_jenjang->getByDesc($data_jenjang)->id;
                                        } else {
                                            $jenjang = $value->jenjang;
                                        }
                                        $this->riwayat_pendidikan->create([
                                            'pendidik_id' => $cek_ustadz->id,
                                            'jenjang_id' => $jenjang,
                                            'nama_lembaga' => $value->nama_lembaga,
                                            'prodi' => $value->prodi,
                                            'tahun_masuk' => $value->tahun_masuk,
                                            'tahun_lulus' => $value->tahun_lulus,
                                            'path_ijazah' => $value->ijazah_path
                                        ]);
                                    }
                                } else {
                                    if (count($jmla['riwayat_pendidikan']) != count($data_riwayat)) {
                                        $this->riwayat_pendidikan->getByPendidikIdDelete($cek_ustadz->id);
                                        foreach ($cek_riwayat as $key => $value) {
                                            if (strpos($value->jenjang, '/') !== false) {
                                                $data_jenjang = explode('/', $value->jenjang);
                                                if (end($data_jenjang) == 'Wustha') {
                                                    $data_jenjang = 'Wustho';
                                                } else {
                                                    $data_jenjang = end($data_jenjang);
                                                }
                                                $jenjang = $this->ref_jenjang->getByDesc($data_jenjang)->id;
                                            } else {
                                                $jenjang = $value->jenjang;
                                            }
                                            $this->riwayat_pendidikan->create([
                                                'pendidik_id' => $cek_ustadz->id,
                                                'jenjang_id' => $jenjang,
                                                'nama_lembaga' => $value->nama_lembaga,
                                                'prodi' => $value->prodi,
                                                'tahun_masuk' => $value->tahun_masuk,
                                                'tahun_lulus' => $value->tahun_lulus,
                                                'path_ijazah' => $value->ijazah_path
                                            ]);
                                        }
                                    } else {
                                        foreach ($data_riwayat as $key => $value) {
                                            if (strpos($jmla['riwayat_pendidikan'][0]['jenjang'], '/') !== false) {
                                                $data_jenjang = explode('/', $jmla['riwayat_pendidikan'][0]['jenjang']);
                                                if (end($data_jenjang) == 'Wustha') {
                                                    $data_jenjang = 'Wustho';
                                                } else {
                                                    $data_jenjang = end($data_jenjang);
                                                }
                                                $jenjang = $this->ref_jenjang->getByDesc($data_jenjang)->id;
                                            } else {
                                                $jenjang = $jmla['riwayat_pendidikan'][0]['jenjang'];
                                            }
                                            $datas = 
                                            [
                                                'pendidik_id' => $cek_ustadz->id,
                                                'jenjang_id' => $jenjang,
                                                'nama_lembaga' => $jmla['riwayat_pendidikan'][$key]['nama_lembaga'],
                                                'prodi' => $jmla['riwayat_pendidikan'][$key]['prodi'],
                                                'tahun_masuk' => $jmla['riwayat_pendidikan'][$key]['tahun_masuk'],
                                                'tahun_lulus' => $jmla['riwayat_pendidikan'][$key]['tahun_lulus'],
                                                'path_ijazah' => $jmla['riwayat_pendidikan'][$key]['ijazah_path'],
                                            ];
                                            // print_r($datas);
                                            $this->riwayat_pendidikan->updateById($value['id'],$datas);
                                        }
                                    }
                                }
                            }
                        }

                        $progressBar->advance();

                        DB::commit();

                        $this->info("\r\n................./Information..............................");

                        $this->info("\r\n\r\n");
                    }
                }
            }
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->info($e->getMessage());
        }
        $progressBar->finish();
        $this->info("\n..............................");
        $this->info("Ustadz Berhasil di sinkron kan dengan SIKAP");
        $this->info("\n..............................");
        $this->info("OK");
    }

    /**
     * untuk update profile ustadz setelah di fetch dari emis berdasarkan nik
     *
     * @param String $nik
     * @param String $token
     * @return mixed
     */
    private function getDataUstadzSikap($nik, $token)
    {
        $response = $this->client->request('POST', config('services.sikap.endpoint') . '/asatidz-getprofil', [
            'http_errors' => false,
            'headers' => [
                'Authorization' => 'Bearer ' . $token
                // 'Content-Type'     => 'application/json',
            ],
            'form_params' => [
                'nik' => $nik
            ]
        ]);
        $response_data =  [
            'status' =>    $response->getStatusCode(),
            'response' =>   $response->getBody()->getContents()
        ];


        return $response_data;
    }
    /**
     * Function Mengambil Token Authorization dari Sikap
     *
     * @return mixed
     */
    private function getToken()
    {

        $response = $this->client->request('POST', config('services.sikap.endpoint') . '/login', [
            'http_errors' => false,
            'form_params' => [
                'no_akun' => 'api',
                'password' => 'api'
            ]
        ]);

        $response_data = $response->getBody()->getContents();

        return $response_data;
    }
}
