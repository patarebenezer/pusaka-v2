<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\LembagaPendidikanRequest;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\LembagaPendidikanImport;
use App\Repositories\{
    AgamaRepository,
    LembagaPendidikanRepository,
    ProvinsiRepository,
};
use DB, Storage;
use App\Models\KelolaMenu;

class LembagaPendidikanController extends Controller
{
    public function __construct(
        AgamaRepository $agama,
        ProvinsiRepository $provinsi,
        LembagaPendidikanRepository $lembagaPendidikan
    )
    {
        $this->agama  = $agama;
        $this->provinsi  = $provinsi;
        $this->lembagaPendidikan  = $lembagaPendidikan;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $kelolaMenu = KelolaMenu::get();

        return view('admin.lembaga_pendidikan.index',compact('kelolaMenu'));
    }

    /**
     * Return a responses data for datatable
     *
     * @return \Illuminate\Http\Response
     */
    public function data()
    {
        $data = $this->lembagaPendidikan->all();

        return datatables($data)
            ->addIndexColumn()
            ->addColumn('nama_agama', function ($data) {
                return $data->agama->nama_agama;
            })
            ->addColumn('nama_provinsi', function ($data) {
                return $data->provinsi->nama_provinsi ?? '-';
            })
            ->addColumn('nama_kabupaten', function ($data) {
                return $data->kabupaten->nama_kabupaten ?? '-';
            })
            ->editColumn('path_thumbnail', function ($data){
                if ($data->path_thumbnail) {
                    $button = '<a class="badge badge-success mr-1 mb-1 mt-1" href="'. config('do.url').$data->path_thumbnail .'"><i class="fa fa-fw fa-eye mr-2"></i>Lihat</a>';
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
                    <a type="button" class="btn btn-icon btn-primary" href="'. route('admin.lembaga_pendidikan.edit', $data->id) .'"><i class="fa fa-fw fa-edit"></i></a>
                    <button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('admin.lembaga_pendidikan.destroy', $data->id) . '`)"><i class="fa fa-fw fa-trash"></i></button>
                </div>';
            })
            ->rawColumns(['aksi', 'status_publish','path_thumbnail'])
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
        $listProvinsi = $this->provinsi->list('nama_provinsi');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.lembaga_pendidikan.form', compact('listAgama', 'listProvinsi','kelolaMenu'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  LembagaPendidikanRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(LembagaPendidikanRequest $request)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();

            if($request->hasFile('path_thumbnail'))
            {
                $validated['path_thumbnail'] = uploadFile('path_thumbnail', $request->file('path_thumbnail'), 'path_thumbnail');
            }

            $this->lembagaPendidikan->create($validated);

            DB::commit();
            return redirect()->route('admin.lembaga_pendidikan.index')->withSuccess('Data berhasil ditambah!');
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
        $data = $this->lembagaPendidikan->find($id);
        $listAgama = $this->agama->list('nama_agama');
        $listProvinsi = $this->provinsi->list('nama_provinsi');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.lembaga_pendidikan.form', compact('data', 'listAgama', 'listProvinsi','kelolaMenu'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  LembagaPendidikanRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(LembagaPendidikanRequest $request, $id)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $data = $this->lembagaPendidikan->find($id);

            if($request->hasFile('path_thumbnail'))
            {
                removeFile($data->path_thumbnail);
                $validated['path_thumbnail'] = uploadFile('path_thumbnail', $request->file('path_thumbnail'), 'path_thumbnail');
            }
            
            $this->lembagaPendidikan->update($validated, $id);

            DB::commit();
            return redirect()->route('admin.lembaga_pendidikan.index')->withSuccess('Data berhasil diubah!');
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
        $data = $this->lembagaPendidikan->find($id);

        abort_if(!$data, 404);

        DB::beginTransaction();
        try {
            $this->lembagaPendidikan->delete($id);
            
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

        return view('admin.lembaga_pendidikan.import', compact('listAgama','kelolaMenu'));
    }

    /**
     * Importing data to LembagaPendidikan model.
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

        Excel::import(new LembagaPendidikanImport($request->agama_id), $request->file('file'));
        return redirect()->route('admin.lembaga_pendidikan.index')->withSuccess('Data berhasil diimport');
    }
}
