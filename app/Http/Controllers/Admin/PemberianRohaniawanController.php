<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\PemberianRohaniawanRequest;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PemberianRohaniawanImport;
use App\Repositories\{
    PemberianRohaniawanRepository,
    AgamaRepository
};
use DB;
use App\Models\KelolaMenu;

class PemberianRohaniawanController extends Controller
{
    /**
     * Repository constructor.
     * define repository as variable
     * 
     * @param PemberianRohaniawanRepository $pemberianRohaniawan
     * @param AgamaRepository $agama
     * @return mixed
     */
    public function __construct(
        PemberianRohaniawanRepository $pemberianRohaniawan,
        AgamaRepository $agama
    )
    {
        $this->pemberianRohaniawan  = $pemberianRohaniawan;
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

        return view('admin.pemberian_rohaniawan.index',compact('kelolaMenu'));
    }

    /**
     * Return a responses data for datatable
     *
     * @return \Illuminate\Http\Response
     */
    public function data()
    {
        $data = $this->pemberianRohaniawan->all();

        return datatables($data)
            ->addIndexColumn()
            ->addColumn('nama_agama', function ($data) {
                return $data->agama->nama_agama ?? '-';
            })
            ->addColumn('aksi', function ($data) {
                return '
                <div class="btn-group btn-group-sm">
                    <a type="button" class="btn btn-icon btn-primary" href="'. route('admin.pemberian_rohaniawan.edit', $data->id) .'"><i class="fa fa-fw fa-edit"></i></a>
                    <button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('admin.pemberian_rohaniawan.destroy', $data->id) . '`)"><i class="fa fa-fw fa-trash"></i></button>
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
        $listAgama = $this->agama->list('nama_agama');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.pemberian_rohaniawan.form', compact('listAgama','kelolaMenu'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  PemberianRohaniawanRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(PemberianRohaniawanRequest $request)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $this->pemberianRohaniawan->create($validated);

            DB::commit();
            return redirect()->route('admin.pemberian_rohaniawan.index')->withSuccess('Data berhasil ditambah!');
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
        $data = $this->pemberianRohaniawan->find($id);
        $listAgama = $this->agama->list('nama_agama');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.pemberian_rohaniawan.form', compact('data', 'listAgama','kelolaMenu'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  PemberianRohaniawanRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PemberianRohaniawanRequest $request, $id)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $this->pemberianRohaniawan->update($validated, $id);

            DB::commit();
            return redirect()->route('admin.pemberian_rohaniawan.index')->withSuccess('Data berhasil diubah!');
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
        $data = $this->pemberianRohaniawan->find($id);

        abort_if(!$data, 404);

        DB::beginTransaction();
        try {
            $this->pemberianRohaniawan->delete($id);
            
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

        return view('admin.pemberian_rohaniawan.import', compact('listAgama','kelolaMenu'));
    }

    /**
     * Importing data to PemberianRohaniawan model.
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

        Excel::import(new PemberianRohaniawanImport($request->agama_id), $request->file('file'));
        return redirect()->route('admin.pemberian_rohaniawan.index')->withSuccess('Data berhasil diimport');
    }
}
