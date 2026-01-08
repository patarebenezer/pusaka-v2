<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\VideoPelajaranRequest;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\VideoPelajaranImport;
use App\Repositories\{
    VideoPelajaranRepository,
    AgamaRepository
};
use DB, Storage;
use App\Models\KelolaMenu;
use Validator;

class VideoPelajaranController extends Controller
{
    /**
     * Repository constructor.
     * define repository as variable
     *
     * @param VideoPelajaranRepository $videoPelajaran
     * @param AgamaRepository $agama
     * @return mixed
     */
    public function __construct(
        VideoPelajaranRepository $videoPelajaran,
        AgamaRepository $agama
    )
    {
        $this->videoPelajaran  = $videoPelajaran;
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

        return view('admin.video_pelajaran.index',compact('kelolaMenu'));
    }

    /**
     * Return a responses data for datatable
     *
     * @return \Illuminate\Http\Response
     */
    public function data()
    {
        $data = $this->videoPelajaran->isPublish();

        return datatables($data)
            ->addIndexColumn()
            ->addColumn('nama_agama', function ($data){
                return $data->agama->nama_agama;
            })
            ->editColumn('video_url', function ($data){
                return '<a class="badge badge-success mr-1 mb-1 mt-1" href="'. $data->video_url .'"><i class="fa fa-fw fa-eye mr-2"></i>Lihat</a>';
            })
            ->editColumn('path_thumbnail', function ($data){
                if ($data->path_thumbnail) {
                    $button = '<a class="badge badge-success mr-1 mb-1 mt-1" href="'. $data->path_thumbnail .'"><i class="fa fa-fw fa-eye mr-2"></i>Lihat</a>';
                } else {
                    $button = '<span class="badge badge-danger mr-1 mb-1 mt-1">Tidak ada</span>';
                }
                return $button;
            })
            ->editColumn('status_publish', function ($data){
                if ($data->status_publish) {
                    $button = '<span class="badge badge-success mr-1 mb-1 mt-1">Published</span>';
                } else {
                    $button = '<span class="badge badge-danger mr-1 mb-1 mt-1">Unpublished</span>';
                }
                return $button;
            })
            ->addColumn('aksi', function ($data) {
                return '
                <div class="btn-group btn-group-sm">
                    <a type="button" class="btn btn-icon btn-primary" href="'. route('admin.video_pelajaran.edit', $data->id) .'" data-cy="edit"><i class="fa fa-fw fa-edit"></i></a>
                    <button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('admin.video_pelajaran.destroy', $data->id) . '`)" data-cy="delete"><i class="fa fa-fw fa-trash"></i></button>
                </div>';
            })
            ->rawColumns(['aksi', 'status_publish', 'path_thumbnail', 'video_url'])
            ->toJson(true);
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

        return view('admin.video_pelajaran.form', compact('listAgama','kelolaMenu'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  VideoPelajaranRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if($request->type_video=='lokal'){
            $validator = Validator::make($request->all(),[
                    'agama_id' => 'required|integer',
                    'jenjang' => 'required|string',
                    'judul' => 'required|string',
                    'video_lokal' => 'required|file|mimes:mp4,mov,mkv,ogg|max:100000',
                    'type_video' => 'required|string',
                    'status_publish' => 'required|integer',
                    'path_thumbnail' => 'nullable|mimes:jpg,jpeg,png|max:2048',
                ]
            );
        }else{
            $validator = Validator::make($request->all(),[
                    'agama_id' => 'required|integer',
                    'jenjang' => 'required|string',
                    'judul' => 'required|string',
                    'video_youtube' => 'required|string',
                    'type_video' => 'required|string',
                    'status_publish' => 'required|integer',
                    'path_thumbnail' => 'nullable|mimes:jpg,jpeg,png|max:2048',
                ]
            );
        }

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {

            $data = array(
                'agama_id' => $request->agama_id,
                'jenjang' => $request->jenjang,
                'judul' => $request->judul,
                'type_video' => $request->type_video,
                'status_publish' => $request->status_publish
            );

            if($request->type_video=='lokal'){
                if($request->hasFile('video_lokal')) {
                    $uploadVideo = uploadFile('video_pelajaran', $request->file('video_lokal'), 'video_pelajaran');
                    $data['video_url'] = config('do.url').$uploadVideo;
                }
            }else{
                $data['video_url'] = $request->video_youtube;
            }

            if($request->hasFile('path_thumbnail')) {
                $uploadThumbnail = uploadFile('path_thumbnail', $request->file('path_thumbnail'), 'path_thumbnail');
                $data['path_thumbnail'] = config('do.url').$uploadThumbnail;
            }

            $this->videoPelajaran->create($data);

            DB::commit();
            return redirect()->route('admin.video_pelajaran.index')->withSuccess('Data berhasil ditambah!');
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
        $data = $this->videoPelajaran->find($id);
        $listAgama = $this->agama->list('nama_agama');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.video_pelajaran.form', compact('data', 'listAgama','kelolaMenu'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  VideoPelajaranRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {

        if($request->type_video=='lokal'){
            $validator = Validator::make($request->all(),[
                    'agama_id' => 'required|integer',
                    'jenjang' => 'required|string',
                    'judul' => 'required|string',
                    'video_lokal' => 'nullable|mimes:mp4,mov,mkv,ogg|max:100000',
                    'type_video' => 'required|string',
                    'status_publish' => 'required|integer',
                    'path_thumbnail' => 'nullable|mimes:jpg,jpeg,png|max:2048',
                ]
            );
        }else{
            $validator = Validator::make($request->all(),[
                    'agama_id' => 'required|integer',
                    'jenjang' => 'required|string',
                    'judul' => 'required|string',
                    'video_youtube' => 'nullable|string',
                    'type_video' => 'required|string',
                    'status_publish' => 'required|integer',
                    'path_thumbnail' => 'nullable|mimes:jpg,jpeg,png|max:2048',
                ]
            );
        }

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $this->videoPelajaran->find($id);
        abort_if(!$data, 404);

        $dataEdit = array(
            'agama_id' => $request->agama_id,
            'jenjang' => $request->jenjang,
            'judul' => $request->judul,
            'type_video' => $request->type_video,
            'status_publish' => $request->status_publish
        );

        if($request->type_video=='lokal'){
            if($request->hasFile('video_lokal')) {
                $uploadVideo = uploadFile('video_pelajaran', $request->file('video_lokal'), 'video_pelajaran');
                $dataEdit['video_url'] = config('do.url').$uploadVideo;
            }
        }else{
            $dataEdit['video_url'] = $request->video_youtube;
        }

        if($request->hasFile('path_thumbnail')) {
            $uploadThumbnail = uploadFile('path_thumbnail', $request->file('path_thumbnail'), 'path_thumbnail');
            $dataEdit['path_thumbnail'] = config('do.url').$uploadThumbnail;
        }

        $this->videoPelajaran->update($dataEdit, $id);

        return redirect()->route('admin.video_pelajaran.index')->withSuccess('Data berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = $this->videoPelajaran->find($id);

        abort_if(!$data, 404);

        DB::beginTransaction();
        try {
            $this->videoPelajaran->delete($id);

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

        return view('admin.video_pelajaran.import', compact('listAgama','kelolaMenu'));
    }

    /**
     * Importing data to VideoPelajaran model.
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

        Excel::import(new VideoPelajaranImport($request->agama_id), $request->file('file'));
        return redirect()->route('admin.video_pelajaran.index')->withSuccess('Data berhasil diimport');
    }
}
