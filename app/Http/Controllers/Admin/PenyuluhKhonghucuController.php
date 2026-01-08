<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\PenyuluhKhonghucuRequest;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PenyuluhKhonghucuImport;
use App\Models\PenyuluhKhonghucu;
use App\Repositories\{
    PenyuluhKhonghucuRepository,
    ProvinsiRepository
};
use DB, Route;
use App\Models\KelolaMenu;

class PenyuluhKhonghucuController extends Controller
{
    /**
     * Repository constructor.
     * define repository as variable
     * 
     * @param PenyuluhKhonghucuRepository $penyuluhKhonghucu
     * @param ProvinsiRepository $provinsi
     * @return mixed
     */
    public function __construct(
        PenyuluhKhonghucuRepository $penyuluhKhonghucu,
        ProvinsiRepository $provinsi
    )
    {
        $this->penyuluhKhonghucu  = $penyuluhKhonghucu;
        $this->provinsi  = $provinsi;
        
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $kelolaMenu = KelolaMenu::get();

        return view('admin.penyuluh_khonghucu.index',compact('kelolaMenu'));
    }

    /**
     * Return a responses data for datatable
     * 
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function data(Request $request)
    {
        $data = $this->penyuluhKhonghucu->paginate($request);

        $start = $request->get("start"); 

        $search_arr = $request->get('search'); 

        $searchValue = $search_arr['value']; 

        $totalRecords = PenyuluhKhonghucu::select('count(*) as allcount')->count(); 

        $totalRecordswithFilter = PenyuluhKhonghucu::select('count(*) as allcount')
        ->where('nama', 'like', '%' .$searchValue . '%')
        ->count();

        $data_arr = array(); 

        $sno = $start+1; 

        foreach($data as $record){ 
 
            $aksi = '<div class="btn-group btn-group-sm">
                <a type="button" class="btn btn-icon btn-primary" href="'. route('admin.penyuluh_khonghucu.edit', [$record->id]) .'"><i class="fa fa-fw fa-edit"></i></a>
                <button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('admin.penyuluh_khonghucu.destroy', [$record->id]) . '`)"><i class="fa fa-fw fa-trash"></i></button>
            </div>';

            $data_arr[] = array( 
                "DT_RowIndex" => $sno++, 
                "nama" => $record->nama, 
                "nama_provinsi" => $record->provinsi->nama_provinsi ?? "-",
                "nama_kabupaten" =>  $record->kabupaten->nama_kabupaten ?? "-",
                "status_kepegawaian" =>  $record->status_kepegawaian ?? "-",
                "aksi" => $aksi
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
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $listProvinsi = $this->provinsi->list('nama_provinsi');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.penyuluh_khonghucu.form', compact('listProvinsi','kelolaMenu'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  PenyuluhKhonghucuRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(PenyuluhKhonghucuRequest $request)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $this->penyuluhKhonghucu->create($validated);

            DB::commit();
            return redirect()->route('admin.penyuluh_khonghucu.index')->withSuccess('Data berhasil ditambah!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->withSuccess('Data gagal ditambah!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = $this->penyuluhKhonghucu->find($id);
        $listProvinsi = $this->provinsi->list('nama_provinsi');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.penyuluh_khonghucu.form', compact('data', 'listProvinsi','kelolaMenu'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  PenyuluhKhonghucuRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PenyuluhKhonghucuRequest $request, $id)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $this->penyuluhKhonghucu->update($validated, $id);

            DB::commit();
            return redirect()->route('admin.penyuluh_khonghucu.index')->withSuccess('Data berhasil diubah!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->withError('Data gagal diubah!');;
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
        $data = $this->penyuluhKhonghucu->find($id);

        abort_if(!$data, 404);

        DB::beginTransaction();
        try {
            $this->penyuluhKhonghucu->delete($id);
            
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
        $kelolaMenu = KelolaMenu::get();

        return view('admin.penyuluh_khonghucu.import',compact('kelolaMenu'));
    }

    /**
     * Importing data to m_tokoh_agama model.
     * 
     * Request object 'file' is required
     * @param Request $request
     * @return \Illuminate\Support\Collection
    */
    public function fileImport(Request $request) 
    {
        $validated = $request->validate([
            'file' => 'required|mimes:csv,xls,xlsx|max:16048',
        ]);

        Excel::import(new PenyuluhKhonghucuImport(), $request->file('file'));
        return redirect()->route('admin.penyuluh_khonghucu.index')->withSuccess('Data berhasil diimport');
    }
}
