<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\KalenderAgamaRequest;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\KalenderAgamaImport;
use App\Models\KalenderAgama;
use App\Repositories\{
    KalenderAgamaRepository,
    AgamaRepository
};
use DB, Route;
use App\Models\KelolaMenu;

class KalenderAgamaController extends Controller
{
    /**
     * Repository constructor.
     * define repository as variable
     * 
     * @param KalenderAgamaRepository $kalenderAgama
     * @param AgamaRepository $agama
     * @return mixed
     */
    public function __construct(
        KalenderAgamaRepository $kalenderAgama,
        AgamaRepository $agama
    )
    {
        $this->kalenderAgama  = $kalenderAgama;
        $this->agama  = $agama;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $kelolaMenu = KelolaMenu::get();

        return view('admin.kalender_agama.index',compact('kelolaMenu'));
    }

    /**
     * Return a responses data for datatable
     * 
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function data(Request $request)
    {
        $data = $this->kalenderAgama->paginate($request);

        $start = $request->get("start"); 

        $search_arr = $request->get('search'); 

        $searchValue = $search_arr['value']; 

        $totalRecords = KalenderAgama::select('count(*) as allcount')->count(); 

        $totalRecordswithFilter = KalenderAgama::select('count(*) as allcount')
        ->where('event', 'like', '%' .$searchValue . '%')
        ->count();

        $data_arr = array(); 

        $sno = $start+1; 

        foreach($data as $record){ 
 
            $aksi = '<div class="btn-group btn-group-sm">
                <a type="button" class="btn btn-icon btn-primary" href="'. route('admin.kalender_agama.edit', [$record->id]) .'"><i class="fa fa-fw fa-edit"></i></a>
                <button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('admin.kalender_agama.destroy', [$record->id]) . '`)"><i class="fa fa-fw fa-trash"></i></button>
            </div>';

            $data_arr[] = array( 
                "DT_RowIndex" => $sno++, 
                "agama" => $record->agama->nama_agama, 
                "event" => $record->event, 
                "keterangan" => $record->keterangan,
                "tanggal" => $record->tanggal,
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
        $listAgama = $this->agama->list('nama_agama');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.kalender_agama.form', compact('listAgama','kelolaMenu'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  KalenderAgamaRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(KalenderAgamaRequest $request)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $this->kalenderAgama->create($validated);

            DB::commit();
            return redirect()->route('admin.kalender_agama.index')->withSuccess('Data berhasil ditambah!');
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
        $data = $this->kalenderAgama->find($id);
        $listAgama = $this->agama->list('nama_agama');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.kalender_agama.form', compact('data', 'listAgama','kelolaMenu'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  KalenderAgamaRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(KalenderAgamaRequest $request, $id)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $this->kalenderAgama->update($validated, $id);

            DB::commit();
            return redirect()->route('admin.kalender_agama.index')->withSuccess('Data berhasil diubah!');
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
        $data = $this->kalenderAgama->find($id);

        abort_if(!$data, 404);

        DB::beginTransaction();
        try {
            $this->kalenderAgama->delete($id);
            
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
        $listAgama = $this->agama->list('nama_agama');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.kalender_agama.import', compact('listAgama','kelolaMenu'));
    }

    /**
     * Importing data to m_tokoh_agama model.
     * 
     * Request object 'agama_id' and 'file' is required
     * @param Request $request
     * @return \Illuminate\Support\Collection
    */
    public function fileImport(Request $request) 
    {
        $validated = $request->validate([
            'agama_id' => 'required|integer',
            'file' => 'required|mimes:csv,xls,xlsx|max:16048',
        ]);

        Excel::import(new KalenderAgamaImport($request->agama_id), $request->file('file'));
        return redirect()->route('admin.kalender_agama.index')->withSuccess('Data berhasil diimport');
    }
}
