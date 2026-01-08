<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Masjid;
use App\Models\Provinsi;
use App\Models\Kabupaten;

class GetProvKabIdMasjid implements ShouldQueue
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
                $provId = Provinsi::where('nama_provinsi', 'like', '%' . $k->nama_provinsi . '%')->first();
                $kabId  = Kabupaten::where('nama_kabupaten', 'like', '%' . $k->nama_kabupaten . '%')->first();

                if($provId!=null&&$kabId!=null){
                    Masjid::where('id',$k->id)->update(
                        [
                            'provinsi_id' => $provId->id,
                            'kabupaten_id' => $kabId->id
                        ]
                    );
                }          
            }
        }
}
