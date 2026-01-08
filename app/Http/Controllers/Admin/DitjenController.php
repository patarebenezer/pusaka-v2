<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\DitjenRequest;
use App\Repositories\{
    DitjenRepository,
    AgamaRepository,
    UserRepository
};
use DB;
use App\Models\KelolaMenu;

class DitjenController extends Controller
{
    /**
     * Repository constructor.
     * define repository as variable
     * 
     * @param DitjenRepository $ditjen
     * @param AgamaRepository $agama
     * @param UserRepository $user
     * @return mixed
     */
    public function __construct(
        DitjenRepository $ditjen,
        AgamaRepository $agama,
        UserRepository $user
    )
    {
        $this->ditjen  = $ditjen;
        $this->agama  = $agama;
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

        return view('admin.ditjen.index',compact('kelolaMenu'));
    }

    /**
     * Return a responses data for datatable
      *return a data from UserRepository function
     * @return \Illuminate\Http\Response
     */
    public function data()
    {
        $data = $this->user->ditjen();

        return datatables($data)
            ->addIndexColumn()
            ->addColumn('nama_agama', function ($data){
                return $data->ditjen->agama->nama_agama ?? '-';
            })
            ->editColumn('nama_ditjen', function ($data){
                return $data->ditjen->nama_ditjen ?? "-";
            })
            ->addColumn('aksi', function ($data) {
                return '
                <div class="btn-group btn-group-sm">
                    <a type="button" class="btn btn-icon btn-primary" href="'. route('admin.ditjen.edit', $data->id) .'"><i class="fa fa-fw fa-edit"></i></a>
                    <button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('admin.ditjen.destroy', $data->id) . '`)"><i class="fa fa-fw fa-trash"></i></button>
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

        return view('admin.ditjen.form', compact('list_agama','kelolaMenu'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  DitjenRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(DitjenRequest $request)
    {
        DB::beginTransaction();
        try {

            $validated = $request->only('agama_id', 'nama_ditjen');

            // Inset Ditjen
            $ditjen = $this->ditjen->create($validated);

            // Insert User
            $this->user->create([
                'akun' => $request->akun,
                'email' => $request->email,
                'password' => bcrypt('000000'),
                'level' => 'ditjen',
                'ditjen_id' => $ditjen->id,
            ]);

            DB::commit();
            return redirect()->route('admin.ditjen.index')->withSuccess('Data berhasil ditambah!');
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
        $list_agama = $this->agama->list('nama_agama');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.ditjen.form', compact('data', 'list_agama','kelolaMenu'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  DitjenRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(DitjenRequest $request, $id)
    {
        
        DB::beginTransaction();
        try {
            

            $validated = $request->only('agama_id', 'nama_ditjen');

            // Update User
            $user   = $this->user->find($id);
            $ditjen = $this->ditjen->find($user->ditjen_id);
            if (! $ditjen) {
                throw new \Exception('Ditjen tidak ditemukan');    
            }
            
            // Update Ditjen
            $this->ditjen->update($validated, $ditjen->id);

            /// Update User
            $this->user->update([
                'akun' => $request->akun,
                'email' => $request->email,
            ], $id);

            DB::commit();
            return redirect()->route('admin.ditjen.index')->withSuccess('Data berhasil diubah!');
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
        // Update User
        $user   = $this->user->find($id);
        $ditjen = $this->ditjen->find($user->ditjen_id);
        if (! $ditjen) {
            throw new \Exception('Ditjen tidak ditemukan');    
        }

        DB::beginTransaction();
        try {
            $this->ditjen->delete($user->ditjen_id);
            $this->user->delete($id);

            DB::commit();
            return $this->ok(null, 'Data berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->oops($e->getMessage());
        }
    }
}
