<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\JenisProdukHalalRequest;
use App\Repositories\{
    JenisProdukHalalRepository
};
use DB;
use App\Models\KelolaMenu;

class JenisProdukHalalController extends Controller
{
    public function __construct(
        JenisProdukHalalRepository $jenis_produk_halal
    )
    {
        $this->jenis_produk_halal  = $jenis_produk_halal;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $kelolaMenu = KelolaMenu::get();

        return view('admin.master.jenis_produk_halal.index',compact('kelolaMenu'));
    }

    /**
     * Return a responses data for datatable
     *
     * @return \Illuminate\Http\Response
     */
    public function data()
    {
        $data = $this->jenis_produk_halal->all();

        return datatables($data)
            ->addIndexColumn()
            ->addColumn('aksi', function ($data) {
                return '
                <div class="btn-group btn-group-sm">
                    <a type="button" class="btn btn-icon btn-primary" href="'. route('admin.master.jenis_produk_halal.edit', $data->id) .'"><i class="fa fa-fw fa-edit"></i></a>
                    <button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('admin.master.jenis_produk_halal.destroy', $data->id) . '`)"><i class="fa fa-fw fa-trash"></i></button>
                </div>';
            })
            ->rawColumns(['aksi', 'status_publish'])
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

        return view('admin.master.jenis_produk_halal.form',compact('kelolaMenu'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  JenisProdukHalalRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(JenisProdukHalalRequest $request)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $this->jenis_produk_halal->create($validated);

            DB::commit();
            return redirect()->route('admin.master.jenis_produk_halal.index')->withSuccess('Data berhasil ditambah!');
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
        $data = $this->jenis_produk_halal->find($id);
        $kelolaMenu = KelolaMenu::get();

        return view('admin.master.jenis_produk_halal.form', compact('data','kelolaMenu'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  JenisProdukHalalRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(JenisProdukHalalRequest $request, $id)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $this->jenis_produk_halal->update($validated, $id);

            DB::commit();
            return redirect()->route('admin.master.jenis_produk_halal.index')->withSuccess('Data berhasil diubah!');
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
        $data = $this->jenis_produk_halal->find($id);

        abort_if(!$data, 404);

        DB::beginTransaction();
        try {
            $this->jenis_produk_halal->delete($id);
            
            DB::commit();
            return $this->ok(null, 'Data berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->oops($e->getMessage());
        }
    }
}
