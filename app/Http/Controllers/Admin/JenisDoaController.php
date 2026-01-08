<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\JenisDoaRequest;
use App\Repositories\{
    JenisDoaRepository,
    AgamaRepository
};
use DB;
use App\Models\KelolaMenu;

class JenisDoaController extends Controller
{
    public function __construct(
        JenisDoaRepository $jenis_doa,
        AgamaRepository $agama
    )
    {
        $this->jenis_doa  = $jenis_doa;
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

        return view('admin.master.jenis_doa.index',compact('kelolaMenu'));
    }

    /**
     * Return a responses data for datatable
     *
     * @return \Illuminate\Http\Response
     */
    public function data()
    {
        $data = $this->jenis_doa->all();

        return datatables($data)
            ->addIndexColumn()
            ->editColumn('nama_agama', function ($data){
                return $data->agama->nama_agama;
            })
            ->addColumn('aksi', function ($data) {
                return '
                <div class="btn-group btn-group-sm">
                    <a type="button" class="btn btn-icon btn-primary" href="'. route('admin.master.jenis_doa.edit', $data->id) .'"><i class="fa fa-fw fa-edit"></i></a>
                    <button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('admin.master.jenis_doa.destroy', $data->id) . '`)"><i class="fa fa-fw fa-trash"></i></button>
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

        return view('admin.master.jenis_doa.form', compact('list_agama','kelolaMenu'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  JenisDoaRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(JenisDoaRequest $request)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $this->jenis_doa->create($validated);

            DB::commit();
            return redirect()->route('admin.master.jenis_doa.index')->withSuccess('Data berhasil ditambah!');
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
        $data = $this->jenis_doa->find($id);
        $list_agama = $this->agama->list('nama_agama');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.master.jenis_doa.form', compact('data', 'list_agama','kelolaMenu'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  JenisDoaRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(JenisDoaRequest $request, $id)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $this->jenis_doa->update($validated, $id);

            DB::commit();
            return redirect()->route('admin.master.jenis_doa.index')->withSuccess('Data berhasil diubah!');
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
        $data = $this->jenis_doa->find($id);

        abort_if(!$data, 404);

        DB::beginTransaction();
        try {
            $this->jenis_doa->delete($id);
            
            DB::commit();
            return $this->ok(null, 'Data berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->oops($e->getMessage());
        }
    }
}
