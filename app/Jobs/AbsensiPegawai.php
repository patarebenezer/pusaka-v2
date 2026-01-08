<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use App\Repositories\{
    LogPresensiRepository
};
use App\Models\LogHitPresensi;
use Session;
use Illuminate\Http\Request;

class AbsensiPegawai implements ShouldQueue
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
 
        date_default_timezone_set("Asia/Jakarta");

        $hitAPI = Http::withToken($this->data['tokenPegawai'])->get(config('services.simpeg.endpoint_mobile') . "/home/absen/{$this->data['ipWifi']}?LAT={$this->data['latitude']}&LON={$this->data['longitude']}");

        $bodyData = $hitAPI->getBody();
        $msg = json_decode($bodyData, true)['message'];
                
        if($hitAPI->getStatusCode()!=200){

            $logHit = new LogHitPresensi;
            $logHit->nip = $this->data['nip'];
            $logHit->status = 'gagal';
            $logHit->keterangan = $msg;
            $logHit->save();

        }else{

            $logHit = new LogHitPresensi;
            $logHit->nip = $this->data['nip'];
            $logHit->status = 'sukses';
            $logHit->keterangan = $msg;
            $logHit->save();

            $presensi = LogPresensiRepository::masuk();

            if ($presensi) {
    
                if(strtotime(now()) >= strtotime(date('Y-m-d 16:00:00'))) {
                    
                    $attributes = [
                        'keluar' => now()
                    ];
    
                    LogPresensiRepository::update($attributes, $presensi->id);
    
                } 
                        
            } else {
                        
                $attributes = [
                    'nip' => $this->data['nip'],
                    'masuk' => now(),
                    'keluar' => null,
                    'keterangan' => $hitAPI['status'],
                    'latitude' => $request->latitude,
                    'longitude' => $request->longitude
                ];
                LogPresensiRepository::create($attributes);
                        
            }

        }

       

    }

}
