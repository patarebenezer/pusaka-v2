<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Repositories\{
    LogSyncSimbaProposalRepository,
    BantuanPontrenRepository,
    JenisLembagaRepository,
    LembagaRepository,
    SimbaProposalRepository,
    RefKategoriBantuanRepository
};
use DB;
use Carbon\Carbon;
class FetchApiSimbaBantuan extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fetch:apisimbabantuan';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';
    public function __construct(LogSyncSimbaProposalRepository $log_sync_simba_proposal,
    BantuanPontrenRepository $bantuan_pontren,
    JenisLembagaRepository $jenis_lembaga,
    LembagaRepository $lembaga,
    SimbaProposalRepository $proposal,
    RefKategoriBantuanRepository $kategori_bantuan)
    {
        $this->log_sync_simba_proposal = $log_sync_simba_proposal;
        $this->bantuan_pontren = $bantuan_pontren;
        $this->jenis_lembaga = $jenis_lembaga;
        $this->proposal = $proposal;
        $this->lembaga = $lembaga;
        $this->kategori_bantuan = $kategori_bantuan;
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
            $lembaga = $this->lembaga->all();
            foreach ($lembaga as $key_lembaga => $value_lembaga) {
                $cek_log = $this->log_sync_simba_proposal->findBy('nsm_atau_nspp',$value_lembaga['nsm']);
                if (!$cek_log) {
                    $data_proposal_bantuan = json_decode(json_encode($this->getDataBantuanByNSPP($value_lembaga['nsm'])), true);
                    if ($data_proposal_bantuan['status'] == 200 ) {
                        // print_r($data_proposal_bantuan['response']['data']);
                        $proposal_data = $this->proposal->whereBy('nspp',$value_lembaga['nsm'])->get();
                        if ($proposal_data->count() > 0) {
                            $proposal_data->delete();
                        }
                        foreach ($data_proposal_bantuan['response']['data'] as $key => $value) {
                            $this->proposal->create([
                               'nomor_pengajuan' => $value['nomor_pengajuan'],
                               'tanggal_pengajuan' => $value['tanggal_pengajuan'],
                               'status' => $value['status_name'],
                               'nspp' => $value['nspp'],
                               'pencairan_di' => $value['pencairan_di'],
                               'nama_tahap_pusat' => $value['nama_tahap_pusat'],
                               'tgl_buka_pusat' => $value['tgl_buka_pusat'],
                               'tgl_tutup_pusat' => $value['tgl_tutup_pusat'],
                               'batas_tanggal_verifikasi_pusat' => $value['batas_tanggal_verifikasi_pusat'],
                               'batas_tanggal_revisi_pusat' => $value['batas_tanggal_revisi_pusat'],
                               'nama_tahap_provinsi' => $value['nama_tahap_provinsi'],
                               'tgl_buka_provinsi' => $value['tgl_buka_provinsi'],
                               'tgl_tutup_provinsi' => $value['tgl_tutup_provinsi'],
                               'batas_tanggal_verifikasi_provinsi' => $value['batas_tanggal_verifikasi_provinsi'],
                               'batas_tanggal_revisi_provinsi' => $value['batas_tanggal_revisi_provinsi']
                           ]);
                            DB::commit();
                            $progressBar->advance();
                        }
                      
                        $this->log_sync_simba_proposal->create([
                            'nsm_atau_nspp' => $value_lembaga['nsm'], 
                            'status' => 1,
                            'tgl_sync' => Carbon::now(),
                         ]);
                    }
                }else{
                    if (Carbon::parse($cek_log->tgl_sync) > Carbon::parse($cek_log->tgl_sync)->addMonth(3)) {
                        $data_proposal_bantuan = json_decode(json_encode($this->getDataBantuanByNSPP($value_lembaga['nsm'])), true);
                        if ($data_proposal_bantuan['status'] == 200 ) {
                            // print_r($data_proposal_bantuan['response']['data']);
                            $proposal_data = $this->proposal->whereBy('nspp',$value_lembaga['nsm'])->get();
                            if ($proposal_data->count() > 0) {
                                $proposal_data->delete();
                            }
                            foreach ($data_proposal_bantuan['response']['data'] as $key => $value) {
                                $this->proposal->create([
                                   'nomor_pengajuan' => $value['nomor_pengajuan'],
                                   'tanggal_pengajuan' => $value['tanggal_pengajuan'],
                                   'status' => $value['status_name'],
                                   'nspp' => $value['nspp'],
                                   'pencairan_di' => $value['pencairan_di'],
                                   'nama_tahap_pusat' => $value['nama_tahap_pusat'],
                                   'tgl_buka_pusat' => $value['tgl_buka_pusat'],
                                   'tgl_tutup_pusat' => $value['tgl_tutup_pusat'],
                                   'batas_tanggal_verifikasi_pusat' => $value['batas_tanggal_verifikasi_pusat'],
                                   'batas_tanggal_revisi_pusat' => $value['batas_tanggal_revisi_pusat'],
                                   'nama_tahap_provinsi' => $value['nama_tahap_provinsi'],
                                   'tgl_buka_provinsi' => $value['tgl_buka_provinsi'],
                                   'tgl_tutup_provinsi' => $value['tgl_tutup_provinsi'],
                                   'batas_tanggal_verifikasi_provinsi' => $value['batas_tanggal_verifikasi_provinsi'],
                                   'batas_tanggal_revisi_provinsi' => $value['batas_tanggal_revisi_provinsi']
                               ]);
                                DB::commit();
                                $progressBar->advance();
                            }
                          
                            $this->log_sync_simba_proposal->create([
                                'nsm_atau_nspp' => $value_lembaga['nsm'], 
                                'status' => 1,
                                'tgl_sync' => Carbon::now(),
                             ]);
                        }
                    }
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

   private function getDataBantuanByNSPP($nspp)
   {

       $response = $this->client->request('POST', config('services.simba.endpoint').'/data-bantuan/proposal', [
           'http_errors' => false,
           'headers' => [
               'Authorization' => 'Bearer '.'e0366c44-dfd9-4d01-a770-18c5527b334f'
           ],
           'form_params' => [
               'nspp' => $nspp,
           ]
       ]);
       $response_data =  [
           'status' =>    $response->getStatusCode(),
           'response' =>   json_decode($response->getBody()->getContents())->data ?? null
       ];

       return $response_data;
   }
}
