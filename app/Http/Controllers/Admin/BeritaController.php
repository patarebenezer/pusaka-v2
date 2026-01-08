<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BeritaRequest;
use App\Models\KelolaMenu;
use App\Repositories\AgamaRepository;
use App\Repositories\BeritaRepository;
use App\Repositories\KategoriBeritaRepository;
use Illuminate\Support\Facades\DB;

class BeritaController extends Controller
{
    private $berita;
    private $kategoriBerita;
    private $agama;

    /**
     * Repository constructor.
     * define repository as variable
     * 
     * @param BeritaRepository $berita
     * @param KategoriBeritaRepository $kategoriBerita
     * @param AgamaRepository $agama
     * @return mixed
     */
    public function __construct(
        BeritaRepository $berita,
        KategoriBeritaRepository $kategoriBerita,
        AgamaRepository $agama
    ) {
        $this->berita  = $berita;
        $this->kategoriBerita  = $kategoriBerita;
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

        return view('admin.berita.index', compact('kelolaMenu'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $listKategoriBerita = $this->kategoriBerita->list('kategori');
        $listAgama = $this->agama->list('nama_agama');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.berita.form', compact('listKategoriBerita', 'listAgama', 'kelolaMenu'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  BeritaRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(BeritaRequest $request)
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();

            if ($request->hasFile('path_gambar')) {
                $validated['path_gambar'] = uploadFile('path_gambar', $request->file('path_gambar'), 'path_gambar');
            }

            $this->berita->create($validated);

            DB::commit();
            return redirect()->route('admin.berita.index')->withSuccess('Data berhasil ditambah!');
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
        $data = $this->berita->find($id);
        $listKategoriBerita = $this->kategoriBerita->list('kategori');
        $listAgama = $this->agama->list('nama_agama');
        $kelolaMenu = KelolaMenu::get();

        return view('admin.berita.form', compact('data', 'listKategoriBerita', 'listAgama', 'kelolaMenu'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  BeritaRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(BeritaRequest $request, $id)
    {
        $validated = $request->validated();

        $data = $this->berita->find($id);
        abort_if(!$data, 404);

        if ($request->hasFile('path_gambar')) {
            removeFile($data->path_gambar);
            $validated['path_gambar'] = uploadFile('path_gambar', $request->file('path_gambar'), 'path_gambar');
        }

        $this->berita->update($validated, $id);

        return redirect()->route('admin.berita.index')->withSuccess('Data berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = $this->berita->find($id);

        abort_if(!$data, 404);

        DB::beginTransaction();
        try {

            removeFile($data->path_gambar);
            $this->berita->delete($id);

            DB::commit();
            return $this->ok(null, 'Data berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->oops($e->getMessage());
        }
    }
}
