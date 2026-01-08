<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{
    ListPegawai,
    Provinsi,
    Kabupaten
};
use DB;
use DataTables;
use App\Repositories\{
    ListPegawaiRepository,
};
use App\Models\KelolaMenu;
use App\Exports\ExportLaporanKerja;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\RefServerSimpegImport;

class PegawaiController extends Controller
{
    /**
     * Repository constructor.
     * define repository as variable
     *
     * @param ListPegawaiRepository $listPegawai
     * @return mixed
     */
    public function __construct(
        ListPegawaiRepository $listPegawai
    )
    {
        $this->listPegawai  = $listPegawai;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kelolaMenu = KelolaMenu::get();

        return view('admin.pegawai.index',compact('kelolaMenu'));
    }

    /**
     * Return a responses data for datatable
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function data(Request $request)
    {
        $data = $this->listPegawai->paginate($request);

        $start = $request->get("start");

        $search_arr = $request->get('search');

        $searchValue = $search_arr['value'];

        $totalRecords = ListPegawai::select('count(*) as allcount')
        ->count();

        $totalRecordswithFilter = ListPegawai::select('count(*) as allcount')
        ->where('nama_lengkap', 'like', '%' .$searchValue . '%')
        ->count();

        $data_arr = array();

        $sno = $start+1;

        foreach($data as $record){

            if ($record->status_publish) {
                $button = '<span class="badge badge-success mr-1 mb-1 mt-1">Published</span>';
            } else {
                $button = '<span class="badge badge-danger mr-1 mb-1 mt-1">Unpublished</span>';
            }

            $data_arr[] = array(
                "DT_RowIndex" => $sno++,
                "nip_baru" => $record->nip_baru,
                "nama_lengkap" => $record->nama_lengkap,
                "jabatan" => $record->tampil_jabatan,
                "satuan_kerja" => $record->satuan_kerja,
                "email" => $record->email ?? "-",
                "telepon" => $record->telepon ?? "-",
                "nama_provinsi" => $record->provinsi->nama_provinsi ?? "-",
                "nama_kabupaten" =>  $record->kabupaten->nama_kabupaten ?? "-",
                "alamat_1" => $record->alamat_1
            );

        }

        $response = array(

            "draw" => intval($request->draw),

            "iTotalRecords" => $totalRecords,

            "iTotalDisplayRecords" => $totalRecordswithFilter,

            "aaData" => $data_arr

        );

        return json_encode($response);
    }


    /**
     * Function to receive data from simpeg pegawai
     *
     * Return a responses data for text
     */
    public function sync_data_simpeg_pegawai()
    {
        $response = Http::asForm()->post(config('services.simpeg.endpoint') .'/auth/login',[
            'email' => config('services.simpeg.email'),
            'password' => config('services.simpeg.password')
        ]);

        if ($response->getStatusCode() >= 400) {
            $resp_body = json_decode($response->getBody());
            return redirect()->route('admin.pegawai.index')->with('failed',"Gagal sinkronisasi data pegawai : {$resp_body->message}");
        }

        $token =  json_decode($response->getBody())->token;

        if($response->getStatusCode()==200){

            $response2 = Http::withHeaders([
                'Authorization' => 'Bearer '.$token,
                'Accept' => 'application/json'
            ])->get(config('services.simpeg.endpoint') .'/pegawai');


            $data  = json_decode($response2->getBody());

            $this->listPegawai->truncate();

            DB::beginTransaction();
            try {

                foreach ($data->data as $item) {


                    $provinsi = Provinsi::where('nama_provinsi', 'like', '%' . trim($item->KAB_KOTA) . '%')->first() ?? null;
                    $kabupaten = Kabupaten::where('nama_kabupaten', 'like', '%' . trim($item->PROVINSI) . '%')->first() ?? null;

                    $item = [
                        'nip'       => $item->NIP ?? null,
                        'nip_baru'       => $item->NIP_BARU ?? null,
                        'nama'    => $item->NAMA ?? null,
                        'nama_lengkap'   => $item->NAMA_LENGKAP ?? null,
                        'agama'   => $item->AGAMA ?? null,
                        'tempat_lahir'  => $item->TEMPAT_LAHIR ?? null,
                        'tanggal_lahir' => $item->TANGGAL_LAHIR ?? null,
                        'jenis_kelamin' => $item->JENIS_KELAMIN ?? null,
                        'pendidikan'         => $item->PENDIDIKAN ?? null,
                        'kode_level_jabatan'       => $item->KODE_LEVEL_JABATAN ?? null,
                        'level_jabatan'      => $item->LEVEL_JABATAN ?? null,
                        'pangkat'      => $item->PANGKAT ?? null,
                        'gol_ruang'      => $item->GOL_RUANG ?? null,
                        'tmt_cpns'      => $item->TMT_CPNS ?? null,
                        'tmt_pangkat'      => $item->TMT_PANGKAT ?? null,
                        'masakerja_tahun'      => $item->MASAKERJA_TAHUN ?? null,
                        'masakerja_bulan'      => $item->MASAKERJA_BULAN ?? null,
                        'tipe_jabatan'      => $item->TIPE_JABATAN ?? null,
                        'kode_jabatan'       => $item->KODE_JABATAN ?? null,
                        'tampil_jabatan'       => $item->TAMPIL_JABATAN ?? null,
                        'tmt_jabatan'    => $item->TMT_JABATAN ?? null,
                        'kode_satker_1'   => $item->KODE_SATKER_1 ?? null,
                        'satker_1'   => $item->SATKER_1 ?? null,
                        'kode_satker_2'  => $item->KODE_SATKER_2 ?? null,
                        'satker_2' => $item->SATKER_2 ?? null,
                        'kode_satker_3' => $item->KODE_SATKER_3 ?? null,
                        'satker_3'         => $item->SATKER_3 ?? null,
                        'kode_satker_4'       => $item->KODE_SATKER_4 ?? null,
                        'satker_4'      => $item->SATKER_4 ?? null,
                        'kode_satker_5'      => $item->KODE_SATKER_5 ?? null,
                        'satker_5'      => $item->SATKER_5 ?? null,
                        'satuan_kerja'      => $item->SATUAN_KERJA ?? null,
                        'status_kawin'      => $item->STATUS_KAWIN ?? null,
                        'alamat_1'      => $item->ALAMAT_1 ?? null,
                        'alamat_2'      => $item->ALAMAT_2 ?? null,
                        'telepon'      => $item->TELEPON ?? null,
                        'kabupaten_id'       =>$provinsi->id ?? null,
                        'provinsi_id'       => $kabupaten->id ?? null,
                        'kode_pos'    => $item->KODE_POS ?? null,
                        'kode_lokasi'   => $item->KODE_LOKASI ?? null,
                        'kode_pangkat'   => $item->KODE_PANGKAT ?? null,
                        'no_hp'  => $item->NO_HP ?? null,
                        'email' => $item->EMAIL ?? null,
                        'tmt_pangkat_yad' => $item->TMT_PANGKAT_YAD ?? null,
                        'tmt_kgb_yad'         => $item->TMT_KGB_YAD ?? null,
                        'tmt_pensiun'       => $item->TMT_PENSIUN ?? null,
                        'kode_kua'      => $item->KODE_KUA ?? null,
                        'nsm'      => $item->NSM ?? null,
                        'npsn'      => $item->NPSN ?? null,
                        'status_pegawai'      => $item->STATUS_PEGAWAI ?? null
                    ];

                    $this->listPegawai->create($item);
                }

                DB::commit();

                return redirect()->route('admin.pegawai.index')->withSuccess('Data Pegawai berhasil disinkronisasi');

            } catch (\Exception $e) {
                DB::rollBack();

                return redirect()->route('admin.pegawai.index')->with('failed', "Data Pegawai berhasil disinkronisasi : {$e->getMessage()}");

            }
        }
    }



    /**
     * Show the form for importing data.
     *
     * @return \Illuminate\Http\Response
     */
    public function import_ref_server_simpeg()
    {
        $kelolaMenu = KelolaMenu::get();

        return view('admin.pegawai.import',compact('kelolaMenu'));
    }

    /**
     * Importing data to m_tempat_ibadah model.
     *
     * Request object 'jenis_tempat_ibadah_id' and 'file' is required
     * @param Request $request
     * @return \Illuminate\Support\Collection
    */
    public function file_import_ref_server_simpeg(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|mimes:csv,xls,xlsx|max:16048'
        ]);

        Excel::queueImport(new RefServerSimpegImport(), $request->file('file'));
        return redirect()->route('admin.pegawai.index')->withSuccess('Data berhasil diimport');
    }
}
