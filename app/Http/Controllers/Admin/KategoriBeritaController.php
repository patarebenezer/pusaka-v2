<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\KategoriBeritaRequest;
use App\Repositories\{
    KategoriBeritaRepository
};
use DB;
use App\Models\KelolaMenu;

class KategoriBeritaController extends Controller
{
    public function __construct(
        KategoriBeritaRepository $kategori_berita
    )
    {
        $this->kategori_berita  = $kategori_berita;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $kelolaMenu = KelolaMenu::get();

        return view('admin.master.kategori_berita.index',compact('kelolaMenu'));
    }

    /**
     * Return a responses data for datatable
     *
     * @return \Illuminate\Http\Response
     */
    public function data()
    {
        $data = $this->kategori_berita->all();

        return datatables($data)
            ->addIndexColumn()
            ->addColumn('aksi', function ($data) {
                return '
                <div class="btn-group btn-group-sm">
                    <a type="button" class="btn btn-icon btn-primary" href="'. route('admin.master.kategori_berita.edit', $data->id) .'"><i class="fa fa-fw fa-edit"></i></a>
                    <button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('admin.master.kategori_berita.destroy', $data->id) . '`)"><i class="fa fa-fw fa-trash"></i></button>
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

        return view('admin.master.kategori_berita.form',compact('kelolaMenu'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  KategoriBeritaRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(KategoriBeritaRequest $request)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $this->kategori_berita->create($validated);

            DB::commit();
            return redirect()->route('admin.master.kategori_berita.index')->withSuccess('Data berhasil ditambah!');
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
        $data = $this->kategori_berita->find($id);
        $kelolaMenu = KelolaMenu::get();

        return view('admin.master.kategori_berita.form', compact('data','kelolaMenu'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  KategoriBeritaRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(KategoriBeritaRequest $request, $id)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $this->kategori_berita->update($validated, $id);

            DB::commit();
            return redirect()->route('admin.master.kategori_berita.index')->withSuccess('Data berhasil diubah!');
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
        $data = $this->kategori_berita->find($id);

        abort_if(!$data, 404);

        DB::beginTransaction();
        try {
            $this->kategori_berita->delete($id);
            
            DB::commit();
            return $this->ok(null, 'Data berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->oops($e->getMessage());
        }
    }
}
