<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\SatkerRequest;
use App\Repositories\{
    SatkerRepository,
    UserRepository
};
use DB;
use App\Models\KelolaMenu;

class SatkerController extends Controller
{
    /**
     * Repository constructor.
     * define repository as variable
     * 
     * @param SatkerRepository $satker
     * @param UserRepository $user
     * @return mixed
     */
    public function __construct(
        SatkerRepository $satker,
        UserRepository $user
    )
    {
        $this->satker  = $satker;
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

        return view('admin.satker.index',compact('kelolaMenu'));
    }

    /**
     * Return a responses data for datatable
     *
     * @return \Illuminate\Http\Response
     */
    public function data()
    {
        $data = $this->user->satker();

        return datatables($data)
            ->addIndexColumn()
            ->editColumn('kode_satker', function ($data){
                return $data->satker->kode_satker;
            })
            ->editColumn('nama_satker', function ($data){
                return $data->satker->nama_satker;
            })
            ->addColumn('aksi', function ($data) {
                return '
                <div class="btn-group btn-group-sm">
                    <a type="button" class="btn btn-icon btn-primary" href="'. route('admin.satker.edit', $data->id) .'"><i class="fa fa-fw fa-edit"></i></a>
                    <button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('admin.satker.destroy', $data->id) . '`)"><i class="fa fa-fw fa-trash"></i></button>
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

        return view('admin.satker.form', compact('kelolaMenu'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  SatkerRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(SatkerRequest $request)
    {
        DB::beginTransaction();
        try {

            $validated = $request->only('kode_satker', 'nama_satker','singkatan');

            // Inset Satker
            $satker = $this->satker->create($validated);

            // Insert User
            $this->user->create([
                'akun' => $request->akun,
                'email' => $request->email,
                'password' => bcrypt('000000'),
                'level' => 'satker',
                'satker_id' => $satker->id,
            ]);

            DB::commit();
            return redirect()->route('admin.satker.index')->withSuccess('Data berhasil ditambah!');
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
        $kelolaMenu = KelolaMenu::get();

        return view('admin.satker.form', compact('data', 'kelolaMenu'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  SatkerRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(SatkerRequest $request, $id)
    {
        DB::beginTransaction();
        try {

            $validated = $request->only('kode_satker', 'nama_satker','singkatan');

            $user   = $this->user->find($id);
            $satker = $this->satker->find($user->satker_id);
            if (! $satker) {
                throw new \Exception('Satker tidak ditemukan');    
            }
            // Update Ditjen
            $this->satker->update($validated, $satker->id);

            $this->user->update([
                'akun' => $request->akun,
                'email' => $request->email,
            ], $id);

            DB::commit();
            return redirect()->route('admin.satker.index')->withSuccess('Data berhasil diubah!');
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
        $user   = $this->user->find($id);
        $satker = $this->satker->find($user->satker_id);
        if (! $satker) {
            throw new \Exception('Satker tidak ditemukan');    
        }

        DB::beginTransaction();
        try {
            $this->satker->delete($satker->id);
            $this->user->delete($id);

            DB::commit();
            return $this->ok(null, 'Data berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->oops($e->getMessage());
        }
    }
}
