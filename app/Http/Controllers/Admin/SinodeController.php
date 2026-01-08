<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\SinodeRequest;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SinodeImport;
use App\Repositories\{
    SinodeRepository,
    ProvinsiRepository
};
use DB;
use App\Models\KelolaMenu;

class SinodeController extends Controller
{
    /**
     * Repository constructor.
     * define repository as variable
     * 
     * @param SinodeRepository $sinode
     * @param ProvinsiRepository $provinsi
     * @return mixed
     */
    public function __construct(
        SinodeRepository $sinode,
        ProvinsiRepository $provinsi
    )
    {
        $this->sinode  = $sinode;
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

        return view('admin.sinode.index',compact('kelolaMenu'));
    }

    /**
     * Return a responses data for datatable
     *
     * @return \Illuminate\Http\Response
     */
    public function data()
    {
        $data = $this->sinode->all();

        return datatables($data)
            ->addIndexColumn()
            ->editColumn('nama_provinsi', function ($data){
                return $data->provinsi->nama_provinsi ?? '-';
            })
            ->editColumn('nama_kabupaten', function ($data){
                return $data->kabupaten->nama_kabupaten ?? '-';
            })
            ->addColumn('aksi', function ($data) {
                return '
                <div class="btn-group btn-group-sm">
                    <a type="button" class="btn btn-icon btn-primary" href="'. route('admin.sinode.edit', $data->id) .'"><i class="fa fa-fw fa-edit"></i></a>
                    <button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('admin.sinode.destroy', $data->id) . '`)"><i class="fa fa-fw fa-trash"></i></button>
                </div>';
            })
            ->rawColumns(['aksi'])
            ->toJson(true);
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

        return view('admin.sinode.form', compact('listProvinsi','kelolaMenu'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  SinodeRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(SinodeRequest $request)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $this->sinode->create($validated);

            DB::commit();
            return redirect()->route('admin.sinode.index')->withSuccess('Data berhasil ditambah!');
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
        $data = $this->sinode->find($id);
        $listProvinsi = $this->provinsi->list('nama_provinsi');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.sinode.form', compact('data', 'listProvinsi','kelolaMenu'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  SinodeRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(SinodeRequest $request, $id)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $this->sinode->update($validated, $id);

            DB::commit();
            return redirect()->route('admin.sinode.index')->withSuccess('Data berhasil diubah!');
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
        $data = $this->sinode->find($id);

        abort_if(!$data, 404);

        DB::beginTransaction();
        try {
            $this->sinode->delete($id);
            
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

        return view('admin.sinode.import',compact('kelolaMenu'));
    }

    /**
     * Importing data to m_tokoh_agama model.
     * 
     * Request object 'jenis_tempat_ibadah_id' and 'file' is required
     * @param Request $request
     * @return \Illuminate\Support\Collection
    */
    public function fileImport(Request $request) 
    {
        $validated = $request->validate([
            'file' => 'required|mimes:csv,xls,xlsx|max:16048',
        ]);

        Excel::import(new SinodeImport(), $request->file('file'));
        return redirect()->route('admin.sinode.index')->withSuccess('Data berhasil diimport');
    }
}
