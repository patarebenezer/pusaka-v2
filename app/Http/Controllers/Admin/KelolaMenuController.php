<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\KelolaMenuRequest;
use App\Repositories\{
    KelolaMenuRepository
};
use DB, Storage, Route;
use App\Models\KelolaMenu;

class KelolaMenuController extends Controller
{
    /**
     * Repository constructor.
     * define repository as variable
     * 
     * @param KelolaMenuRepository $kelolaMenu
     * @return mixed
     */
    public function __construct(
        KelolaMenuRepository $kelolaMenu
    )
    {
        $this->kelolaMenu  = $kelolaMenu;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $kelolaMenu = KelolaMenu::get();

        return view('admin.kelola_menu.index',compact('kelolaMenu'));
    }

    /**
     * Return a responses data for datatable
     *
     * @return \Illuminate\Http\Response
     */
    public function data()
    {
        $data = $this->kelolaMenu->all();

        return datatables($data)
            ->addIndexColumn()
            ->addColumn('aksi', function ($data) {
                return '
                <div class="btn-group btn-group-sm">
                    <a type="button" class="btn btn-icon btn-primary" href="'. route('admin.kelola_menu.edit', $data->id) .'" data-cy="edit"><i class="fa fa-fw fa-edit"></i></a>
                    <button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('admin.kelola_menu.destroy', $data->id) . '`)" data-cy="delete"><i class="fa fa-fw fa-trash"></i></button>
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

        return view('admin.kelola_menu.form',compact('kelolaMenu'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  KelolaMenuRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(KelolaMenuRequest $request)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $this->kelolaMenu->create($validated);

            DB::commit();
            return redirect()->route('admin.kelola_menu.index')->withSuccess('Data berhasil ditambah!');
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
        $data = $this->kelolaMenu->find($id);
        $kelolaMenu = KelolaMenu::get();

        return view('admin.kelola_menu.form', compact('data','kelolaMenu'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  KelolaMenuRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(KelolaMenuRequest $request, $id)
    {
        $validated = $request->validated();

        $data = $this->kelolaMenu->find($id);
        abort_if(!$data, 404);
        $this->kelolaMenu->update($validated, $id);

        return redirect()->route('admin.kelola_menu.index')->withSuccess('Data berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = $this->kelolaMenu->find($id);

        abort_if(!$data, 404);

        DB::beginTransaction();
        try {

            $this->kelolaMenu->delete($id);
            
            DB::commit();
            return $this->ok(null, 'Data berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->oops($e->getMessage());
        }
    }
}
