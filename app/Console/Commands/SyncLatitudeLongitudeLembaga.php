<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Repositories\{
    LembagaRepository,
};
use DB;
class SyncLatitudeLongitudeLembaga extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:lembaga_latitude';


    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';
    public function __construct(
        LembagaRepository $lembaga
    ) {
        $this->lembaga = $lembaga;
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
        $lembaga = DB::select("SELECT  *  from m_lembaga ml");
        $this->info("\n.Processing.....");
        

        $count = count($lembaga);
        $this->info($count);

        $progressBar = $this->output->createProgressBar($count);
        $progressBar->start();
        foreach ($lembaga as $key => $value) {
            if (strpos($value->latitude, "’") !== false) {
               $value->latitude =  str_replace('’',"'",$value->latitude);
               $value->latitude =  str_replace("'","'",$value->latitude);
               $value->latitude =  str_replace("''",'"',$value->latitude);
               $value->latitude =  str_replace('”','"',$value->latitude);
               
            }
            if (strpos($value->longitude, "’") !== false) {
                $value->longitude =  str_replace('’',"'",$value->longitude);
                $value->longitude =  str_replace("'","'",$value->longitude);
                $value->longitude =  str_replace("''",'"',$value->longitude);
                $value->longitude =  str_replace('”','"',$value->longitude);
                
             }
            $value->longitude = preg_replace("/[^0-9.-]/", "", $value->longitude);
            $value->latitude = preg_replace("/[^0-9.-]/", "", $value->latitude);

            
                //----------------------------------------
                // Rumus
                // 
                // Convert 30 degrees 15 minutes and 50 seconds angle to decimal degrees:
                // 30° 15' 50"
                //  dd = d + m/60 + s/3600 
                //     = 30° + 15'/60 + 50"/3600 
                //     = 30.263888889°
                //----------------------------------------
                // DMS to DD Latitude
                  if (strpos($value->latitude, '°') !== false && strpos($value->latitude, "'") !== false &&  strpos($value->latitude, '"') !== false ) {
                    $derajat = filter_var(substr($value->latitude, 0, strpos($value->latitude, '°')), FILTER_SANITIZE_NUMBER_INT);   
                    $menit = filter_var(substr(substr($value->latitude, strpos($value->latitude, "°") + 1), 0, strpos(substr($value->latitude, strpos($value->latitude, "°") + 1), "'")), FILTER_SANITIZE_NUMBER_INT);   
                    $detik = filter_var(substr(substr($value->latitude, strpos($value->latitude, "'") + 1), 0, strpos(substr($value->latitude, strpos($value->latitude, "'") + 1), '"')), FILTER_SANITIZE_NUMBER_INT);   
                   
                    $degrees = (int)$derajat; 
                    $minutes =  (int)$menit/60;
                    $second =  (int)$detik/3600;
                    $dd_lat = $degrees + $minutes + $second ;
                  }elseif(strpos($value->latitude, '°') !== false && strpos($value->latitude, '"') !== false){
                    $derajat = filter_var(substr($value->latitude, 0, strpos($value->latitude, '°')), FILTER_SANITIZE_NUMBER_INT);   
                    $detik = filter_var(substr($value->latitude, strpos($value->latitude, "°")), FILTER_SANITIZE_NUMBER_INT);
               
                    $degrees = (int)$derajat; 
                    $second =  (int)$detik/3600;
                    $dd_lat = $degrees +  $second ;
                  }else{
                    $dd_lat = $value->latitude;
                  } 

                    // DMS to DD Longitude
                    if (strpos($value->longitude, '°') !== false && strpos($value->longitude, "'") !== false &&  strpos($value->longitude, '"') !== false ) {
                        $derajat = filter_var(substr($value->longitude, 0, strpos($value->longitude, '°')), FILTER_SANITIZE_NUMBER_INT);   
                        $menit = filter_var(substr(substr($value->longitude, strpos($value->longitude, "°") + 1), 0, strpos(substr($value->longitude, strpos($value->longitude, "°") + 1), "'")), FILTER_SANITIZE_NUMBER_INT);   
                        $detik = filter_var(substr(substr($value->longitude, strpos($value->longitude, "'") + 1), 0, strpos(substr($value->longitude, strpos($value->longitude, "'") + 1), '"')), FILTER_SANITIZE_NUMBER_INT);   
                       
                        $degrees = (int)$derajat; 
                        $minutes =  (int)$menit/60;
                        $second =  (int)$detik/3600;
                        $dd_long = $degrees + $minutes + $second ;
                      }elseif(strpos($value->longitude, '°') !== false && strpos($value->longitude, '"') !== false){
                        $derajat = filter_var(substr($value->longitude, 0, strpos($value->longitude, '°')), FILTER_SANITIZE_NUMBER_INT);   
                        $detik = filter_var(substr($value->longitude, strpos($value->longitude, "°")), FILTER_SANITIZE_NUMBER_INT);
                   
                        $degrees = (int)$derajat; 
                        $second =  (int)$detik/3600;
                        $dd_long = $degrees +  $second ;
                      }else{
                        $dd_long = $value->longitude;
                      } 
                  $this->lembaga->update(['latitude'=>$dd_lat,'longitude'=>$dd_long],$value->id);
                  $progressBar->advance();
    
        }
        $this->info("\n..............................");
        $this->info("Lembaga berhasil merubah latitude longitude to Decimal Degrees ");
        $this->info("\n..............................");
        $this->info("OK");

    }
}
