<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DoaRequest;
use App\Models\KelolaMenu;
use App\Repositories\DoaRepository;
use App\Repositories\JenisDoaRepository;
use Illuminate\Support\Facades\DB;

class DoaController extends Controller
{
    private $jenis_doa;
    private $doa;

    public function __construct(
        JenisDoaRepository $jenis_doa,
        DoaRepository $doa
    ) {
        $this->jenis_doa  = $jenis_doa;
        $this->doa  = $doa;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $kelolaMenu = KelolaMenu::get();

        return view('admin.doa.index', compact('kelolaMenu'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $list_jenis_doa = $this->jenis_doa->list('jenis_doa');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.doa.form', compact('list_jenis_doa', 'kelolaMenu'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  DoaRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(DoaRequest $request)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $validated['agama_id'] = $this->jenis_doa->find($request->jenis_doa_id)->agama_id;
            $this->doa->create($validated);

            DB::commit();
            return redirect()->route('admin.doa.index')->withSuccess('Data berhasil ditambah!');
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
        $data = $this->doa->find($id);
        $list_jenis_doa = $this->jenis_doa->list('jenis_doa');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.doa.form', compact('data', 'list_jenis_doa', 'kelolaMenu'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  DoaRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(DoaRequest $request, $id)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $validated['agama_id'] = $this->jenis_doa->find($request->jenis_doa_id)->agama_id;
            $this->doa->update($validated, $id);

            DB::commit();
            return redirect()->route('admin.doa.index')->withSuccess('Data berhasil diubah!');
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
        $data = $this->doa->find($id);

        abort_if(!$data, 404);

        DB::beginTransaction();
        try {
            $this->doa->delete($id);

            DB::commit();
            return $this->ok(null, 'Data berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->oops($e->getMessage());
        }
    }
}
