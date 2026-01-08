<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\LembagaBuddhaRequest;
use App\Imports\LembagaBuddhaImport;
use App\Models\KelolaMenu;
use App\Repositories\LembagaBuddhaRepository;
use App\Repositories\ProvinsiRepository;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class LembagaBuddhaController extends Controller
{
    /**
     * Summary of lembagaBuddha
     * @var
     */
    private $lembagaBuddha;

    /**
     * Summary of provinsi
     * @var
     */
    private $provinsi;

    /**
     * Summary of jenisLembaga
     * @var
     */
    private $jenisLembaga;

    /**
     * Repository constructor.
     * define repository as variable
     *
     * @param LembagaBuddhaRepository $lembagaBuddha
     * @param ProvinsiRepository $provinsi
     * @return mixed
     */
    public function __construct(
        LembagaBuddhaRepository $lembagaBuddha,
        ProvinsiRepository $provinsi
    ) {
        $this->lembagaBuddha = $lembagaBuddha;
        $this->provinsi = $provinsi;
        $this->jenisLembaga = request()->route('jenis_lembaga');
    }

    /**
     * Summary of index
     * @return \Illuminate\Contracts\View\View
     */
    public function index(): View
    {
        $jenisLembaga = $this->jenisLembaga;
        $kelolaMenu = KelolaMenu::get();

        return view('admin.lembaga_buddha.index', compact('jenisLembaga', 'kelolaMenu'));
    }

    /**
     * Summary of data
     * @return \Illuminate\Http\JsonResponse
     */
    public function data(): JsonResponse
    {
        $data = $this->lembagaBuddha->all([
            'jenis_lembaga' => $this->jenisLembaga
        ]);

        return datatables($data)
            ->addIndexColumn()
            ->addColumn('nama_provinsi', function ($data) {
                return $data->provinsi->nama_provinsi ?? '-';
            })
            ->addColumn('nama_kabupaten', function ($data) {
                return $data->kabupaten->nama_kabupaten ?? '-';
            })
            ->addColumn('aksi', function ($data) {
                return '
                <div class="btn-group btn-group-sm">
                    <a type="button" class="btn btn-icon btn-primary" href="' . route('admin.lembaga_buddha.edit', [$this->jenisLembaga, $data->id]) . '"><i class="fa fa-fw fa-edit"></i></a>
                    <button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('admin.lembaga_buddha.destroy', [$this->jenisLembaga, $data->id]) . '`)"><i class="fa fa-fw fa-trash"></i></button>
                </div>';
            })
            ->rawColumns(['aksi', 'status_publish'])
            ->toJson(true);
    }

    /**
     * Summary of create
     * @return \Illuminate\Contracts\View\View
     */
    public function create(): View
    {
        $listProvinsi = $this->provinsi->list('nama_provinsi');
        $jenisLembaga = $this->jenisLembaga;
        $kelolaMenu = KelolaMenu::get();

        return view('admin.lembaga_buddha.form', compact('listProvinsi', 'jenisLembaga', 'kelolaMenu'));
    }

    /**
     * Summary of store
     * @param \App\Http\Requests\LembagaBuddhaRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(LembagaBuddhaRequest $request): RedirectResponse
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $validated['jenis_lembaga'] = $this->jenisLembaga;
            $this->lembagaBuddha->create($validated);

            DB::commit();

            return redirect()
                ->route('admin.lembaga_buddha.index', $this->jenisLembaga)
                ->withSuccess('Data berhasil ditambah!');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->withInput()
                ->withSuccess('Data gagal ditambah!');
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
     * Summary of edit
     * @param mixed $jenisLembaga
     * @param mixed $id
     * @return \Illuminate\Contracts\View\View
     */
    public function edit($jenisLembaga, $id): View
    {
        $data = $this->lembagaBuddha->find($id);
        $listProvinsi = $this->provinsi->list('nama_provinsi');
        $listJenisLembaga = $this->jenisLembaga;
        $kelolaMenu = KelolaMenu::get();

        return view('admin.lembaga_buddha.form', compact('data', 'listProvinsi', 'listJenisLembaga', 'kelolaMenu'));
    }

    /**
     * Summary of update
     * @param \App\Http\Requests\LembagaBuddhaRequest $request
     * @param mixed $jenisLembaga
     * @param mixed $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(LembagaBuddhaRequest $request, $jenisLembaga, $id): RedirectResponse
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $validated['jenis_lembaga'] = $this->jenisLembaga;
            $this->lembagaBuddha->update($validated, $id);

            DB::commit();

            return redirect()
                ->route('admin.lembaga_buddha.index', $this->jenisLembaga)
                ->withSuccess('Data berhasil diubah!');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->withInput()
                ->withError('Data gagal diubah!');
        }
    }

    /**
     * Summary of destroy
     * @param mixed $jenisLembaga
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($jenisLembaga, $id): JsonResponse
    {
        $data = $this->lembagaBuddha->find($id);

        abort_if(!$data, 404);

        DB::beginTransaction();
        try {
            $this->lembagaBuddha->delete($id);

            DB::commit();

            return $this->ok(null, 'Data berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();

            return $this->oops($e->getMessage());
        }
    }

    /**
     * Summary of import
     * @return \Illuminate\Contracts\View\View
     */
    public function import(): View
    {
        $jenisLembaga = $this->jenisLembaga;
        $kelolaMenu = KelolaMenu::get();

        return view('admin.lembaga_buddha.import', compact('jenisLembaga', 'kelolaMenu'));
    }

    /**
     * Summary of fileImport
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function fileImport(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => 'required|mimes:csv,xls,xlsx|max:16048',
        ]);

        Excel::import(new LembagaBuddhaImport($this->jenisLembaga), $request->file('file'));

        return redirect()
            ->route('admin.lembaga_buddha.index', $this->jenisLembaga)
            ->withSuccess('Data berhasil diimport');
    }
}
