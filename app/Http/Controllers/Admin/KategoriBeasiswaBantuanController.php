<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\KategoriBeasiswaBantuanRequest;
use App\Repositories\{
    KategoriBeasiswaBantuanRepository
};
use DB;
use App\Models\KelolaMenu;

class KategoriBeasiswaBantuanController extends Controller
{
    public function __construct(
        KategoriBeasiswaBantuanRepository $kategori_beasiswa_bantuan
    )
    {
        $this->kategori_beasiswa_bantuan  = $kategori_beasiswa_bantuan;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $kelolaMenu = KelolaMenu::get();

        return view('admin.master.kategori_beasiswa_bantuan.index',compact('kelolaMenu'));
    }

    /**
     * Return a responses data for datatable
     *
     * @return \Illuminate\Http\Response
     */
    public function data()
    {
        $data = $this->kategori_beasiswa_bantuan->all();

        return datatables($data)
            ->addIndexColumn()
            ->addColumn('aksi', function ($data) {
                return '
                <div class="btn-group btn-group-sm">
                    <a type="button" class="btn btn-icon btn-primary" href="'. route('admin.master.kategori_beasiswa_bantuan.edit', $data->id) .'"><i class="fa fa-fw fa-edit"></i></a>
                    <button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('admin.master.kategori_beasiswa_bantuan.destroy', $data->id) . '`)"><i class="fa fa-fw fa-trash"></i></button>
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
        $kelolaMenu = KelolaMenu::get();

        return view('admin.master.kategori_beasiswa_bantuan.form',compact('kelolaMenu'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  KategoriBeasiswaBantuanRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(KategoriBeasiswaBantuanRequest $request)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $this->kategori_beasiswa_bantuan->create($validated);

            DB::commit();
            return redirect()->route('admin.master.kategori_beasiswa_bantuan.index')->withSuccess('Data berhasil ditambah!');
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
        $data = $this->kategori_beasiswa_bantuan->find($id);
        $kelolaMenu = KelolaMenu::get();

        return view('admin.master.kategori_beasiswa_bantuan.form', compact('data','kelolaMenu'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  KategoriBeasiswaBantuanRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(KategoriBeasiswaBantuanRequest $request, $id)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $this->kategori_beasiswa_bantuan->update($validated, $id);

            DB::commit();
            return redirect()->route('admin.master.kategori_beasiswa_bantuan.index')->withSuccess('Data berhasil diubah!');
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
        $data = $this->kategori_beasiswa_bantuan->find($id);

        abort_if(!$data, 404);

        DB::beginTransaction();
        try {
            $this->kategori_beasiswa_bantuan->delete($id);
            
            DB::commit();
            return $this->ok(null, 'Data berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->oops($e->getMessage());
        }
    }
}
