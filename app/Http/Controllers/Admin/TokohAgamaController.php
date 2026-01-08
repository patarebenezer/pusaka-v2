<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TokohAgamaRequest;
use App\Imports\TokohAgamaImport;
use App\Models\KelolaMenu;
use App\Repositories\JenisTokohAgamaRepository;
use App\Repositories\ProvinsiRepository;
use App\Repositories\TokohAgamaRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class TokohAgamaController extends Controller
{
    private $jenisTokohAgama;
    private $tokohAgama;
    private $provinsi;

    /**
     * Repository constructor.
     * define repository as variable
     * 
     * @param JenisTokohAgamaRepository $jenisTokohAgama
     * @param TokohAgamaRepository $tokohAgama
     * @param ProvinsiRepository $provinsi
     * @return mixed
     */
    public function __construct(
        JenisTokohAgamaRepository $jenisTokohAgama,
        TokohAgamaRepository $tokohAgama,
        ProvinsiRepository $provinsi
    ) {
        $this->jenisTokohAgama  = $jenisTokohAgama;
        $this->tokohAgama  = $tokohAgama;
        $this->provinsi  = $provinsi;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $kelolaMenu = KelolaMenu::get();

        return view('admin.tokoh_agama.index', compact('kelolaMenu'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $listJenisTokohAgama = $this->jenisTokohAgama->list('jenis_tokoh_agama');
        $listProvinsi = $this->provinsi->list('nama_provinsi');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.tokoh_agama.form', compact('listJenisTokohAgama', 'listProvinsi', 'kelolaMenu'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  TokohAgamaRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(TokohAgamaRequest $request)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $validated['agama_id'] = $this->jenisTokohAgama->find($request->jenis_tokoh_agama_id)->agama_id;
            $this->tokohAgama->create($validated);

            DB::commit();
            return redirect()->route('admin.tokoh_agama.index')->withSuccess('Data berhasil ditambah!');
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
        $data = $this->tokohAgama->find($id);
        $listJenisTokohAgama = $this->jenisTokohAgama->list('jenis_tokoh_agama');
        $listProvinsi = $this->provinsi->list('nama_provinsi');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.tokoh_agama.form', compact('data', 'listJenisTokohAgama', 'listProvinsi', 'kelolaMenu'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  TokohAgamaRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {

            $validated = $request->all();
            $validated['agama_id'] = $this->jenisTokohAgama->find($request->jenis_tokoh_agama_id)->agama_id;
            $this->tokohAgama->update($validated, $id);

            DB::commit();
            return redirect()->route('admin.tokoh_agama.index')->withSuccess('Data berhasil diubah!');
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
        $data = $this->tokohAgama->find($id);

        abort_if(!$data, 404);

        DB::beginTransaction();
        try {
            $this->tokohAgama->delete($id);

            DB::commit();
            return $this->ok(null, 'Data berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->oops($e->getMessage());
        }
    }

    /**
     * Show the form for importing data.
     *
     * @return \Illuminate\Http\Response
     */
    public function import()
    {
        $listJenisTokohAgama = $this->jenisTokohAgama->list('jenis_tokoh_agama');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.tokoh_agama.import', compact('listJenisTokohAgama', 'kelolaMenu'));
    }

    /**
     * Importing data to m_tokoh_agama model.
     * 
     * Request object 'jenis_tempat_ibadah_id' and 'file' is required
     * @param Request $request
     * @return \Illuminate\Support\Collection
     */
    public function fileImport(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|mimes:csv,xls,xlsx|max:16048',
            'jenis_tokoh_agama_id' => 'required|integer'
        ]);

        Excel::import(new TokohAgamaImport($request->jenis_tokoh_agama_id), $request->file('file'));
        return redirect()->route('admin.tokoh_agama.index')->withSuccess('Data berhasil diimport');
    }
}
