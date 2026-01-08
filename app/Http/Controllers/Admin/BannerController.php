<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\BannerRequest;
use App\Repositories\{
    BannerRepository
};
use DB, Storage, Route;
use App\Models\KelolaMenu;
use Validator;

class BannerController extends Controller
{
    /**
     * Repository constructor.
     * define repository as variable
     * 
     * @param BannerRepository $banner
     * @return mixed
     */
    public function __construct(
        BannerRepository $banner
    )
    {
        $this->banner  = $banner;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $kelolaMenu = KelolaMenu::get();
        return view('admin.banner.index',compact('kelolaMenu'));
    }

    /**
     * Return a responses data for datatable
     *
     * @return \Illuminate\Http\Response
     */
    public function data()
    {
        $data = $this->banner->all();

        return datatables($data)
            ->addIndexColumn()
            ->editColumn('path_banner', function ($data){
                if ($data->path_banner) {
                    $button = '<a class="badge badge-success mr-1 mb-1 mt-1" href="'. config('do.url').$data->path_banner .'"><i class="fa fa-fw fa-eye mr-2"></i>Lihat</a>';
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
                    <a type="button" class="btn btn-icon btn-primary" href="'. route('admin.banner.edit', $data->id) .'" data-cy="edit"><i class="fa fa-fw fa-edit"></i></a>
                    <button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('admin.banner.destroy', $data->id) . '`)" data-cy="delete"><i class="fa fa-fw fa-trash"></i></button>
                </div>';
            })
            ->rawColumns(['aksi', 'status_publish', 'path_thumbnail', 'path_banner'])
            ->toJson(true);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $kelolaMenu = KelolaMenu::get();
        return view('admin.banner.form',compact('kelolaMenu'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        if($request->type_action=='webview'){
            $validator = Validator::make($request->all(),[
                    'title' => 'required|string',
                    'path_banner' => 'nullable|mimes:jpg,jpeg,png,webp|max:2048',
                    'status_publish' => 'required|integer',
                    'type_action' => 'required|string',
                    'link' => 'required|string'
                ],
                [
                    'required' => 'data wajib di isi',
                    'mimes' => 'file harus berupa berkas berjenis: :values.',
                ]
            );
        }else if($request->type_action=='file'){
            $validator = Validator::make($request->all(),[
                    'title' => 'required|string',
                    'path_banner' => 'nullable|mimes:jpg,jpeg,png,webp|max:2048',
                    'status_publish' => 'required|integer',
                    'type_action' => 'required|string',
                    'path_file' => 'required|mimes:pdf|max:100000'
                ],
                [
                    'required' => 'data wajib di isi',
                    'mimes' => 'file harus berupa berkas berjenis: :values.',
                ]
            );
        }else if($request->type_action=='video'){
            $validator = Validator::make($request->all(),[
                    'title' => 'required|string',
                    'path_banner' => 'nullable|mimes:jpg,jpeg,png,webp|max:2048',
                    'status_publish' => 'required|integer',
                    'type_action' => 'required|string',
                    'path_file' => 'required|mimes:mp4,mov,mkv,ogg|max:100000'
                ],
                [
                    'required' => 'data wajib di isi',
                    'mimes' => 'file harus berupa berkas berjenis: :values.',
                ]
            );
        }else{
            $validator = Validator::make($request->all(),[
                    'title' => 'required|string',
                    'path_banner' => 'nullable|mimes:jpg,jpeg,png,webp|max:2048',
                    'status_publish' => 'required|integer'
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

            $data = array(
                'title' => $request->title,
                'status_publish' => $request->status_publish,
                'type_action' => $request->type_action,
                'link' => $request->link ?? null
            );

            if($request->hasFile('path_banner'))
            {
                $data['path_banner'] = uploadFile('path_banner', $request->file('path_banner'), 'path_banner');
            }

            if($request->hasFile('path_file'))
            {
                $data['path_file'] = uploadFile('path_file', $request->file('path_file'), 'path_'.$request->type_action);
            }

            $this->banner->create($data);

            DB::commit();
            return redirect()->route('admin.banner.index')->withSuccess('Data berhasil ditambah!');
        } catch (\Exception $e) {
            DB::rollBack();
            logger('Error : ', [ 'action' => Route::currentRouteAction(), 'type' => 'create_banner', 'message' => $e]);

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
        $data = $this->banner->find($id);
        $kelolaMenu = KelolaMenu::get();
        return view('admin.banner.form', compact('data','kelolaMenu'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  BannerRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        
        if($request->type_action=='webview'){
            $validator = Validator::make($request->all(),[
                    'title' => 'required|string',
                    'path_banner' => 'nullable|mimes:jpg,jpeg,png,webp|max:2048',
                    'status_publish' => 'required|integer',
                    'type_action' => 'required|string',
                    'link' => 'required|string'
                ],
                [
                    'required' => 'data wajib di isi',
                    'mimes' => 'file harus berupa berkas berjenis: :values.',
                ]
            );
        }else if($request->type_action=='file'){
            $validator = Validator::make($request->all(),[
                    'title' => 'required|string',
                    'path_banner' => 'nullable|mimes:jpg,jpeg,png,webp|max:2048',
                    'status_publish' => 'required|integer',
                    'type_action' => 'nullable|string',
                    'path_file' => 'nullable|mimes:pdf|max:100000'
                ],
                [
                    'required' => 'data wajib di isi',
                    'mimes' => 'file harus berupa berkas berjenis: :values.',
                ]
            );
        }else if($request->type_action=='video'){
            $validator = Validator::make($request->all(),[
                    'title' => 'required|string',
                    'path_banner' => 'nullable|mimes:jpg,jpeg,png,webp|max:2048',
                    'status_publish' => 'required|integer',
                    'type_action' => 'nullable|string',
                    'path_file' => 'nullable|mimes:mp4,mov,mkv,ogg|max:100000'
                ],
                [
                    'required' => 'data wajib di isi',
                    'mimes' => 'file harus berupa berkas berjenis: :values.',
                ]
            );
        }else{
            $validator = Validator::make($request->all(),[
                    'title' => 'required|string',
                    'path_banner' => 'nullable|mimes:jpg,jpeg,png,webp|max:2048',
                    'status_publish' => 'required|integer'
                ],
                [
                    'required' => 'data wajib di isi',
                    'mimes' => 'file harus berupa berkas berjenis: :values.',
                ]
            );
        }

        if($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }   

        $data = $this->banner->find($id);
        abort_if(!$data, 404);

        $dataEdit = array(
            'title' => $request->title,
            'status_publish' => $request->status_publish,
            'type_action' => $request->type_action,
            'link' => $request->link ?? null
        );

        if($request->hasFile('path_banner'))
        {
            removeFile($data->path_banner);
            $dataEdit['path_banner'] = uploadFile('path_banner', $request->file('path_banner'), 'path_banner');
        }

        if($request->hasFile('path_file'))
        {
            removeFile($data->path_file);
            $dataEdit['path_file'] = uploadFile('path_file', $request->file('path_file'), 'path_'.$request->type_action);
        }

        $this->banner->update($dataEdit, $id);

        return redirect()->route('admin.banner.index')->withSuccess('Data berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = $this->banner->find($id);

        abort_if(!$data, 404);

        DB::beginTransaction();
        try {

            removeFile($data->path_banner);

            $this->banner->delete($id);
            
            DB::commit();
            return $this->ok(null, 'Data berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->oops($e->getMessage());
        }
    }
}
