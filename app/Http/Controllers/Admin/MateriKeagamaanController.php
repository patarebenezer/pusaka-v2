<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MateriKeagamaanRequest;
use App\Models\KelolaMenu;
use App\Repositories\AgamaRepository;
use App\Repositories\MateriKeagamaanRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MateriKeagamaanController extends Controller
{
    private $materiKeagamaan;
    private $agama;

    /**
     * Repository constructor.
     * define repository as variable
     *
     * @param MateriKeagamaanRepository $materiKeagamaan
     * @param AgamaRepository $agama
     * @return mixed
     */
    public function __construct(
        MateriKeagamaanRepository $materiKeagamaan,
        AgamaRepository $agama
    ) {
        $this->materiKeagamaan  = $materiKeagamaan;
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

        return view('admin.materi_keagamaan.index', compact('kelolaMenu'));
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

        return view('admin.materi_keagamaan.form', compact('listAgama', 'kelolaMenu'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  MateriKeagamaanRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(MateriKeagamaanRequest $request)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();

            if ($request->hasFile('path_thumbnail')) {
                $validated['path_thumbnail'] = upload_in_local('path_thumbnail', $request->file('path_thumbnail'), 'path_thumbnail');
            }

            $this->materiKeagamaan->create($validated);

            DB::commit();
            return redirect()->route('admin.materi_keagamaan.index')->withSuccess('Data berhasil ditambah!');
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
        $data = $this->materiKeagamaan->find($id);
        $listAgama = $this->agama->list('nama_agama');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.materi_keagamaan.form', compact('data', 'listAgama', 'kelolaMenu'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  MateriKeagamaanRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(MateriKeagamaanRequest $request, $id)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();

            if ($request->hasFile('path_thumbnail')) {
                if (Storage::disk('public')->exists($request->path_thumbnail)) {
                    Storage::disk('public')->delete($request->path_thumbnail);
                }

                $validated['path_thumbnail'] = upload_in_local('path_thumbnail', $request->file('path_thumbnail'), 'path_thumbnail');
            }

            $this->materiKeagamaan->update($validated, $id);

            DB::commit();
            return redirect()->route('admin.materi_keagamaan.index')->withSuccess('Data berhasil diubah!');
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
        $data = $this->materiKeagamaan->find($id);

        abort_if(!$data, 404);

        DB::beginTransaction();
        try {
            $this->materiKeagamaan->delete($id);

            DB::commit();
            return $this->ok(null, 'Data berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->oops($e->getMessage());
        }
    }
}
