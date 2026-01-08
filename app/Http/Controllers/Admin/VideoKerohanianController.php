<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\VideoKerohanianRequest;
use App\Imports\VideoKerohanianImport;
use App\Models\KelolaMenu;
use App\Repositories\AgamaRepository;
use App\Repositories\VideoKerohanianRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Validator;

class VideoKerohanianController extends Controller
{
    private $videoKerohanian;
    private $agama;

    /**
     * Repository constructor.
     * define repository as variable
     * 
     * @param VideoKerohanianRepository $videoKerohanian
     * @param AgamaRepository $agama
     * @return mixed
     */
    public function __construct(
        VideoKerohanianRepository $videoKerohanian,
        AgamaRepository $agama
    ) {
        $this->videoKerohanian  = $videoKerohanian;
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

        return view('admin.video_kerohanian.index', compact('kelolaMenu'));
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

        return view('admin.video_kerohanian.form', compact('listAgama', 'kelolaMenu'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  VideoKerohanianRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if($request->type_video=='lokal'){
            $validator = Validator::make($request->all(),[
                    'agama_id' => 'required|integer',
                    'judul' => 'required|string',
                    'video_lokal' => 'required|file|mimes:mp4,mov,ogg|max:102400',
                    'type_video' => 'required|string',
                    'status_publish' => 'required|integer',
                    'path_thumbnail' => 'nullable|mimes:jpg,jpeg,png|max:2048',
                ],
                [
                    'required' => 'data wajib di isi',
                    'mimes' => 'file harus berupa berkas berjenis: :values.',
                ]
            );
        }else{
            $validator = Validator::make($request->all(),[
                    'agama_id' => 'required|integer',
                    'judul' => 'required|string',
                    'video_youtube' => 'required|string',
                    'status_publish' => 'required|integer',
                    'type_video' => 'required|string',
                    'path_thumbnail' => 'nullable|mimes:jpg,jpeg,png|max:2048',
                ],
                [
                    'required' => 'data wajib di isi',
                    'mimes' => 'file harus berupa berkas berjenis: :values.',
                ]
            );
        }
    
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }   

        DB::beginTransaction();
        try {

            $dataEdit = array(
                'agama_id' => $request->agama_id,
                'judul' => $request->judul,
                'type_video' => $request->type_video,
                'status_publish' => $request->status_publish
            );

            if($request->type_video=='lokal'){
                if($request->hasFile('video_lokal')) {
                    $uploadVideo = uploadFile('video_kerohanian', $request->file('video_lokal'), 'video_kerohanian');
                    $dataEdit['video_url'] = config('do.url').$uploadVideo;
                }
            }else{
                $dataEdit['video_url'] = $request->video_youtube;
            }

            if($request->hasFile('path_thumbnail')) {
                $dataEdit['path_thumbnail'] = uploadFile('path_thumbnail', $request->file('path_thumbnail'), 'path_thumbnail');
            }

            $this->videoKerohanian->create($dataEdit);

            DB::commit();
            return redirect()->route('admin.video_kerohanian.index')->withSuccess('Data berhasil ditambah!');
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
        $data = $this->videoKerohanian->find($id);
        $listAgama = $this->agama->list('nama_agama');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.video_kerohanian.form', compact('data', 'listAgama', 'kelolaMenu'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  VideoKerohanianRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if($request->type_video=='lokal'){
            $validator = Validator::make($request->all(),[
                    'agama_id' => 'required|integer',
                    'judul' => 'required|string',
                    'video_lokal' => 'nullable|mimes:mp4,mov,mkv,ogg|max:100000',
                    'type_video' => 'required|string',
                    'status_publish' => 'required|integer',
                    'path_thumbnail' => 'nullable|mimes:jpg,jpeg,png|max:2048',
                ],
                [
                    'required' => 'data wajib di isi',
                    'mimes' => 'file harus berupa berkas berjenis: :values.',
                ]
            );
        }else{
            $validator = Validator::make($request->all(),[
                    'agama_id' => 'required|integer',
                    'judul' => 'required|string',
                    'video_youtube' => 'required|string',
                    'status_publish' => 'required|integer',
                    'type_video' => 'required|string',
                    'path_thumbnail' => 'nullable|mimes:jpg,jpeg,png|max:2048',
                ],
                [
                    'required' => 'data wajib di isi',
                    'mimes' => 'file harus berupa berkas berjenis: :values.',
                ]
            );
        }
    
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {

            $data = $this->videoKerohanian->find($id);
            abort_if(!$data, 404);

            $dataEdit = array(
                'agama_id' => $request->agama_id,
                'judul' => $request->judul,
                'type_video' => $request->type_video,
                'status_publish' => $request->status_publish
            );

            if($request->type_video=='lokal'){
                
                if($data->type_video=='lokal'){
                   removeFile(explode("/",$data->video_url)[4].'/'.explode("/",$data->video_url)[5]);
                }
            
                if($request->hasFile('video_lokal')) {
                    $uploadVideo = uploadFile('video_kerohanian', $request->file('video_lokal'), 'video_kerohanian');
                    $dataEdit['video_url'] = config('do.url').$uploadVideo;
                }
            }else{
                if($data->type_video=='lokal'){
                    removeFile(explode("/",$data->video_url)[4].'/'.explode("/",$data->video_url)[5]);
                }
                
                $dataEdit['video_url'] = $request->video_youtube;
            }

            if($request->hasFile('path_thumbnail')) {
                removeFile($data->path_thumbnail);
                $dataEdit['path_thumbnail'] = uploadFile('path_thumbnail', $request->file('path_thumbnail'), 'path_thumbnail');
            }

            $this->videoKerohanian->update($dataEdit, $id);

            DB::commit();
            return redirect()->route('admin.video_kerohanian.index')->withSuccess('Data berhasil diubah!');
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
        $data = $this->videoKerohanian->find($id);

        abort_if(!$data, 404);

        DB::beginTransaction();
        try {
            $this->videoKerohanian->delete($id);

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

        return view('admin.video_kerohanian.import', compact('listAgama', 'kelolaMenu'));
    }

    /**
     * Importing data to VideoKerohanian model.
     * 
     * Request object 'agama_id' and 'file' is required
     * @param Request $request
     * @return \Illuminate\Support\Collection
     */
    public function fileImport(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|mimes:csv,xls,xlsx|max:16048',
            'agama_id' => 'required|integer'
        ]);

        Excel::import(new VideoKerohanianImport($request->agama_id), $request->file('file'));
        return redirect()->route('admin.video_kerohanian.index')->withSuccess('Data berhasil diimport');
    }
}
