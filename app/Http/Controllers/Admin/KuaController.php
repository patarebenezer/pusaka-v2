<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Repositories\{
    KuaRepository
};
use App\Models\KUA;
use App\Models\Kabupaten;
use App\Models\KelolaMenu;

class KuaController extends Controller
{

    /**
     * Repository constructor.
     * define repository as variable
     * 
     * @param KuaRepository $kua
     * @return mixed
     */
    public function __construct(
        KuaRepository $kua
    )
    {
        $this->kua  = $kua;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kelolaMenu = KelolaMenu::get();

        return view('admin.kua.index',compact('kelolaMenu'));
    }

    /**
     * Return a responses data for datatable
     * 
     * @return \Illuminate\Http\Response
     */
    public function data()
    {
        $data = $this->kua->all();

        return datatables($data)
            ->addIndexColumn()
            ->toJson(true);
    }

    
    /**
     * Function to get provinsi kabupaten id from table m_provinsi and m_kabupaten
     * 
     * @return text response
    */
    public function update_kabprov_id()
    {
        $data = $this->kua->all();
        foreach ($data as $k) {
            $f1 = str_replace("KOTA ","",$k->nama_kabupaten);
            $f2 = str_replace("Kabupaten ","",$f1);
            $f3 = str_replace("KAB. ","",$f2);

            $kabId  = Kabupaten::where('nama_kabupaten', 'like', '%' . trim($f3) . '%')->first() ?? null;
            if($kabId!=null){
                KUA::where('id',$k->id)->update(
                    [
                        'kabupaten_id' => $kabId->id
                    ]
                );
            }
        }

        return $this->ok('Data Berhasi Di Update');
    }



    public function sync_data()
    {
        $response = Http::retry(5, 100)->timeout(20)->post(config('services.kua_api.endpoint') . '?api_auth_key='. config('services.kua_api.key'));

        if ($response->status() == 200) {
            if (! $response['status']) {
                return false;
            }

            DB::beginTransaction();
            try {
                foreach ($response['data'] as $item) {
                    $item = [
                        'nama_kua'       => $item['nama_kua'],
                        'kode_kua'       => $item['kode_kua'],
                        'provinsi_id'    => $item['id_provinsi'],
                        'kabupaten_id'   => $item['id_kabupaten'],
                        'kecamatan_id'   => $item['id_kecamatan'],
                        'nama_provinsi'  => $item['nama_provinsi'],
                        'nama_kabupaten' => $item['nama_kabupaten'],
                        'nama_kecamatan' => $item['nama_kecamatan'],
                        'alamat'         => $item['alamat'],
                        'latitude'       => $item['latitude'],
                        'longitude'      => $item['longitude'],
                    ];

                    $this->kua->updateOrCreate(['kode_kua' => $item['kode_kua']], $item);
                }
                DB::commit();

                return $this->ok('Data Kua berhasil disinkronisasi');
            } catch (\Exception $e) {
                DB::rollBack();
                return $this->oops($e->getMessage());
            }
        }
    }
}
