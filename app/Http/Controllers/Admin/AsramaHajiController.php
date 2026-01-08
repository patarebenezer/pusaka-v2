<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Imports\AsramaHajiImport;
use App\Models\PpiuTravel;
use App\Models\Plhut;
use App\Models\Pihk;
use Maatwebsite\Excel\Facades\Excel;
use App\Repositories\{
    PLHUTRepository,
    PIHKRepository,
    PPIUTravelRepository,
    AsramaHajiRepository
};
use App\Models\KelolaMenu;

class AsramaHajiController extends Controller
{

    public function __construct(
        PLHUTRepository $plhut,
        PIHKRepository $pihk ,
        PPIUTravelRepository $ppiu ,
        AsramaHajiRepository $asramaHaji
    )
    {
        $this->plhut  = $plhut;
        $this->pihk  = $pihk;
        $this->ppiu = $ppiu;
        $this->asramaHaji = $asramaHaji;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kelolaMenu = KelolaMenu::get();
        return view('admin.asrama_haji.index',compact('kelolaMenu'));
    }

    /**
     * Return a responses data for datatable
     */
    public function data(Request $request)
    {
        $data = $this->asramaHaji->all($request);

        return datatables($data)
            ->addIndexColumn()
            ->editColumn('status_publish', function ($data){
                if ($data['status_publish']) {
                    $button = '<span class="badge badge-success mr-1 mb-1 mt-1">Published</span>';
                } else {
                    $button = '<span class="badge badge-danger mr-1 mb-1 mt-1">Unpublished</span>';
                }
                return $button;
            })
            ->rawColumns(['status_publish'])
            ->toJson(true);
    }


    /**
     * Function to receive data from siskohat
     * 
     * Return a responses data for text
     */
    public function sync_data_plhut()
    {
        $response = Http::withHeaders([
            'x-key' => config('services.siskohat.key')
        ])
        ->get(config('services.siskohat.endpoint') .'/plhut');

        if ($response->status() == 200) {
            if (strtolower($response['ResposeMessage']) != "berhasil") {
                return false;
            }

            // Clear table
            $this->plhut->truncate();

            DB::beginTransaction();
            try {
                foreach ($response['Data'] as $item) {
                    $this->plhut->create($item);
                }
                DB::commit();
                return $this->ok('Data PLHUT berhasil disinkronisasi');
            } catch (\Exception $e) {
                DB::rollBack();
                return $this->oops($e->getMessage());
            }
        }

    }

    /**
     * Function to receive data from siskohat
     * 
     * Return a responses data for text
     */
    public function sync_data_pihk()
    {
        $response = Http::withHeaders([
            'x-key' => config('services.siskohat.key')
        ])
        ->get(config('services.siskohat.endpoint') .'/allpihk');

        if ($response->status() == 200) {
            if (strtolower($response['ResposeMessage']) != "berhasil") {
                return false;
            }

            // Clear table
            $this->pihk->truncate();

            DB::beginTransaction();
            try {
                foreach ($response['Data'] as $item) {
                    $this->pihk->create($item);
                }
                DB::commit();
                return $this->ok('Data PLHUT berhasil disinkronisasi');
            } catch (\Exception $e) {
                DB::rollBack();
                return $this->oops($e->getMessage());
            }
        }

    }

    /**
     * Function to receive data from siskohat
     * 
     * Return a responses data for text
     */
    public function sync_data_ppiu_travel()
    {
        $response = Http::withHeaders([
            'x-key' => config('services.simpu.key')
        ])
        ->get(config('services.simpu.endpoint') .'/travel');

        if ($response->status() == 200) {
            if ($response['status'] != true) {
                return false;
            }

            DB::beginTransaction();
            try {

                foreach ($response['travel'] as $item) {
                    $item = [
                        'id'       => $item['id'],
                        'nama_travel'       => $item['nama_travel'],
                        'alamat'    => $item['alamat'],
                        'telepon'   => $item['telepon'],
                        'nama_direktur_utama'   => $item['nama_direktur_utama'],
                        'nama_kontak_sa'  => $item['nama_kontak_sa'],
                        'email' => $item['email'],
                        'no_sk' => $item['no_sk'],
                        'tgl_sk'         => $item['tgl_sk'],
                        'tanggal_sk'       => $item['tanggal_sk'],
                        'tanggal_berakhir_sk'      => $item['tanggal_berakhir_sk'],
                        'status'      => $item['status'],
                        'provinsi'      => $item['provinsi'],
                        'kabupaten'      => ($item['kabupaten']=="") ? 0 : $item['kabupaten'],
                        'nilai_angka'      => $item['nilai_angka'],
                        'nilai_huruf'      => $item['nilai_huruf'],
                        'periode'      => $item['periode'],
                        'nama_master'      => $item['nama_master'],
                    ];

                    $this->ppiu->updateOrCreate(['id' => $item['id']], $item);
                }

                DB::commit();

                return $this->ok('Data Travel berhasil disinkronisasi');
            } catch (\Exception $e) {
                DB::rollBack();
                return $this->oops($e->getMessage());
            }
        }

    }


    /**
     * Function to get latitude longitude data ppiu travel by maps geocode by alamat
     * 
     * @return
     */
    public function get_latlong_ppiu_travel()
    {
        $data = $this->ppiu->all();
        foreach ($data as $k) {
            $endpoint = $this->endpoint($k->alamat);

            $get_json = file_get_contents($endpoint);
   
            $toArray = json_decode($get_json, TRUE);

            if($toArray['status'] == 'OK'){
            
                $getResult = $toArray['results'][0]['geometry']['location'];
                $lat = $getResult['lat'];
                $lng = $getResult['lng'];

                PpiuTravel::where('id',$k->id)->update(
                    [
                        'latitude' => $lat ,
                        'longitude' => $lng
                    ]
                );

            }
        }

        return;
    }


     /**
     * Function to get latitude longitude data plhut by maps geocode by alamat
     * 
     * @return
     */
    public function get_latlong_plhut()
    {
        $data = $this->plhut->all();
        foreach ($data as $k) {
            $endpoint = $this->endpoint($k->alamat_layanan_haji);

            $get_json = file_get_contents($endpoint);
   
            $toArray = json_decode($get_json, TRUE);

            if ($k->alamat_layanan_haji!=""||$k->alamat_layanan_haji!="-") {


                if($toArray['status'] == 'OK'){
                
                    $getResult = $toArray['results'][0]['geometry']['location'];
                    $lat = $getResult['lat'];
                    $lng = $getResult['lng'];

                    Plhut::where('id',$k->id)->update(
                        [
                            'latitude' => $lat ,
                            'longitude' => $lng
                        ]
                    );

                }
            }
            
        }

        return ;
    }


    /**
     * Function to get latitude longitude data pihk by maps geocode by alamat
     * 
     * @return
     */
    public function get_latlong_pihk()
    {
        $data = $this->pihk->all();
        foreach ($data as $k) {
            $endpoint = $this->endpoint($k->alamat);

            $get_json = file_get_contents($endpoint);
   
            $toArray = json_decode($get_json, TRUE);

            if ($k->alamat!=""||$k->alamat!="-") {


                if($toArray['status'] == 'OK'){
                
                    $getResult = $toArray['results'][0]['geometry']['location'];
                    $lat = $getResult['lat'];
                    $lng = $getResult['lng'];

                    Pihk::where('id',$k->id)->update(
                        [
                            'latitude' => $lat ,
                            'longitude' => $lng
                        ]
                    );

                }
            }
            
        }

        return;
    }


     /**
     * Show the form for importing data.
     *
     * @return \Illuminate\Http\Response
     */
    public function import()
    {
        $kelolaMenu = KelolaMenu::get();
        return view('admin.asrama_haji.import', compact('kelolaMenu'));
    }

    /**
     * Importing data to m_asrama_haji model.
     * 
     * Request 'file' is required
     * @param Request $request
     * @return \Illuminate\Support\Collection
    */
    public function fileImport(Request $request) 
    {
        $validated = $request->validate([
            'file' => 'required|mimes:csv,xls,xlsx|max:16048'
        ]);

        Excel::import(new AsramaHajiImport(), $request->file('file'));
        return redirect()->route('admin.asrama_haji.index')->withSuccess('Data berhasil diimport');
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
