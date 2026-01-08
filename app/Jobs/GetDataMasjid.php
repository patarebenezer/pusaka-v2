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
use Illuminate\Support\Facades\Http;

class GetDataMasjid implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $data;
    protected $tipe;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($data,$tipe)
    {
        $this->data = $data;
        $this->tipe = $tipe;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $masjid = $this->data;
        
        foreach ($masjid->data->data as $m) {

            $kabupatenFix = str_replace("Kab. ","",$m->kabupaten_kota);

            $prov = Provinsi::where('nama_provinsi', 'like', '%' . $m->provinsi . '%')->first() ?? null;
            $kab  = Kabupaten::where('nama_kabupaten', 'like', '%' . $kabupatenFix . '%')->first() ?? null;

            if($this->tipe=="Masjid"){

                Masjid::create(
                    [
                        'nama_masjid' => $m->nama_masjid,
                        'nama_provinsi' => $m->provinsi,
                        'nama_kabupaten' => $m->kabupaten_kota,
                        'alamat' => $m->alamat,
                        'provinsi_id' => $prov->id ?? null,
                        'kabupaten_id' => $kab->id ?? null,
                        'latitude' => $m->pos_latitude,
                        'longitude' => $m->pos_longitude,
                        'luas_tanah' => $m->luas_tanah,
                        'luas_bangunan' => $m->luas_bangunan,
                        'daya_tampung_jamaah' => $m->daya_tampung_jamaah,
                        'status_tanah' => $m->status_tanah,
                        'tipe' => $this->tipe
                    ]
                );
            }else{

                Masjid::create(
                    [
                        'nama_masjid' => $m->nama_mushalla,
                        'nama_provinsi' => $m->provinsi,
                        'nama_kabupaten' => $m->kabupaten_kota,
                        'alamat' => $m->alamat,
                        'provinsi_id' => $prov->id ?? null,
                        'kabupaten_id' => $kab->id ?? null,
                        'latitude' => $m->pos_latitude,
                        'longitude' => $m->pos_longitude,
                        'luas_tanah' => $m->luas_tanah,
                        'luas_bangunan' => $m->luas_bangunan,
                        'daya_tampung_jamaah' => $m->daya_tampung_jamaah,
                        'status_tanah' => $m->status_tanah,
                        'tipe' => $this->tipe
                    ]
                );

            }
        }
    }

}
