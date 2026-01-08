<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\TempatIbadah;
use Illuminate\Support\Facades\Http;

class GetLatLongTempatIbadahJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $data;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        foreach ($this->data as $k) {

            if ($k->alamat!=""||$k->alamat!="-"||$k->nama_tempat_ibadah!="-") {

                $endpoint = $this->endpoint($k->nama_tempat_ibadah . ' , ' .$k->alamat . ' , ' . $k->nama_kabupaten . ' , ' . $k->nama_provinsi);

                try {

                    $response = Http::retry(5, 100)->timeout(20)->get($endpoint);
        
                    if ($response->clientError()) {
                        return ;
                    }

                    $toArray = json_decode($response->getBody(), TRUE);

                    if($toArray['status'] == 'OK'){
                
                        $getResult = $toArray['results'][0]['geometry']['location'];
                        $lat = $getResult['lat'];
                        $lng = $getResult['lng'];
    
                        TempatIbadah::where('id',$k->id)->update(
                            [
                                'latitude' => $lat ,
                                'longitude' => $lng
                            ]
                        );
                    }
                
                } catch(\Exception  $e)
                {
                    return;
                }
               
            }
        }
    }

    /**
     * Function to set template end point api geocode maps with key maps 
     * @param string $alamat
     *
     * @return string
    */
    public function endpoint($alamat){
        return "https://maps.googleapis.com/maps/api/geocode/json?address=".urlencode($alamat)."&key=AIzaSyDJVJyY0mths9inBpJ4ZAueiNkWvXHaAMk";
    }
}
