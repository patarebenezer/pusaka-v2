<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;


use App\Repositories\{
    JenisLembagaRepository,
    LembagaRepository,
    JenjangRepository
};
class SyncLembagaToJenjang extends Command
{

  
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:lembaga_jenislembagaid {jenis_lembaga}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';
    public function __construct(
        JenisLembagaRepository $jenis_lembaga,
        LembagaRepository $lembaga,
        JenjangRepository $jenjang
    ) {
        $this->jenis_lembaga = $jenis_lembaga;
        $this->lembaga = $lembaga;
        $this->jenjang = $jenjang;
        $this->client =  new \GuzzleHttp\Client();
        parent::__construct();

    }
    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // return 0;
        $this->info("\n.Processing.....");
        
        $jenis_lembaga = $this->argument('jenis_lembaga');
        $lembaga = $this->lembaga->getByJenisLembagaId($jenis_lembaga);

        $count = count($lembaga);
        $progressBar = $this->output->createProgressBar($count);
        $progressBar->start();
        foreach ($lembaga as $key => $value) {
               $jenjang = $this->jenjang->whereBy('jenis_lembaga_id',$value['jenis_lembaga_id']);
                foreach ($jenjang as $key_jenjang => $value_jenjang) {
                   if ($value['jenjang_id'] == $value_jenjang['urutan'] ) {
                       $this->lembaga->update(['jenjang_id' => $value_jenjang['id']],$value['id']);
                   }
                }

                $progressBar->advance();
        }
        $this->info("\n..............................");
        $this->info("Lembaga berhasil di sesuaikan dengan jenjang ");
        $this->info("\n..............................");
        $this->info("OK");


         
    }
}
