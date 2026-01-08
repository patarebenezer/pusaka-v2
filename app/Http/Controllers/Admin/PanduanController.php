<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PanduanRequest;
use App\Models\KelolaMenu;
use App\Repositories\JenisPanduanRepository;
use App\Repositories\PanduanRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PanduanController extends Controller
{
    private $jenis_panduan;
    private $panduan;

    public function __construct(
        JenisPanduanRepository $jenis_panduan,
        PanduanRepository $panduan
    ) {
        $this->jenis_panduan  = $jenis_panduan;
        $this->panduan  = $panduan;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $kelolaMenu = KelolaMenu::get();

        return view('admin.panduan.index', compact('kelolaMenu'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $list_jenis_panduan = $this->jenis_panduan->list('jenis_panduan');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.panduan.form', compact('list_jenis_panduan', 'kelolaMenu'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  PanduanRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(PanduanRequest $request)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();


            if ($request->hasFile('path_file')) {
                $validated['path_file'] = uploadFile('path_file_panduan', $request->file('path_file'), 'path_file_panduan');
            }

            $this->panduan->create($validated);

            DB::commit();
            return redirect()->route('admin.panduan.index')->withSuccess('Data berhasil ditambah!');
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
        $data = $this->panduan->find($id);
        $list_jenis_panduan = $this->jenis_panduan->list('jenis_panduan');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.panduan.form', compact('data', 'list_jenis_panduan', 'kelolaMenu'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  PanduanRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PanduanRequest $request, $id)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();

            $data = $this->panduan->find($id);
            abort_if(!$data, 404);

            if ($request->hasFile('path_file')) {
                if ($data->path_file != null) {
                    removeFile($data->path_file);
                }

                $validated['path_file'] = uploadFile('path_file_panduan', $request->file('path_file'), 'path_file_panduan');
            }

            $this->panduan->update($validated, $id);

            DB::commit();
            return redirect()->route('admin.panduan.index')->withSuccess('Data berhasil diubah!');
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
        $data = $this->panduan->find($id);

        abort_if(!$data, 404);

        DB::beginTransaction();
        try {

            removeFile($data->path_file);

            $this->panduan->delete($id);

            DB::commit();
            return $this->ok(null, 'Data berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->oops($e->getMessage());
        }
    }
}
