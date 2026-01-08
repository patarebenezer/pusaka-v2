<?php

namespace App\Http\Controllers\Satker;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\RekapBantuanImport;
use App\Models\RekapBantuan;
use App\Models\Direktorat;
use App\Models\Satker;
use App\Models\Bantuan;
use App\Repositories\{
    RekapBantuanRepository,
    ProvinsiRepository,
    AgamaRepository
};
use DB, Route , Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\KelolaMenu;

class RekapBantuanController extends Controller
{
    /**
     * Repository constructor.
     * define repository as variable
     * 
     * @param RekapBantuanRepository $rekapBantuan
     * @param AgamaRepository $agama
     * @param ProvinsiRepository $provinsi
     * @return mixed
     */
    public function __construct(
        RekapBantuanRepository $rekapBantuan,
        AgamaRepository $agama,
        ProvinsiRepository $provinsi
    )
    {
        $this->rekapBantuan  = $rekapBantuan;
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

        return view('satker.rekap_bantuan.index',compact('kelolaMenu','satkerId','bantuanId','bantuan'));
    }

    /**
     * Return a responses data for datatable
     * 
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function data(Request $request)
    {
        $data = $this->rekapBantuan->paginate($request);

        $start = $request->get("start"); 

        $search_arr = $request->get('search'); 

        $searchValue = $search_arr['value']; 

        $totalRecords = RekapBantuan::select('count(*) as allcount') 
        ->when($request->has('satker_id'), function ($query) use ($request) {
            $query->where('satker_id', $request->satker_id);
        })
        ->when($request->has('bantuan_id'), function ($query) use ($request) {
            $query->where('bantuan_id', $request->bantuan_id);
        })->count(); 

        $totalRecordswithFilter = RekapBantuan::select('count(*) as allcount')
        ->where('nama_lembaga', 'like', '%' .$searchValue . '%')
        ->when($request->has('satker_id'), function ($query) use ($request) {
            $query->where('satker_id', $request->satker_id);
        })
        ->when($request->has('bantuan_id'), function ($query) use ($request) {
            $query->where('bantuan_id', $request->bantuan_id);
        })
        ->count();

        $data_arr = array(); 

        $sno = $start+1; 

        foreach($data as $record){ 
 
            $aksi = '<div class="btn-group btn-group-sm">
                <a type="button" class="btn btn-icon btn-primary" href="'. route('satker.rekapBantuan.edit', [$record->id,$request->bantuan_id]) .'"><i class="fa fa-fw fa-edit"></i></a>
                <button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('satker.rekapBantuan.destroy', [$record->id]) . '`)"><i class="fa fa-fw fa-trash"></i></button>
            </div>';

            if($record->status_publish==1) {
                $buttonPublish = '<span class="badge badge-success mr-1 mb-1 mt-1">Published</span>';
            }else {
                $buttonPublish = '<span class="badge badge-danger mr-1 mb-1 mt-1">Unpublished</span>';
            }

            $data_arr[] = array( 
                "DT_RowIndex" => $sno++, 
                "checkbox" => '<input name="selector[]" class="selector form-control" type="checkbox" value="'.$record->id.'" />',
                "id_lembaga" => $record->id_lembaga ?? '-',
                "nama_lembaga" => $record->nama_lembaga ?? '-',
                "agama" => $record->agama->nama_agama ?? '-',
                "alamat" => $record->alamat ?? '-',
                "jenis_bantuan" => $record->jenis_bantuan ?? '-',
                "total_bantuan" => $record->total_bantuan ?? '-',
                "provinsi" => $record->provinsi->nama_provinsi ?? '-',
                "kabupaten" => $record->kabupaten->nama_kabupaten ?? '-',
                "kategori_bantuan" => $record->kategori_bantuan ?? '-',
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
        $bantuan = Bantuan::where('id',$bantuanId)->first();

        return view('satker.rekap_bantuan.form', compact('listAgama','listProvinsi','kelolaMenu','bantuanId','bantuan'));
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
                'nama_lembaga' => 'required',
                'alamat' => 'required',
                'total_bantuan' => 'required',
                'provinsi_id' => 'required',
                'kabupaten_id' => 'required',
                'tahun_anggaran' => 'required',
                'agama_id' => 'required',
                'status_publish' => 'required'
            ],[
                'nama_lembaga' => 'Nama lembaga wajib disi!',
                'alamat' => 'Alamat wajib disi!',
                'total_bantuan' => 'Total bantuan wajib disi!',
                'provinsi_id' => 'Provinsi wajib disi!',
                'kabupaten_id' => 'Kabupaten wajib disi!',
                'tahun_anggaran' => 'Tahun anggaran wajib disi!',
                'agama_id' => 'Agama wajib disi!',
                'status_publish' => 'Status publish wajib disi!'
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } 

            $data = [
                'id_lembaga' => $request->id_lembaga ?? null,
                'nama_lembaga' => $request->nama_lembaga,
                'alamat' => $request->alamat,
                'total_bantuan' => $request->total_bantuan,
                'provinsi_id' => $request->provinsi_id,
                'kabupaten_id' => $request->kabupaten_id,
                'agama_id' => $request->agama_id,
                'email' => $request->email ?? null,
                'tlp_lembaga' => $request->tlp_lembaga ?? null,
                'tahun_anggaran' => $request->tahun_anggaran,
                'status_publish' => 0,
                'satker_id' => Auth::user()->satker_id,
                'status_publish' => $request->status_publish,
                'type' => $request->type,
                'bantuan_id' => $request->bantuan_id,
                'pendis' => $request->pendis
            ];

            if($request->hasFile('thumbnail'))
            {
                $data['thumbnail'] = uploadFile('path_thumbnail', $request->file('thumbnail'), 'path_thumbnail');
            }

            $this->rekapBantuan->create($data);

            DB::commit();
            return redirect()->route('satker.rekapBantuan.index',[$request->bantuan_id])->withSuccess('Data berhasil ditambah!');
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
        $data = $this->rekapBantuan->find($id);
        $listAgama = $this->agama->list('nama_agama');
        $listProvinsi = $this->provinsi->list('nama_provinsi');
        $kelolaMenu = KelolaMenu::get();
        $satker = Satker::pluck('nama_satker', 'id');
        $bantuan = Bantuan::where('id',$bantuanId)->first();

        return view('satker.rekap_bantuan.form', compact('data','listAgama','listProvinsi','kelolaMenu','satker','bantuan'));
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
                'nama_lembaga' => 'required',
                'alamat' => 'required',
                'total_bantuan' => 'required',
                'provinsi_id' => 'required',
                'kabupaten_id' => 'required',
                'tahun_anggaran' => 'required',
                'agama_id' => 'required',
                'status_publish' => 'required'
            ],[
                'nama_lembaga' => 'Nama lembaga wajib disi!',
                'alamat' => 'Alamat wajib disi!',
                'total_bantuan' => 'Total bantuan wajib disi!',
                'provinsi_id' => 'Provinsi wajib disi!',
                'kabupaten_id' => 'Kabupaten wajib disi!',
                'tahun_anggaran' => 'Tahun anggaran wajib disi!',
                'agama_id' => 'Agama wajib disi!',
                'status_publish' => 'Status publish wajib disi!'
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } 

            $data = [
                'id_lembaga' => $request->id_lembaga,
                'nama_lembaga' => $request->nama_lembaga,
                'alamat' => $request->alamat,
                'jenis_bantuan' => $request->jenis_bantuan,
                'total_bantuan' => $request->total_bantuan,
                'provinsi_id' => $request->provinsi_id,
                'kabupaten_id' => $request->kabupaten_id,
                'agama_id' => $request->agama_id,
                'email' => $request->email ?? null,
                'tlp_lembaga' => $request->tlp_lembaga ?? null,
                'tahun_anggaran' => $request->tahun_anggaran,
                'kategori_bantuan' => $request->kategori_bantuan,
                'status_publish' => 0,
                'satker_id' => Auth::user()->satker_id,
                'status_publish' => $request->status_publish,
                'type' => $request->type,
                'pendis' => $request->pendis
            ];

            if($request->hasFile('thumbnail'))
            {
                $data['thumbnail'] = uploadFile('path_thumbnail', $request->file('thumbnail'), 'path_thumbnail');
            }

            $this->rekapBantuan->update($data, $id);

            DB::commit();
            return redirect()->route('satker.rekapBantuan.index',[$request->bantuan_id])->withSuccess('Data berhasil diubah!');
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
        $data = $this->rekapBantuan->find($id);

        abort_if(!$data, 404);

        DB::beginTransaction();
        try {
            $this->rekapBantuan->delete($id);
            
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

        return view('satker.rekap_bantuan.import', compact('listAgama','kelolaMenu','bantuan'));
    }

    /**
     * Importing data to m_tokoh_agama model.
     * 
     * @param Request $request
     * @return \Illuminate\Support\Collection
    */
    public function fileImport(Request $request) 
    {
        $validated = $request->validate([
            'file' => 'required|mimes:csv,xls,xlsx|max:16048',
            'agama_id' => 'required|integer',
            'bantuan_id' => 'required|integer',
            'type' => 'required|string'
        ]);

        // Excel::queueImport(new RekapBantuanImport($request->agama_id), $request->file('file'));
        try {
           $import =  Excel::import(new RekapBantuanImport($request->agama_id,Auth::user()->satker_id,$request->bantuan_id,$request->type), $request->file('file'));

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
     * Select publish
     *
     * @return \Illuminate\Http\Response
    */
    public function selectedPublish(Request $request)
    {
      
        
        DB::beginTransaction();
        try {
            
            foreach($request->selector as $k){
                $this->rekapBantuan->update(['status_publish' => 1], $k);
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
                $this->rekapBantuan->update(['status_publish' => 0], $k);
            }
            
            DB::commit();
            return $this->ok(null, count($request->selector) .' data berhasil diunpublish');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->oops($e->getMessage());
        }
    }

    /**
     * set all publish rekap bantuan
     *
     * @return \Illuminate\Http\Response
    */
    public function setAllPublish(Request $request)
    {
      
        DB::beginTransaction();
        try {

            $data = RekapBantuan::where('bantuan_id', $request->bantuan_id)->get();

            foreach($data as $k){
                $this->rekapBantuan->update(['status_publish' => $request->status_publish], $k->id);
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
