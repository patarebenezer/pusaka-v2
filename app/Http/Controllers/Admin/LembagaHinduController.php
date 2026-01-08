<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\LembagaHinduRequest;
use App\Imports\LembagaHinduImport;
use App\Models\KelolaMenu;
use App\Models\LembagaHindu;
use App\Repositories\LembagaHinduRepository;
use App\Repositories\ProvinsiRepository;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class LembagaHinduController extends Controller
{
    /**
     * Summary of lembagaHindu
     * @var
     */
    private $lembagaHindu;

    /**
     * Summary of provinsi
     * @var
     */
    private $provinsi;

    /**
     * Summary of jenis
     * @var
     */
    private $jenis;

    /**
     * Repository constructor.
     * define repository as variable
     *
     * @param LembagaHinduRepository $lembagaHindu
     * @param ProvinsiRepository $provinsi
     * @return mixed
     */
    public function __construct(
        LembagaHinduRepository $lembagaHindu,
        ProvinsiRepository $provinsi
    ) {
        $this->lembagaHindu = $lembagaHindu;
        $this->provinsi = $provinsi;
        $this->jenis = request()->route('jenis');
    }

    /**
     * Summary of index
     * @return \Illuminate\Contracts\View\View
     */
    public function index(): View
    {
        $jenis = $this->jenis;
        $kelolaMenu = KelolaMenu::get();

        return view('admin.lembaga_hindu.index', compact('jenis', 'kelolaMenu'));
    }

    /**
     * Summary of data
     * @param \Illuminate\Http\Request $request
     * @return bool|string
     */
    public function data(Request $request)
    {
        $data = $this->lembagaHindu->paginate($request);

        $start = $request->get("start");

        $search_arr = $request->get('search');

        $searchValue = $search_arr['value'];

        $totalRecords = LembagaHindu::select('count(*) as allcount')
            ->when($request->has('jenis'), function ($query) use ($request) {
                $query->where('jenis', $request->jenis);
            })->count();

        $totalRecordswithFilter = LembagaHindu::select('count(*) as allcount')
            ->when($request->has('jenis'), function ($query) use ($request) {
                $query->where('jenis', $request->jenis);
            })
            ->where('nama_lembaga', 'like', '%' . $searchValue . '%')
            ->count();

        $data_arr = array();

        $sno = $start + 1;

        foreach ($data as $record) {

            $aksi = '<div class="btn-group btn-group-sm">
                <a type="button" class="btn btn-icon btn-primary" href="' . route('admin.lembaga_hindu.edit', [$this->jenis, $record->id]) . '"><i class="fa fa-fw fa-edit"></i></a>
                <button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('admin.lembaga_hindu.destroy', [$this->jenis, $record->id]) . '`)"><i class="fa fa-fw fa-trash"></i></button>
            </div>';

            $data_arr[] = array(
                "DT_RowIndex" => $sno++,
                "nama_lembaga" => $record->nama_lembaga,
                "alamat" => $record->alamat,
                "nama_provinsi" => $record->provinsi->nama_provinsi ?? "-",
                "nama_kabupaten" => $record->kabupaten->nama_kabupaten ?? "-",
                "aksi" => $aksi
            );
        }

        $response = array(

            "draw" => intval($request->draw),

            "iTotalRecords" => $totalRecords,

            "iTotalDisplayRecords" => $totalRecordswithFilter,

            "aaData" => $data_arr

        );

        return json_encode($response);
    }

    /**
     * Summary of create
     * @return \Illuminate\Contracts\View\View
     */
    public function create(): View
    {
        $listProvinsi = $this->provinsi->list('nama_provinsi');
        $jenis = $this->jenis;
        $kelolaMenu = KelolaMenu::get();

        return view('admin.lembaga_hindu.form', compact('listProvinsi', 'jenis', 'kelolaMenu'));
    }

    /**
     * Summary of store
     * @param \App\Http\Requests\LembagaHinduRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(LembagaHinduRequest $request): RedirectResponse
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $validated['jenis'] = $this->jenis;
            $this->lembagaHindu->create($validated);

            DB::commit();

            return redirect()
                ->route('admin.lembaga_hindu.index', $this->jenis)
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
     * @param mixed $jenis
     * @param mixed $id
     * @return \Illuminate\Contracts\View\View
     */
    public function edit($jenis, $id): View
    {
        $data = $this->lembagaHindu->find($id);
        $listProvinsi = $this->provinsi->list('nama_provinsi');
        $jenisLembaga = $this->jenis;
        $kelolaMenu = KelolaMenu::get();

        return view('admin.lembaga_hindu.form', compact('data', 'listProvinsi', 'jenisLembaga', 'kelolaMenu'));
    }

    /**
     * Summary of update
     * @param \App\Http\Requests\LembagaHinduRequest $request
     * @param mixed $jenis
     * @param mixed $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(LembagaHinduRequest $request, $jenis, $id): RedirectResponse
    {
        DB::beginTransaction();
        try {

            $validated = $request->validated();
            $validated['jenis'] = $this->jenis;
            $this->lembagaHindu->update($validated, $id);

            DB::commit();

            return redirect()
                ->route('admin.lembaga_hindu.index', $this->jenis)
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
     * @param mixed $jenis
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($jenis, $id): JsonResponse
    {
        $data = $this->lembagaHindu->find($id);

        abort_if(!$data, 404);

        DB::beginTransaction();
        try {
            $this->lembagaHindu->delete($id);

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
        $jenis = $this->jenis;
        $kelolaMenu = KelolaMenu::get();

        return view('admin.lembaga_hindu.import', compact('jenis', 'kelolaMenu'));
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

        Excel::import(new LembagaHinduImport($this->jenis), $request->file('file'));
        return redirect()
            ->route('admin.lembaga_hindu.index', $this->jenis)
            ->withSuccess('Data berhasil diimport');
    }
}
