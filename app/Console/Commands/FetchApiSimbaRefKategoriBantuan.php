<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Repositories\{
    SimbaKategoriBantuanProvinsiRepository,
    SimbaKategoriBantuanRepository,
    SimbaTahapBantuanProvinsiRepository,
    SimbaTahapBantuanRepository,
    SimbaProposalRepository,
    JenisLembagaRepository
};
use DB;
class FetchApiSimbaRefKategoriBantuan extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fetch:apisimbarefkategoribantuan';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';
    public function __construct(
    SimbaKategoriBantuanProvinsiRepository $kategori_bantuan_provinsi,
    SimbaKategoriBantuanRepository $kategori_bantuan,
    SimbaTahapBantuanProvinsiRepository $tahap_bantuan_provinsi,
    SimbaTahapBantuanRepository $tahap_bantuan,
    SimbaProposalRepository $simba_proposal,
    JenisLembagaRepository $jenis_lembaga
    )
    {
        $this->kategori_bantuan_provinsi = $kategori_bantuan_provinsi;
        $this->kategori_bantuan = $kategori_bantuan;
        $this->tahap_bantuan_provinsi = $tahap_bantuan_provinsi;
        $this->tahap_bantuan = $tahap_bantuan;
        $this->simba_proposal = $simba_proposal;
        $this->jenis_lembaga = $jenis_lembaga;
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
          
            $count = 1;
            $progressBar = $this->output->createProgressBar($count);
            $progressBar->start();
            $data_kategori_bantuan = json_decode(json_encode($this->getDataRefKategoriBantuan()), true)['response'] ;
            // print_r($data_kategori_bantuan);
            if ($data_kategori_bantuan['code'] == 200) {
                foreach ($data_kategori_bantuan['data'] as $key => $value) {
                    $pecah = explode('|',$value['nama_jenis_lembaga']);
                    array_pop($pecah);
                    $jenis_lembaga_id = cek_jenis_lembaga($pecah);
                    $ref_simba_kategori_bantuan = [
                        'id' => $value['id'],
                        'kategori_bantuan' => $value['kategori_bantuan'],
                        'jenis_lembaga_id' => $jenis_lembaga_id,
                        'nama_jenis_lembaga' => $value['nama_jenis_lembaga'],
                        'kuota' => $value['kuota'],
                        'pagu_total' => $value['pagu_total'],
                        'pagu_per_lembaga' => $value['pagu_per_lembaga'],
                        'tanggal_buka' => $value['tanggal_buka'],
                        'tanggal_tutup' => $value['tanggal_tutup'],
                        'pencairan_di' => $value['pencairan_di']
                    ];
                    $cek_kategori_bantuan = $this->kategori_bantuan->find($value['id']);
                    if ($cek_kategori_bantuan) {
                        $cek_kategori_bantuan->update($ref_simba_kategori_bantuan);
                        $cek_bantuan_tahap = $this->tahap_bantuan->whereBy('bantuan_id',$cek_kategori_bantuan->id);
                        $cek_kategori_bantuan_provinsi = $this->kategori_bantuan_provinsi->whereBy('kategori_bantuan_id',$cek_kategori_bantuan->id);
                        if ($value['m_tahap'] != null) {
                            // dd('w');
                            $cek_bantuan_tahap->delete();
                            foreach ($value['m_tahap'] as $key_tahap_bantuan => $value_tahap_bantuan) {
                                $tahap_bantuan = [
                                    'bantuan_id' => $cek_kategori_bantuan->id,
                                    'nama_tahap' => $value_tahap_bantuan['nama_tahap'],
                                    'tgl_buka' => $value_tahap_bantuan['tgl_buka'],
                                    'tgl_tutup' => $value_tahap_bantuan['tgl_tutup'],
                                    'batas_tanggal_verifikasi' => $value_tahap_bantuan['batas_tanggal_verifikasi'],
                                    'batas_tanggal_revisi' => $value_tahap_bantuan['batas_tanggal_revisi']
                                ];
                                $this->tahap_bantuan->create($tahap_bantuan);
                            }
                        }else{
                            foreach ($value['m_tahap'] as $key_tahap_bantuan => $value_tahap_bantuan) {
                                $tahap_bantuan = [
                                    'bantuan_id' => $cek_kategori_bantuan->id,
                                    'nama_tahap' => $value_tahap_bantuan['nama_tahap'],
                                    'tgl_buka' => $value_tahap_bantuan['tgl_buka'],
                                    'tgl_tutup' => $value_tahap_bantuan['tgl_tutup'],
                                    'batas_tanggal_verifikasi' => $value_tahap_bantuan['batas_tanggal_verifikasi'],
                                    'batas_tanggal_revisi' => $value_tahap_bantuan['batas_tanggal_revisi']
                                ];
                                $this->tahap_bantuan->create($tahap_bantuan);
                            }
                        }
                        if ($value['m_bantuan_provinsi'] != null) {
                            foreach ($cek_kategori_bantuan_provinsi->get() as $key => $value) {
                                $cek_bantuan_tahap_provinsi = $this->tahap_bantuan_provinsi->whereBy('bantuan_provinsi_id',$value['id']);
                                $cek_bantuan_tahap_provinsi->delete();

                            }
                            $cek_kategori_bantuan_provinsi->delete();
                            foreach ($value['m_bantuan_provinsi'] as $key_bantuan_provinsi => $value_bantuan_provinsi) {
                                $bantuan_provinsi = [
                                    'kategori_bantuan_id' => $cek_kategori_bantuan->id,
                                    'provinsi_id' => $value_bantuan_provinsi['provinsi_id'],
                                    'kuota' => $value_bantuan_provinsi['kuota'],
                                    'tanggal_pengumuman' => $value_bantuan_provinsi['tanggal_pengumuman']
                                ];
                                $data_kategori_bantuan_provinsi =  $this->kategori_bantuan_provinsi->create($bantuan_provinsi);

                                if ($value_bantuan_provinsi['m_tahap_provinsi'] != null) {
                                    foreach ($value_bantuan_provinsi['m_tahap_provinsi'] as $key_bantuan_tahap_provinsi => $value_bantuan_tahap_provinsi) {
                                        $tahap_bantuan_provinsi = [
                                            'bantuan_provinsi_id' =>  $data_kategori_bantuan_provinsi->id,
                                            'nama_tahap' => $value_bantuan_tahap_provinsi['nama_tahap'], 
                                            'tgl_buka' => $value_bantuan_tahap_provinsi['tgl_buka'], 
                                            'tgl_tutup' => $value_bantuan_tahap_provinsi['tgl_tutup'], 
                                            'batas_tanggal_verifikasi' => $value_bantuan_tahap_provinsi['batas_tanggal_verifikasi'], 
                                            'batas_tanggal_revisi' => $value_bantuan_tahap_provinsi['batas_tanggal_revisi'], 
                                        ];
                                        $this->tahap_bantuan_provinsi->create($tahap_bantuan_provinsi);
                                    }
                                }
                            }
                        }
                    }else{
                        $kategori_bantuan_data = $this->kategori_bantuan->create($ref_simba_kategori_bantuan);
                        if ($value['m_tahap'] != null) {
                            foreach ($value['m_tahap'] as $key_tahap_bantuan => $value_tahap_bantuan) {
                                $tahap_bantuan = [
                                    'bantuan_id' => $kategori_bantuan_data->id,
                                    'nama_tahap' => $value_tahap_bantuan['nama_tahap'],
                                    'tgl_buka' => $value_tahap_bantuan['tgl_buka'],
                                    'tgl_tutup' => $value_tahap_bantuan['tgl_tutup'],
                                    'batas_tanggal_verifikasi' => $value_tahap_bantuan['batas_tanggal_verifikasi'],
                                    'batas_tanggal_revisi' => $value_tahap_bantuan['batas_tanggal_revisi']
                                ];
                                $this->tahap_bantuan->create($tahap_bantuan);
                            }
                        }
                        if ($value['m_bantuan_provinsi'] != null) {
                            foreach ($value['m_bantuan_provinsi'] as $key_bantuan_provinsi => $value_bantuan_provinsi) {
                                $bantuan_provinsi = [
                                    'kategori_bantuan_id' => $kategori_bantuan_data->id,
                                    'provinsi_id' => $value_bantuan_provinsi['provinsi_id'],
                                    'kuota' => $value_bantuan_provinsi['kuota'],
                                    'tanggal_pengumuman' => $value_bantuan_provinsi['tanggal_pengumuman']
                                ];
                                $data_kategori_bantuan_provinsi =  $this->kategori_bantuan_provinsi->create($bantuan_provinsi);
                                if ($value_bantuan_provinsi['m_tahap_provinsi'] != null) {
                                    foreach ($value_bantuan_provinsi['m_tahap_provinsi'] as $key_bantuan_tahap_provinsi => $value_bantuan_tahap_provinsi) {
                                        $tahap_bantuan_provinsi = [
                                            'bantuan_provinsi_id' =>  $data_kategori_bantuan_provinsi->id,
                                            'nama_tahap' => $value_bantuan_tahap_provinsi['nama_tahap'], 
                                            'tgl_buka' => $value_bantuan_tahap_provinsi['tgl_buka'], 
                                            'tgl_tutup' => $value_bantuan_tahap_provinsi['tgl_tutup'], 
                                            'batas_tanggal_verifikasi' => $value_bantuan_tahap_provinsi['batas_tanggal_verifikasi'], 
                                            'batas_tanggal_revisi' => $value_bantuan_tahap_provinsi['batas_tanggal_revisi'], 
                                        ];
                                        $this->tahap_bantuan_provinsi->create($tahap_bantuan_provinsi);
                                    }
                                }
                            }
                        }
                    }
                    DB::commit();
                    $progressBar->advance();
                }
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

       /**
     * Get token from Ustadzkita services
     *
     * @return string
     */
   /**

     * @return mixed
     */
    private function getDataRefKategoriBantuan()
    {
        $response = $this->client->request('GET', config('services.simba.endpoint').'/data-bantuan/ref_kategori_bantuan', [
            'http_errors' => false,
            'headers' => [
                'Authorization' => 'Bearer ' . 'e0366c44-dfd9-4d01-a770-18c5527b334f'
            ]
        ]);
        $response_data =  [
            'status' =>    $response->getStatusCode(),
            'response' =>   json_decode($response->getBody()->getContents())
        ];
        return $response_data;
    }
}
