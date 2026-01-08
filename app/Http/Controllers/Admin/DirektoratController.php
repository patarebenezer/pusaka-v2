<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\DirektoratRequest;
use App\Repositories\{
    DitjenRepository,
    DirektoratRepository,
    UserRepository
};
use DB;
use App\Models\KelolaMenu;

class DirektoratController extends Controller
{
    /**
     * Repository constructor.
     * define repository as variable
     * 
     * @param DitjenRepository $ditjen
     * @param DirektoratRepository $direktorat
     * @param UserRepository $user
     * @return mixed
     */
    public function __construct(
        DitjenRepository $ditjen,
        DirektoratRepository $direktorat,
        UserRepository $user
    )
    {
        $this->ditjen  = $ditjen;
        $this->direktorat  = $direktorat;
        $this->user  = $user;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $kelolaMenu = KelolaMenu::get();

        return view('admin.direktorat.index',compact('kelolaMenu'));
    }

    /**
     * Return a responses data for datatable
     *
     * @return \Illuminate\Http\Response
     */
    public function data()
    {
        $data = $this->user->direktorat();

        return datatables($data)
            ->addIndexColumn()
            ->editColumn('nama_ditjen', function ($data){
                return $data->direktorat->ditjen->nama_ditjen;
            })
            ->editColumn('nama_direktorat', function ($data){
                return $data->direktorat->nama_direktorat;
            })
            ->addColumn('aksi', function ($data) {
                return '
                <div class="btn-group btn-group-sm">
                    <a type="button" class="btn btn-icon btn-primary" href="'. route('admin.direktorat.edit', $data->id) .'"><i class="fa fa-fw fa-edit"></i></a>
                    <button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('admin.direktorat.destroy', $data->id) . '`)"><i class="fa fa-fw fa-trash"></i></button>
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
        $list_ditjen = $this->ditjen->list('nama_ditjen');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.direktorat.form', compact('list_ditjen','kelolaMenu'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  DirektoratRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(DirektoratRequest $request)
    {
        DB::beginTransaction();
        try {

            $validated = $request->only('ditjen_id', 'nama_direktorat');
            $validated['agama_id'] = $this->ditjen->find($request->ditjen_id)->agama_id;

            // Inset Ditjen
            $direktorat = $this->direktorat->create($validated);

            // Insert User
            $this->user->create([
                'akun' => $request->akun,
                'email' => $request->email,
                'password' => bcrypt('000000'),
                'level' => 'direktorat',
                'direktorat_id' => $direktorat->id,
            ]);

            DB::commit();
            return redirect()->route('admin.direktorat.index')->withSuccess('Data berhasil ditambah!');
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
        $data = $this->user->find($id);
        $list_ditjen = $this->ditjen->list('nama_ditjen');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.direktorat.form', compact('data', 'list_ditjen','kelolaMenu'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  DirektoratRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(DirektoratRequest $request, $id)
    {
        DB::beginTransaction();
        try {

            $validated = $request->only('ditjen_id', 'nama_direktorat');
            $validated['agama_id'] = $this->ditjen->find($request->ditjen_id)->agama_id;

            $user       = $this->user->find($id);
            $direktorat = $this->direktorat->find($user->direktorat_id);
            if (! $direktorat) {
                throw new \Exception('Direktorat tidak ditemukan');    
            }
            // Update Ditjen
            $this->direktorat->update($validated, $direktorat->id);

            $this->user->update([
                'akun' => $request->akun,
                'email' => $request->email,
            ], $id);

            DB::commit();
            return redirect()->route('admin.direktorat.index')->withSuccess('Data berhasil diubah!');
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
        $user       = $this->user->find($id);
        $direktorat = $this->direktorat->find($user->direktorat_id);
        if (! $direktorat) {
            throw new \Exception('Direktorat tidak ditemukan');    
        }

        DB::beginTransaction();
        try {
            $this->direktorat->delete($direktorat->id);
            $this->user->delete($id);

            DB::commit();
            return $this->ok(null, 'Data berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->oops($e->getMessage());
        }
    }
}
