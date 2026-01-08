<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\BukuPelajaranRequest;
use App\Repositories\{
    BukuPelajaranRepository,
    AgamaRepository
};
use DB, Storage;
use App\Models\KelolaMenu;

class BukuPelajaranController extends Controller
{
    /**
     * Repository constructor.
     * define repository as variable
     *
     * @param BukuPelajaranRepository $bukuPelajaran
     * @param AgamaRepository $agama
     * @return mixed
     */
    public function __construct(
        BukuPelajaranRepository $bukuPelajaran,
        AgamaRepository $agama
    )
    {
        $this->bukuPelajaran  = $bukuPelajaran;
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

        return view('admin.buku_pelajaran.index',compact('kelolaMenu'));
    }

    /**
     * Return a responses data for datatable
     *
     * @return \Illuminate\Http\Response
     */
    public function data()
    {
        $data = $this->bukuPelajaran->isPublish();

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
                    $button = '<a class="badge badge-success mr-1 mb-1 mt-1" href="'. Storage::disk('do_spaces')->url($data->path_thumbnail) .'"><i class="fa fa-fw fa-eye mr-2"></i>Lihat</a>';
                } else {
                    $button = '<span class="badge badge-danger mr-1 mb-1 mt-1">Tidak ada</span>';
                }
                return $button;
            })
            ->editColumn('path_buku', function ($data){
                if ($data->path_buku) {
                    $button = '<a class="badge badge-success mr-1 mb-1 mt-1" href="'. Storage::disk('do_spaces')->url($data->path_buku) .'"><i class="fa fa-fw fa-eye mr-2"></i>Lihat</a>';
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
                    <a type="button" class="btn btn-icon btn-primary" href="'. route('admin.buku_pelajaran.edit', $data->id) .'" data-cy="edit"><i class="fa fa-fw fa-edit"></i></a>
                    <button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('admin.buku_pelajaran.destroy', $data->id) . '`)" data-cy="delete"><i class="fa fa-fw fa-trash"></i></button>
                </div>';
            })
            ->rawColumns(['aksi', 'status_publish', 'path_thumbnail', 'path_buku'])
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

        return view('admin.buku_pelajaran.form', compact('listAgama','kelolaMenu'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  BukuPelajaranRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(BukuPelajaranRequest $request)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();

            if($request->hasFile('path_thumbnail'))
            {
                $validated['path_thumbnail'] = uploadFile('path_thumbnail', $request->file('path_thumbnail'), 'path_thumbnail');
            }

            if($request->hasFile('path_buku'))
            {
                $validated['path_buku'] = uploadFile('path_buku', $request->file('path_buku'), 'path_buku');
            }

            $this->bukuPelajaran->create($validated);

            DB::commit();
            return redirect()->route('admin.buku_pelajaran.index')->withSuccess('Data berhasil ditambah!');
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
        $data = $this->bukuPelajaran->find($id);
        $listAgama = $this->agama->list('nama_agama');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.buku_pelajaran.form', compact('data', 'listAgama','kelolaMenu'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  BukuPelajaranRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(BukuPelajaranRequest $request, $id)
    {
        $validated = $request->validated();

        $data = $this->bukuPelajaran->find($id);
        abort_if(!$data, 404);

        if($request->hasFile('path_thumbnail'))
        {
            removeFile($data->path_thumbnail);
            $validated['path_thumbnail'] = uploadFile('path_thumbnail', $request->file('path_thumbnail'), 'path_thumbnail');
        }

        if($request->hasFile('path_buku'))
        {
            removeFile($data->path_buku);
            $validated['path_buku'] = uploadFile('path_buku', $request->file('path_buku'), 'path_buku');
        }

        $this->bukuPelajaran->update($validated, $id);

        return redirect()->route('admin.buku_pelajaran.index')->withSuccess('Data berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = $this->bukuPelajaran->find($id);

        abort_if(!$data, 404);

        DB::beginTransaction();
        try {

            removeFile($data->path_thumbnail);
            removeFile($data->path_buku);

            $this->bukuPelajaran->delete($id);

            DB::commit();
            return $this->ok(null, 'Data berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->oops($e->getMessage());
        }
    }
}
