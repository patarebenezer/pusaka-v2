<?php

namespace App\Http\Controllers\Satker;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\RekapBeasiswaImport;
use App\Models\RekapBeasiswa;
use App\Models\Direktorat;
use App\Models\Satker;
use App\Models\Bantuan;
use App\Repositories\{
    RekapBeasiswaRepository,
    ProvinsiRepository,
    AgamaRepository
};
use App\Models\{
    Provinsi,
    Kabupaten
};
use DB, Route , Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\KelolaMenu;

class RekapBeasiswaController extends Controller
{
    /**
     * Repository constructor.
     * define repository as variable
     * 
     * @param RekapBeasiswaRepository $rekapBeasiswa
     * @param AgamaRepository $agama
     * @param ProvinsiRepository $provinsi
     * @return mixed
     */
    public function __construct(
        RekapBeasiswaRepository $rekapBeasiswa,
        AgamaRepository $agama,
        ProvinsiRepository $provinsi
    )
    {
        $this->rekapBeasiswa  = $rekapBeasiswa;
        $this->agama  = $agama;
        $this->provinsi  = $provinsi;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($bantuanId)
    {
        $kelolaMenu = KelolaMenu::get();
        $satkerId = Auth::user()->satker_id;
        $bantuan = Bantuan::where('id',$bantuanId)->first();

        return view('satker.rekap_beasiswa.index',compact('kelolaMenu','satkerId','bantuan','bantuanId'));
    }

    /**
     * Return a responses data for datatable
     * 
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function data(Request $request)
    {
        $data = $this->rekapBeasiswa->paginate($request);

        $start = $request->get("start"); 

        $search_arr = $request->get('search'); 

        $searchValue = $search_arr['value']; 

        $totalRecords = RekapBeasiswa::select('count(*) as allcount')->count(); 

        $totalRecordswithFilter = RekapBeasiswa::select('count(*) as allcount')
        ->when($request->has('satker_id'), function ($query) use ($request) {
            $query->where('satker_id', $request->satker_id);
        })
        ->when($request->has('bantuan_id'), function ($query) use ($request) {
            $query->where('bantuan_id', $request->bantuan_id);
        })
        ->where('nama', 'like', '%' .$searchValue . '%')
        ->count();

        $data_arr = array(); 

        $sno = $start+1; 

        foreach($data as $record){ 
 
            $aksi = '<div class="btn-group btn-group-sm">
                <a type="button" class="btn btn-icon btn-primary" href="'. route('satker.rekapBeasiswa.edit', [$record->id,$request->bantuan_id]) .'"><i class="fa fa-fw fa-edit"></i></a>
                <button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('satker.rekapBeasiswa.destroy', [$record->id]) . '`)"><i class="fa fa-fw fa-trash"></i></button>
            </div>';

            if($record->status_publish==1) {
                $buttonPublish = '<span class="badge badge-success mr-1 mb-1 mt-1">Published</span>';
            }else {
                $buttonPublish = '<span class="badge badge-danger mr-1 mb-1 mt-1">Unpublished</span>';
            }

            $data_arr[] = array( 
                "DT_RowIndex" => $sno++, 
                "checkbox" => '<input name="selector[]" class="selector form-control" type="checkbox" value="'.$record->id.'" />',
                "nama" => $record->nama ?? '-',
                "asal_sekolah" => $record->asal_sekolah ?? '-',
                "alamat" => $record->alamat ?? '-',
                "total_bantuan" => $record->total ?? '-',
                "jenis_bantuan" => $record->jenis_bantuan ?? '-',
                "agama" => $record->agama->nama_agama ?? '-',
                "provinsi" => $record->provinsi->nama_provinsi ?? '-',
                "kabupaten" => $record->kabupaten->nama_kabupaten ?? '-',
                "publish" => $buttonPublish ?? "-",
                "satker" => $record->satker->nama_satker ?? "-",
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
    public function create($bantuanId)
    {
        $listAgama = $this->agama->list('nama_agama');
        $listProvinsi = $this->provinsi->list('nama_provinsi');
        $kelolaMenu = KelolaMenu::get();
        $satker = Satker::pluck('nama_satker', 'id');
        $bantuan = Bantuan::where('id',$bantuanId)->first();

        return view('satker.rekap_beasiswa.form', compact('listAgama','listProvinsi','kelolaMenu','satker','bantuan'));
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

            $validator = Validator::make($request->all(), [
                'nama' => 'required',
                'asal_sekolah' => 'required',
                'alamat' => 'required',
                'total' => 'required',
                'provinsi_id' => 'required',
                'kabupaten_id' => 'required',
                'tahun' => 'required',
                'jenis_kelamin' => 'required',
                'status_publish' => 'required'
            ],[
                'nama' => 'Nama wajib disi!',
                'asal_sekolah' => 'Asal sekolah wajib disi!',
                'alamat' => 'Alamat wajib disi!',
                'total' => 'Total wajib disi!',
                'provinsi_id' => 'Provinsi wajib disi!',
                'kabupaten_id' => 'Kabupaten wajib disi!',
                'tahun' => 'Tahun wajib disi!',
                'jenis_kelamin' => 'Jenis kelamin wajib disi!',
                'status_publish' => 'Status publish wajib disi!'
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } 

            $provinsi = Provinsi::where('id', $request->provinsi_id)->first() ?? null;
            $kabupaten = Kabupaten::where('id', $request->kabupaten_id)->first() ?? null;

            $data = [
                'nama' => $request->nama,
                'asal_sekolah' => $request->asal_sekolah,
                'alamat' => $request->alamat,
                'provinsi_id' => $request->provinsi_id,
                'kabupaten_id' => $request->kabupaten_id,
                'nama_provinsi' => $provinsi->nama_provinsi ?? null,
                'nama_kabupaten' => $provinsi->nama_kabupaten ?? null,
                'agama_id' => $request->agama_id,
                'total' => $request->total,
                'tahun' => $request->tahun,
                'no_telp' => $request->no_telp ?? null,
                'nik' => $request->nik ?? null,
                'jenis_kelamin' => $request->jenis_kelamin,
                'status_publish' => 0,
                'satker_id' => Auth::user()->satker_id,
                'status_publish' => $request->status_publish,
                'type' => $request->type,
                'bantuan_id' => $request->bantuan_id
            ];

            if($request->hasFile('thumbnail'))
            {
                $data['thumbnail'] = uploadFile('path_thumbnail', $request->file('thumbnail'), 'path_thumbnail');
            }

            $this->rekapBeasiswa->create($data);

            DB::commit();
            return redirect()->route('satker.rekapBeasiswa.index',[$request->bantuan_id])->withSuccess('Data berhasil ditambah!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->withError('Data gagal ditambah!');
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
    public function edit($id,$bantuanId)
    {
        $data = $this->rekapBeasiswa->find($id);
        $listAgama = $this->agama->list('nama_agama');
        $listProvinsi = $this->provinsi->list('nama_provinsi');
        $kelolaMenu = KelolaMenu::get();
        $satker = Satker::pluck('nama_satker', 'id');
        $bantuan = Bantuan::where('id',$bantuanId)->first();

        return view('satker.rekap_beasiswa.form', compact('data','listAgama','listProvinsi','kelolaMenu','satker','bantuan'));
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

            $validator = Validator::make($request->all(), [
                'nama' => 'required',
                'asal_sekolah' => 'required',
                'alamat' => 'required',
                'total' => 'required',
                'provinsi_id' => 'required',
                'kabupaten_id' => 'required',
                'tahun' => 'required',
                'jenis_kelamin' => 'required',
                'status_publish' => 'required'
            ],[
                'nama' => 'Nama wajib disi!',
                'asal_sekolah' => 'Asal sekolah wajib disi!',
                'alamat' => 'Alamat wajib disi!',
                'total' => 'Total wajib disi!',
                'provinsi_id' => 'Provinsi wajib disi!',
                'kabupaten_id' => 'Kabupaten wajib disi!',
                'tahun' => 'Tahun wajib disi!',
                'jenis_kelamin' => 'Jenis kelamin wajib disi!',
                'status_publish' => 'Status publish wajib disi!'
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } 

            $provinsi = Provinsi::where('id', $request->provinsi_id)->first() ?? null;
            $kabupaten = Kabupaten::where('id', $request->kabupaten_id)->first() ?? null;

            $data = [
                'nama' => $request->nama,
                'asal_sekolah' => $request->asal_sekolah,
                'alamat' => $request->alamat,
                'provinsi_id' => $request->provinsi_id,
                'kabupaten_id' => $request->kabupaten_id,
                'nama_provinsi' => $provinsi->nama_provinsi ?? null,
                'nama_kabupaten' => $provinsi->nama_kabupaten ?? null,
                'agama_id' => $request->agama_id,
                'total' => $request->total,
                'tahun' => $request->tahun,
                'no_telp' => $request->no_telp ?? null,
                'nik' => $request->nik ?? null,
                'jenis_kelamin' => $request->jenis_kelamin,
                'status_publish' => 0,
                'satker_id' => Auth::user()->satker_id,
                'status_publish' => $request->status_publish,
                'type' => $request->type
            ];

            if($request->hasFile('thumbnail'))
            {
                $data['thumbnail'] = uploadFile('path_thumbnail', $request->file('thumbnail'), 'path_thumbnail');
            }

            $this->rekapBeasiswa->update($data, $id);

            DB::commit();
            return redirect()->route('satker.rekapBeasiswa.index',[$request->bantuan_id])->withSuccess('Data berhasil diubah!');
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
        $data = $this->rekapBeasiswa->find($id);

        abort_if(!$data, 404);

        DB::beginTransaction();
        try {
            $this->rekapBeasiswa->delete($id);
            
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
    public function import($bantuanId)
    {        
        $listAgama = $this->agama->list('nama_agama');
        $kelolaMenu = KelolaMenu::get();
        $bantuan = Bantuan::where('id',$bantuanId)->first();

        return view('satker.rekap_beasiswa.import', compact('listAgama','kelolaMenu','bantuan'));
    }

    /**
     * Importing data to m_tokoh_agama model.
     * 
     * @param Request $request
     * @return \Illuminate\Support\Collection
    */
    public function fileImport(Request $request ) 
    {
        $validated = $request->validate([
            'file' => 'required|mimes:csv,xls,xlsx|max:16048',
            'agama_id' => 'required|integer',
            'bantuan_id' => 'required|integer',
            'type' => 'required|string'
        ]);

        // Excel::queueImport(new RekapBeasiswaImport($request->agama_id), $request->file('file'));
        try {
            
        Excel::import(new RekapBeasiswaImport($request->agama_id,Auth::user()->satker_id,$request->bantuan_id,$request->type), $request->file('file'));
        
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
                $failures = $e->failures();
                
                foreach ($failures as $failure) {
                    $failure->row(); // row that went wrong
                    $failure->attribute(); // either heading key (if using heading row concern) or column index
                    $failure->errors(); // Actual error messages from Laravel validator
                    $failure->values(); // The values of the row that has failed.
                }
                
                return $this->oops($failures[0]);
        }
        
        return $this->ok(null,'Berhasil import data.');
    }

     /**
     * Menampilkan data list direktorat sesuai request ditjen_id.
     *
     * @return \Illuminate\Http\Response
     */
    public function list_direktorat(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ditjen_id' => 'required|integer|exists:m_ditjen,id'
        ]);

        if ($validator->passes()) {
            $direktorat = $this->direktorat->all([
                'ditjen_id' => $request->ditjen_id
            ]);

            if ($direktorat->isEmpty()) {
                return response()->json(['error' => 'Direktorat tidak ditemukan'], 404);
            } else {
                return response()->json($direktorat);
            }
        } else {
            return response()->json(['error' => $validator->errors()->all()], 400);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
    */
    public function selectedPublish(Request $request)
    {   
        DB::beginTransaction();
        try {
            
            foreach($request->selector as $k){
                $this->rekapBeasiswa->update(['status_publish' => 1], $k);
            }
            
            DB::commit();
            return $this->ok(null, count($request->selector) .' data berhasil dipublish');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->oops($e->getMessage());
        }
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
    */
    public function selectedUnPublish(Request $request)
    {
        
        DB::beginTransaction();
        try {
            
            foreach($request->selector as $k){
                $this->rekapBeasiswa->update(['status_publish' => 0], $k);
            }
            
            DB::commit();
            return $this->ok(null, count($request->selector) .' data berhasil diunpublish');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->oops($e->getMessage());
        }
    }


    /**
     * set all publish rekap beasiswa
     *
     * @return \Illuminate\Http\Response
    */
    public function setAllPublish(Request $request)
    {
      
        DB::beginTransaction();
        try {

            $data = RekapBeasiswa::where('bantuan_id', $request->bantuan_id)->get();

            foreach($data as $k){
                $this->rekapBeasiswa->update(['status_publish' => $request->status_publish], $k->id);
            }

            if($request->status_publish==1){
                $status = 'di publish';
            }else{
                $status = 'di unpublish';
            }
            
            DB::commit();
            return $this->ok(null, count($data) .' data berhasil '.$status);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->oops($e->getMessage());
        }
    }
}
