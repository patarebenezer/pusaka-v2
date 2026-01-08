<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrmasRequest;
use App\Imports\OrmasImport;
use App\Models\KelolaMenu;
use App\Models\Ormas;
use App\Repositories\JenisOrmasRepository;
use App\Repositories\OrmasRepository;
use App\Repositories\ProvinsiRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class OrmasController extends Controller
{
    private $jenisOrmas;
    private $ormas;
    private $provinsi;

    public function __construct(
        JenisOrmasRepository $jenisOrmas,
        ProvinsiRepository $provinsi,
        OrmasRepository $ormas
    ) {
        $this->jenisOrmas  = $jenisOrmas;
        $this->ormas  = $ormas;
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

        return view('admin.ormas.index', compact('kelolaMenu'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $listJenisOrmas = $this->jenisOrmas->list('jenis_ormas');
        $listProvinsi = $this->provinsi->list('nama_provinsi');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.ormas.form', compact('listJenisOrmas', 'listProvinsi', 'kelolaMenu'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  OrmasRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(OrmasRequest $request)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $validated['agama_id'] = $this->jenisOrmas->find($request->jenis_ormas_id)->agama_id;
            $this->ormas->create($validated);

            DB::commit();
            return redirect()->route('admin.ormas.index')->withSuccess('Data berhasil ditambah!');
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
        $data = $this->ormas->find($id);
        $listJenisOrmas = $this->jenisOrmas->list('jenis_ormas');
        $listProvinsi = $this->provinsi->list('nama_provinsi');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.ormas.form', compact('data', 'listJenisOrmas', 'listProvinsi', 'kelolaMenu'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  OrmasRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(OrmasRequest $request, $id)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $validated['agama_id'] = $this->jenisOrmas->find($request->jenis_ormas_id)->agama_id;
            $this->ormas->update($validated, $id);

            DB::commit();
            return redirect()->route('admin.ormas.index')->withSuccess('Data berhasil diubah!');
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
        $data = $this->ormas->find($id);

        abort_if(!$data, 404);

        DB::beginTransaction();
        try {
            $this->ormas->delete($id);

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
        $listJenisOrmas = $this->jenisOrmas->list('jenis_ormas');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.ormas.import', compact('listJenisOrmas', 'kelolaMenu'));
    }

    /**
     * Importing data to Ormas model.
     * 
     * Request object 'jenis_ormas_id' and 'file' is required
     * @param Request $request
     * @return \Illuminate\Support\Collection
     */
    public function fileImport(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|mimes:csv,xls,xlsx|max:16048',
            'jenis_ormas_id' => 'required|integer'
        ]);

        Excel::import(new OrmasImport($request->jenis_ormas_id), $request->file('file'));
        return redirect()->route('admin.ormas.index')->withSuccess('Data berhasil diimport');
    }
}
