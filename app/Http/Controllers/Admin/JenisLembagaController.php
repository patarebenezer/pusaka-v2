<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\JenisLembagaRequest;
use App\Repositories\{
    JenisLembagaRepository,
    AgamaRepository
};
use DB;
use App\Models\KelolaMenu;

class JenisLembagaController extends Controller
{
    public function __construct(
        JenisLembagaRepository $jenis_lembaga,
        AgamaRepository $agama
    )
    {
        $this->jenis_lembaga  = $jenis_lembaga;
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

        return view('admin.master.jenis_lembaga.index',compact('kelolaMenu'));
    }

    /**
     * Return a responses data for datatable
     *
     * @return \Illuminate\Http\Response
     */
    public function data()
    {
        $data = $this->jenis_lembaga->all();

        return datatables($data)
            ->addIndexColumn()
            ->editColumn('nama_agama', function ($data){
                return $data->agama->nama_agama;
            })
            ->addColumn('aksi', function ($data) {
                return '
                <div class="btn-group btn-group-sm">
                    <a type="button" class="btn btn-icon btn-primary" href="'. route('admin.master.jenis_lembaga.edit', $data->id) .'"><i class="fa fa-fw fa-edit"></i></a>
                    <button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('admin.master.jenis_lembaga.destroy', $data->id) . '`)"><i class="fa fa-fw fa-trash"></i></button>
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
        $list_agama = $this->agama->list('nama_agama');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.master.jenis_lembaga.form', compact('list_agama','kelolaMenu'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  JenisLembagaRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(JenisLembagaRequest $request)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $this->jenis_lembaga->create($validated);

            DB::commit();
            return redirect()->route('admin.master.jenis_lembaga.index')->withSuccess('Data berhasil ditambah!');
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
        $data = $this->jenis_lembaga->find($id);
        $list_agama = $this->agama->list('nama_agama');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.master.jenis_lembaga.form', compact('data', 'list_agama','kelolaMenu'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  JenisLembagaRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(JenisLembagaRequest $request, $id)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $this->jenis_lembaga->update($validated, $id);

            DB::commit();
            return redirect()->route('admin.master.jenis_lembaga.index')->withSuccess('Data berhasil diubah!');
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
        $data = $this->jenis_lembaga->find($id);

        abort_if(!$data, 404);

        DB::beginTransaction();
        try {
            $this->jenis_lembaga->delete($id);
            
            DB::commit();
            return $this->ok(null, 'Data berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->oops($e->getMessage());
        }
    }
}
