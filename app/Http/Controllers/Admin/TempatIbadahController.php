<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\TempatIbadahImport;
use App\Jobs\GetDataMasjid;
use App\Jobs\GetLatLongMasjid;
use App\Jobs\GetLatLongTempatIbadahJob;
use App\Jobs\GetProvKabIdMasjid;
use App\Models\JenisTempatIbadah;
use App\Models\KelolaMenu;
use App\Models\Masjid;
use App\Models\TempatIbadah;
use App\Repositories\JenisTempatIbadahRepository;
use App\Repositories\MasjidRepository;
use App\Repositories\ProvinsiRepository;
use App\Repositories\TempatIbadahRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Validator;
use Maatwebsite\Excel\Facades\Excel;


class TempatIbadahController extends Controller
{
    private $provinsi;
    private $tempatIbadah;
    private $jenisTempatIbadah;
    private $masjid;

    /**
     * Repository constructor.
     * define repository as variable
     * 
     * @param ProvinsiRepository $provinsi
     * @param TempatIbadahRepository $tempatIbadah
     * @param JenisTempatIbadahRepository $jenisTempatIbadah
     * @param MasjidRepository $masjid
     * @return mixed
     */
    public function __construct(
        ProvinsiRepository $provinsi,
        TempatIbadahRepository $tempatIbadah,
        JenisTempatIbadahRepository $jenisTempatIbadah,
        MasjidRepository $masjid
    ) {
        $this->provinsi  = $provinsi;
        $this->tempatIbadah  = $tempatIbadah;
        $this->jenisTempatIbadah  = $jenisTempatIbadah;
        $this->masjid = $masjid;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $listProvinsi = $this->provinsi->all()->pluck('nama_provinsi', 'id');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.tempat_ibadah.index', compact('listProvinsi', 'kelolaMenu'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $listProvinsi = $this->provinsi->list('nama_provinsi');
        $listJenisTempatIbadah = $this->jenisTempatIbadah->list('jenis_tempat_ibadah');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.tempat_ibadah.form', compact('listProvinsi', 'listJenisTempatIbadah', 'kelolaMenu'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {

            $request->validate([
                'jenis_tempat_ibadah_id' => 'required|integer',
                'provinsi_id' => 'required|integer',
                'kabupaten_id' => 'required|integer',
                'nama_tempat_ibadah' => 'required|string',
                'alamat' => 'nullable|string',
                'status_publish' => 'required|integer',
            ]);

            $jenis_tempat_ibadah = JenisTempatIbadah::find($request->jenis_tempat_ibadah_id);
            $data = [
                'jenis_tempat_ibadah_id' => $jenis_tempat_ibadah->id,
                'agama_id' => $jenis_tempat_ibadah->agama_id,
                'nama_tempat_ibadah' => $request->nama_tempat_ibadah ?? '-',
                'provinsi_id' => $request->provinsi_id,
                'kabupaten_id' => $request->kabupaten_id,
                'alamat' => $request->alamat,
                'kode_pos' => $request->kode_pos ?? null,
                'telepon' => $request->telepon ?? null,
                'fax' => $request->fax ?? null,
                'email' => $request->email ?? null,
                'latitude' => $request->latitude ?? null,
                'longitude' => $request->longitude ?? null,
                'status_publish' => $request->status_publish
            ];
            $this->tempatIbadah->create($data);

            DB::commit();
            return redirect()->route('admin.tempat_ibadah.index')->withSuccess('Data berhasil ditambah!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->withError('Data gagal menambahkan data!');
        }
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = $this->tempatIbadah->find($id);
        $listProvinsi = $this->provinsi->list('nama_provinsi');
        $listJenisTempatIbadah = $this->jenisTempatIbadah->list('jenis_tempat_ibadah');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.tempat_ibadah.form', compact('data', 'listProvinsi', 'listJenisTempatIbadah', 'kelolaMenu'));
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validate([
                'jenis_tempat_ibadah_id' => 'required|integer',
                'nama_tempat_ibadah' => 'required|string',
                'alamat' => 'nullable|string',
                'status_publish' => 'required|integer',
            ]);
            $jenis_tempat_ibadah = JenisTempatIbadah::find($request->jenis_tempat_ibadah_id);
            $data = [
                'jenis_tempat_ibadah_id' => $jenis_tempat_ibadah->id,
                'agama_id' => $jenis_tempat_ibadah->agama_id,
                'nama_tempat_ibadah' => $request->nama_tempat_ibadah ?? '-',
                'provinsi_id' => $request->provinsi_id ?? null,
                'kabupaten_id' => $request->kabupaten_id ?? null,
                'alamat' => $request->alamat  ?? '-',
                'kode_pos' => $request->kode_pos ?? null,
                'telepon' => $request->telepon ?? null,
                'fax' => $request->fax ?? null,
                'email' => $request->email ?? null,
                'latitude' => $request->latitude ?? null,
                'longitude' => $request->longitude ?? null,
                'status_publish' => $request->status_publish
            ];
            $this->tempatIbadah->update($data, $id);

            DB::commit();
            return redirect()->route('admin.tempat_ibadah.index')->withSuccess('Data berhasil diubah!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->withError('Data gagal diubah!');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = $this->tempatIbadah->find($id);

        abort_if(!$data, 404);

        DB::beginTransaction();
        try {
            $this->tempatIbadah->delete($id);

            DB::commit();
            return $this->ok(null, 'Data berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->oops($e->getMessage());
        }
    }


    /**
     * Show the form for importing data.
     *
     * @return \Illuminate\Http\Response
     */
    public function import()
    {
        $listJenisTempatIbadah = $this->jenisTempatIbadah->list('jenis_tempat_ibadah');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.tempat_ibadah.import', compact('listJenisTempatIbadah', 'kelolaMenu'));
    }

    /**
     * Importing data to m_tempat_ibadah model.
     * 
     * Request object 'jenis_tempat_ibadah_id' and 'file' is required
     * @param Request $request
     * @return \Illuminate\Support\Collection
     */
    public function fileImport(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|mimes:csv,xls,xlsx|max:16048',
            'jenis_tempat_ibadah_id' => 'required|integer'
        ]);

        Excel::queueImport(new TempatIbadahImport($request->jenis_tempat_ibadah_id), $request->file('file'));
        return redirect()->route('admin.tempat_ibadah.index')->withSuccess('Data berhasil diimport');
    }


    /**
     * Function to get provinsi kabupaten id from table m_provinsi and m_kabupaten
     * 
     * @return text response
     */
    public function get_prov_kab_id_masjid()
    {
        $data = Masjid::where('provinsi_id', null)
            ->where('kabupaten_id', null)
            ->limit(70000)
            ->get()
            ->chunk(300);
        foreach ($data as $key => $chunk_value) {
            dispatch(new GetProvKabIdMasjid($chunk_value));
        }

        return $this->ok('Queue berhasil ditambahkan');
    }



    /**
     * Function to get latitude longitude data masjid by maps geocode by alamat
     * 
     * @return text response
     */
    public function get_latlong_masjid()
    {

        $data = Masjid::where('latitude', null)
            ->where('longitude', null)
            ->limit(50000)
            ->get()
            ->chunk(1000);

        foreach ($data as $key => $chunk_value) {
            dispatch(new GetLatLongMasjid($chunk_value));
        }

        return $this->ok('Queue berhasil ditambahkan');
    }


    /**
     * Function to get latitude longitude data tempat ibadah by maps geocode by alamat
     * 
     * @return text response
     */
    public function get_latlong_tempat_ibadah(int $agamaId)
    {

        $data = TempatIbadah::select('m_tempat_ibadah.*', 'm_provinsi.nama_provinsi', 'm_kabupaten.nama_kabupaten')
            ->join('m_provinsi', 'm_provinsi.id', '=', 'm_tempat_ibadah.provinsi_id')
            ->join('m_kabupaten', 'm_kabupaten.id', '=', 'm_tempat_ibadah.kabupaten_id')
            ->where('latitude', null)
            ->where('longitude', null)
            ->where('agama_id', $agamaId)
            ->orderby('m_tempat_ibadah.id')
            ->get()
            ->chunk(5000);

        foreach ($data as $key => $chunk_value) {
            dispatch(new GetLatLongTempatIbadahJob($chunk_value));
        }

        return $this->ok('Queue berhasil ditambahkan');
    }


    /**
     * Function to get data masjid from simas
     * 
     * @return text response
     */
    public function get_data_masjid()
    {

        $getProv = Http::withToken('454a5de7-9769-11eb-b35c-000c29495dc7')->retry(5, 100)->timeout(20)
            ->get('https://simas.kemenag.go.id/rest/getprovinsi');

        $dataProv = json_decode($getProv->getBody());

        foreach ($dataProv->data as $k) {

            $getMasjid = Http::withToken('454a5de7-9769-11eb-b35c-000c29495dc7')->retry(5, 100)->timeout(20)
                ->get('https://simas.kemenag.go.id/rest/getmasjid?prov=' . $k->id . '&limit=500000&skip=0');

            $dataMasjidPerProvinsi = json_decode($getMasjid->getBody());

            dispatch(new GetDataMasjid($dataMasjidPerProvinsi, 'Masjid'));
        }

        return $this->ok('Queue berhasil ditambahkan');
    }

    /**
     * Function to get data mushalla from simas
     * 
     * @return text response
     */
    public function get_data_mushalla()
    {

        $getProv = Http::withToken('454a5de7-9769-11eb-b35c-000c29495dc7')->retry(5, 100)->timeout(20)
            ->get('https://simas.kemenag.go.id/rest/getprovinsi');

        $dataProv = json_decode($getProv->getBody());

        foreach ($dataProv->data as $k) {

            $getMasjid = Http::withToken('454a5de7-9769-11eb-b35c-000c29495dc7')->retry(5, 100)->timeout(20)
                ->get('https://simas.kemenag.go.id/rest/getmushalla?prov=' . $k->id . '&limit=500000&skip=0');

            $dataMasjidPerProvinsi = json_decode($getMasjid->getBody());

            dispatch(new GetDataMasjid($dataMasjidPerProvinsi, 'Mushalla'));
        }

        return $this->ok('Queue berhasil ditambahkan');
    }


    /**
     * Function to set template end point api geocode maps with key maps 
     * @param string $alamat
     *
     * @return string
     */
    public function endpoint($alamat)
    {
        return "https://maps.googleapis.com/maps/api/geocode/json?address=" . urlencode($alamat) . "&key=AIzaSyDJVJyY0mths9inBpJ4ZAueiNkWvXHaAMk";
    }
}
