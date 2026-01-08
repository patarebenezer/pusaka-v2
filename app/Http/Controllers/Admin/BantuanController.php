<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\BantuanRequest;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\BantuanImport;
use App\Models\Bantuan;
use App\Models\Direktorat;
use App\Models\Satker;
use App\Models\KategoriBeasiswaBantuan;
use App\Repositories\{
    BantuanRepository,
    DitjenRepository,
    DirektoratRepository,
    AgamaRepository
};
use DB, Route;
use Illuminate\Support\Facades\Validator;
use App\Models\KelolaMenu;

class BantuanController extends Controller
{
    /**
     * Repository constructor.
     * define repository as variable
     * 
     * @param BantuanRepository $bantuan
     * @param DitjenRepository $ditjen
     * @param DirektoratRepository $direktorat
     * @param AgamaRepository $agama
     * @return mixed
     */
    public function __construct(
        BantuanRepository $bantuan,
        DitjenRepository $ditjen,
        DirektoratRepository $direktorat,
        AgamaRepository $agama
    )
    {
        $this->bantuan  = $bantuan;
        $this->ditjen = $ditjen;
        $this->direktorat  = $direktorat;
        $this->agama  = $agama;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $kelolaMenu = KelolaMenu::get();

        return view('admin.bantuan.index',compact('kelolaMenu','request'));
    }

    /**
     * Return a responses data for datatable
     * 
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function data(Request $request)
    {
        $data = $this->bantuan->paginate($request);

        $start = $request->get("start"); 

        $search_arr = $request->get('search'); 

        $searchValue = $search_arr['value']; 

        $totalRecords = Bantuan::select('count(*) as allcount')
        ->when($request->has('jenis'), function ($query) use ($request) {
            $query->where('jenis', $request->jenis);
        })
        ->when($request->has('status_publish'), function ($query) use ($request) {
            $query->where('status_publish', $request->status_publish);
        })
        ->when($request->has('satker_id'), function ($query) use ($request) {
            $query->where('satker_id', $request->satker_id);
        })->count(); 

        $totalRecordswithFilter = Bantuan::select('count(*) as allcount')
        ->when($request->has('jenis'), function ($query) use ($request) {
            $query->where('jenis', $request->jenis);
        })
        ->when($request->has('status_publish'), function ($query) use ($request) {
            $query->where('status_publish', $request->status_publish);
        })
        ->when($request->has('satker_id'), function ($query) use ($request) {
            $query->where('satker_id', $request->satker_id);
        })
        ->where('nama_bantuan', 'like', '%' .$searchValue . '%')
        ->count();

        $data_arr = array(); 

        $sno = $start+1; 

        foreach($data as $record){ 
 
            $linkRekap = "";

            if($record->jenis=='bantuan'){
                $linkRekap = route('admin.rekapBantuan.index',[$record->id]);
            }else{
                $linkRekap = route('admin.rekapBeasiswa.index',[$record->id]);
            }

            $aksi = '<div class="btn-group btn-group-sm">
                <a type="button" class="btn btn-icon btn-primary" href="'. route('admin.bantuan.edit', [$record->id]) .'?jenis='.$request->jenis.'"><i class="fa fa-fw fa-edit"></i></a>
                <button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('admin.bantuan.destroy', [$record->id]) . '`)"><i class="fa fa-fw fa-trash"></i></button>
                <a type="button" class="btn btn-icon btn-success" href="'.$linkRekap.'"><i class="fa fa-fw fa-file-text"></i> Rekap</a>
            </div>';

            if($record->status_publish==1) {
                $buttonPublish = '<span class="badge badge-success mr-1 mb-1 mt-1">Published</span>';
            }else {
                $buttonPublish = '<span class="badge badge-danger mr-1 mb-1 mt-1">Unpublished</span>';
            }



            $data_arr[] = array( 
                "DT_RowIndex" => $sno++, 
                "checkbox" => '<input name="selector[]" class="selector form-control" type="checkbox" value="'.$record->id.'" />',
                "satker" => $record->satker->nama_satker ?? '-', 
                "penyelengara" => $record->penyelenggara, 
                "agama" => $record->agama->nama_agama, 
                "type" => $record->type, 
                "jenis" => $record->jenis, 
                "nama_bantuan" => $record->nama_bantuan,
                "target_penerima_bantuan" => $record->target_penerima_bantuan ?? "-",
                "tanggal_pembukaan" => $record->tanggal_pembukaan ?? "-",
                "tanggal_penutupan" => $record->tanggal_penutupan ?? "-",
                "kuota_penerima" => $record->kuota_penerima ?? "-",
                "link_pendaftaran" => $record->juknis_link ?? "-",
                "cakupan" => $record->cakupan ?? "-",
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
    public function create(Request $request)
    {
        $listDitjen = $this->ditjen->all();
        $listAgama = $this->agama->list('nama_agama');
        $kelolaMenu = KelolaMenu::get();
        $satker = Satker::pluck('nama_satker', 'id');

        return view('admin.bantuan.form', compact('listDitjen','listAgama','kelolaMenu','request','satker'));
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

            if($request->jenis=='bantuan'){
                
                if($request->agama_id==1&&$request->type=='pendidikan'){
                    $validator = Validator::make($request->all(), [
                        'penyelenggara' => 'required',
                        'agama_id' => 'required',
                        'type' => 'required',
                        'tahun' => 'required',
                        'nama_bantuan' => 'required',
                        'tanggal_pembukaan' => 'required',
                        'tanggal_penutupan' => 'required',
                        'pendis' => 'required',
                        'thumbnail' => 'nullable|mimes:jpg,jpeg,png|max:2000',
                        'file_juknis' => 'nullable|mimes:pdf|max:2000'
                    ],[
                        'penyelenggara' => 'Penyelenggara wajib disi!',
                        'agama_id' => 'Agama wajib disi!',
                        'type' => 'Tipe bantuan wajib disi!',
                        'tahun' => 'Tahun wajib disi!',
                        'nama_bantuan' => 'Nama bantuan  wajib disi!',
                        'tanggal_pembukaan' => 'Tanggal pembukaan wajib disi!',
                        'tanggal_penutupan' => 'Tanggal penutupan wajib disi!',
                        'pendis' => 'Eselon Pendis wajib disi!',
                        'thumbnail.max' => 'Ukuran maksimal thumbnail 2MB!',
                        'thumbnail.mimes' => 'Format file thumbnail wajib jpg/jpeg/png!',
                        'file_juknis.max' => 'Ukuran maksimal file juknis 2MB!',
                        'file_juknis.mimes' => 'Format file juknis wajib pdf!'
                    ]);

                }else{

                    $validator = Validator::make($request->all(), [
                        'penyelenggara' => 'required',
                        'agama_id' => 'required',
                        'type' => 'required',
                        'tahun' => 'required',
                        'nama_bantuan' => 'required',
                        'tanggal_pembukaan' => 'required',
                        'tanggal_penutupan' => 'required',
                        'thumbnail' => 'nullable|mimes:jpg,jpeg,png|max:2000',
                        'file_juknis' => 'nullable|mimes:pdf|max:2000'
                    ],[
                        'penyelenggara' => 'Penyelenggara wajib disi!',
                        'agama_id' => 'Agama wajib disi!',
                        'type' => 'Tipe bantuan wajib disi!',
                        'tahun' => 'Tahun wajib disi!',
                        'nama_bantuan' => 'Nama bantuan  wajib disi!',
                        'tanggal_pembukaan' => 'Tanggal pembukaan wajib disi!',
                        'tanggal_penutupan' => 'Tanggal penutupan wajib disi!',
                        'thumbnail.max' => 'Ukuran maksimal thumbnail 2MB!',
                        'thumbnail.mimes' => 'Format file thumbnail wajib jpg/jpeg/png!',
                        'file_juknis.max' => 'Ukuran maksimal file juknis 2MB!',
                        'file_juknis.mimes' => 'Format file juknis wajib pdf!'
                    ]);

                }

            }else{

                if($request->agama_id==1){

                    $validator = Validator::make($request->all(), [
                        'penyelenggara' => 'required',
                        'agama_id' => 'required',
                        'tahun' => 'required',
                        'nama_bantuan' => 'required',
                        'tanggal_pembukaan' => 'required',
                        'tanggal_penutupan' => 'required',
                        'pendis' => 'required',
                        'thumbnail' => 'nullable|mimes:jpg,jpeg,png|max:2000',
                        'file_juknis' => 'nullable|mimes:pdf|max:2000'
                    ],[
                        'penyelenggara' => 'Penyelenggara wajib disi!',
                        'agama_id' => 'Agama wajib disi!',
                        'tahun' => 'Tahun wajib disi!',
                        'nama_bantuan' => 'Nama bantuan  wajib disi!',
                        'tanggal_pembukaan' => 'Tanggal pembukaan wajib disi!',
                        'tanggal_penutupan' => 'Tanggal penutupan wajib disi!',
                        'pendis' => 'Eselon Pendis wajib disi!',
                        'thumbnail.max' => 'Ukuran maksimal thumbnail 2MB!',
                        'thumbnail.mimes' => 'Format file thumbnail wajib jpg/jpeg/png!',
                        'file_juknis.max' => 'Ukuran maksimal file juknis 2MB!',
                        'file_juknis.mimes' => 'Format file juknis wajib pdf!'
                    ]);

                }else{

                    $validator = Validator::make($request->all(), [
                        'penyelenggara' => 'required',
                        'agama_id' => 'required',
                        'tahun' => 'required',
                        'nama_bantuan' => 'required',
                        'tanggal_pembukaan' => 'required',
                        'tanggal_penutupan' => 'required',
                        'thumbnail' => 'nullable|mimes:jpg,jpeg,png|max:2000',
                        'file_juknis' => 'nullable|mimes:pdf|max:2000'
                    ],[
                        'penyelenggara' => 'Penyelenggara wajib disi!',
                        'agama_id' => 'Agama wajib disi!',
                        'tahun' => 'Tahun wajib disi!',
                        'nama_bantuan' => 'Nama bantuan  wajib disi!',
                        'tanggal_pembukaan' => 'Tanggal pembukaan wajib disi!',
                        'tanggal_penutupan' => 'Tanggal penutupan wajib disi!',
                        'thumbnail.max' => 'Ukuran maksimal thumbnail 2MB!',
                        'thumbnail.mimes' => 'Format file thumbnail wajib jpg/jpeg/png!',
                        'file_juknis.max' => 'Ukuran maksimal file juknis 2MB!',
                        'file_juknis.mimes' => 'Format file juknis wajib pdf!'
                    ]);
                }

            }

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } 

            $data = [
                'penyelenggara' => $request->penyelenggara,
                'agama_id' => $request->agama_id,
                'jenis' => $request->jenis,
                'nama_bantuan' => $request->nama_bantuan,
                'tahun' => $request->tahun,
                'target_penerima_bantuan' => $request->target_penerima_bantuan ?? null,
                'tanggal_pembukaan' => $request->tanggal_pembukaan ?? null,
                'tanggal_penutupan' => $request->tanggal_penutupan ?? null,
                'kuota_penerima' => $request->kuota_penerima ?? 0,
                'juknis_link' => $request->link_pendaftaran ?? null,
                'cakupan' => $request->cakupan ?? null,
                'status_publish' => ($request->has('status_publish')) ? 1 : 0,
                'satker_id' => $request->satker_id ?? null,
                'type' => $request->type,
                'pendis' => $request->pendis
            ];

            if($request->hasFile('thumbnail'))
            {
                $data['thumbnail'] = uploadFile('path_thumbnail', $request->file('thumbnail'), 'path_thumbnail');
            }

            if($request->hasFile('file_juknis'))
            {
                $data['file_juknis'] = uploadFile('file_juknis', $request->file('file_juknis'), 'file_juknis');
            }

            $this->bantuan->create($data);

            DB::commit();
            return redirect('admin/bantuan?jenis='.$request->jenis)->withSuccess('Data berhasil ditambah!');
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
    public function edit($id,Request $request)
    {
        $data = $this->bantuan->find($id);
        $listDitjen = $this->ditjen->all();
        $listAgama = $this->agama->list('nama_agama');
        $kelolaMenu = KelolaMenu::get();
        $satker = Satker::pluck('nama_satker', 'id');

        return view('admin.bantuan.form', compact('data','listDitjen','listAgama','kelolaMenu','satker','request'));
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
        $dataLama = $this->bantuan->find($id);
        DB::beginTransaction();
        try {

            if($request->jenis=='bantuan'){
                $validator = Validator::make($request->all(), [
                    'penyelenggara' => 'required',
                    'agama_id' => 'required',
                    'type' => 'required',
                    'tahun' => 'required',
                    'nama_bantuan' => 'required',
                    'tanggal_pembukaan' => 'required',
                    'tanggal_penutupan' => 'required',
                    'thumbnail' => 'nullable|mimes:jpg,jpeg,png|max:2000',
                    'file_juknis' => 'nullable|mimes:pdf|max:2000'
                ],[
                    'penyelenggara' => 'Penyelenggara wajib disi!',
                    'agama_id' => 'Agama wajib disi!',
                    'type' => 'Tipe bantuan wajib disi!',
                    'tahun' => 'Tahun wajib disi!',
                    'nama_bantuan' => 'Nama bantuan  wajib disi!',
                    'tanggal_pembukaan' => 'Tanggal pembukaan wajib disi!',
                    'tanggal_penutupan' => 'Tanggal penutupan wajib disi!',
                    'thumbnail.max' => 'Ukuran maksimal thumbnail 2MB!',
                    'thumbnail.mimes' => 'Format file thumbnail wajib jpg/jpeg/png!',
                    'file_juknis.max' => 'Ukuran maksimal file juknis 2MB!',
                    'file_juknis.mimes' => 'Format file juknis wajib pdf!'
                ]);
            }else{

                $validator = Validator::make($request->all(), [
                    'penyelenggara' => 'required',
                    'agama_id' => 'required',
                    'tahun' => 'required',
                    'nama_bantuan' => 'required',
                    'tanggal_pembukaan' => 'required',
                    'tanggal_penutupan' => 'required',
                    'thumbnail' => 'nullable|mimes:jpg,jpeg,png|max:2000',
                    'file_juknis' => 'nullable|mimes:pdf|max:2000'
                ],[
                    'penyelenggara' => 'Penyelenggara wajib disi!',
                    'agama_id' => 'Agama wajib disi!',
                    'tahun' => 'Tahun wajib disi!',
                    'nama_bantuan' => 'Nama bantuan  wajib disi!',
                    'tanggal_pembukaan' => 'Tanggal pembukaan wajib disi!',
                    'tanggal_penutupan' => 'Tanggal penutupan wajib disi!',
                    'thumbnail.max' => 'Ukuran maksimal thumbnail 2MB!',
                    'thumbnail.mimes' => 'Format file thumbnail wajib jpg/jpeg/png!',
                    'file_juknis.max' => 'Ukuran maksimal file juknis 2MB!',
                    'file_juknis.mimes' => 'Format file juknis wajib pdf!'
                ]);

            }
            
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } 

            $data = [
                'penyelenggara' => $request->penyelenggara,
                'agama_id' => $request->agama_id,
                'jenis' => $request->jenis,
                'nama_bantuan' => $request->nama_bantuan,
                'tahun' => $request->tahun,
                'target_penerima_bantuan' => $request->target_penerima_bantuan ?? null,
                'tanggal_pembukaan' => $request->tanggal_pembukaan ?? null,
                'tanggal_penutupan' => $request->tanggal_penutupan ?? null,
                'kuota_penerima' => $request->kuota_penerima ?? 0,
                'juknis_link' => $request->link_pendaftaran ?? null,
                'cakupan' => $request->cakupan ?? null,
                'status_publish' => ($request->has('status_publish')) ? 1 : 0,
                'satker_id' => $request->satker_id ?? null,
                'type' => $request->type,
                'pendis' => $request->pendis
            ];

            if($request->hasFile('thumbnail'))
            {
                if($dataLama->thumbnail!=null){
                    removeFile($dataLama->thumbnail);
                }    
                $data['thumbnail'] = uploadFile('path_thumbnail', $request->file('thumbnail'), 'path_thumbnail');
            }

            if($request->hasFile('file_juknis'))
            {
                if($dataLama->file_juknis!=null){
                    removeFile($dataLama->file_juknis);
                }
                $data['file_juknis'] = uploadFile('file_juknis', $request->file('file_juknis'), 'file_juknis');
            }

            $this->bantuan->update($data, $id);

            DB::commit();
            return redirect('admin/bantuan?jenis='.$request->jenis)->withSuccess('Data berhasil diubah!');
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
        $data = $this->bantuan->find($id);

        abort_if(!$data, 404);

        DB::beginTransaction();
        try {

            if($data->thumbnail!=null){
                removeFile($data->thumbnail);
            }
           
            if($data->file_juknis!=null){
                removeFile($data->file_juknis);
            }
            
            $this->bantuan->delete($id);
            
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
    public function import(Request $request)
    {        
        $listDitjen = $this->ditjen->all();
        $listAgama = $this->agama->list('nama_agama');
        $kelolaMenu = KelolaMenu::get();
        $satker = Satker::pluck('nama_satker', 'id');
        
        return view('admin.bantuan.import', compact('listDitjen','listAgama','kelolaMenu','request','satker'));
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
            'agama_id' => 'required|integer'
        ]);

        try {

            Excel::import(new BantuanImport($request->agama_id,$request->satker_id,$request->jenis,$request->pendis,$request->type), $request->file('file'));
        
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
                $this->bantuan->update(['status_publish' => 1], $k);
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
                $this->bantuan->update(['status_publish' => 0], $k);
            }
            
            DB::commit();
            return $this->ok(null, count($request->selector) .' data berhasil diunpublish');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->oops($e->getMessage());
        }
    }
}
