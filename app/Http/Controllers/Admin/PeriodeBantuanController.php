<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PeriodeBantuan;
use App\Repositories\PeriodeBantuanRepository;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PeriodeBantuanController extends Controller
{
    public $periodeBantuanRepository;
    public function __construct(PeriodeBantuanRepository $periodeBantuanRepository)
    {
        $this->periodeBantuanRepository = $periodeBantuanRepository;
    }

    public function index()
    {
        return view('admin.master.bantuan.periode_bantuan.index');
    }

    public function data()
    {
        $data = $this->periodeBantuanRepository->all();

        return datatables($data)
            ->addIndexColumn()
            ->editColumn('tgl_mulai', function($data) {
                return tanggalIndonesia($data->tgl_mulai);
            })
            ->editColumn('tgl_selesai', function($data) {
                return tanggalIndonesia($data->tgl_selesai);
            })
            ->editColumn('is_published', function($data) {
                return $data->is_published == 1 ? 'ya' : 'tidak';
            })
            ->addColumn('aksi', function ($data) {
                return '
                <div class="btn-group btn-group-sm">
                    <a type="button" class="btn btn-icon btn-primary" href="'. route('admin.master.periode_bantuan.edit', $data->id) .'"><i class="fa fa-fw fa-edit"></i></a>
                    <button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('admin.master.periode_bantuan.destroy', $data->id) . '`)"><i class="fa fa-fw fa-trash"></i></button>
                </div>';
            })
            ->rawColumns(['aksi'])
            ->toJson(true);
    }

    public function create()
    {
        return view('admin.master.bantuan.periode_bantuan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => ['required', Rule::unique('m_periode_bantuan', 'nama')],
            'tahun' => ['required'],
            'tgl_mulai' => ['required'],
            'tgl_selesai' => ['required']
        ],[
            'nama.unique' => 'Nama Periode Sudah Terpakai',
            'nama.required' => 'Nama Periode Wajib Diisi'
        ]);

        try {
            $this->periodeBantuanRepository->create($request->all());

        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withSuccess('Data Periode gagal ditambah!');
        }

        return redirect()->route('admin.master.periode_bantuan.index')->withSuccess('Data berhasil ditambah!');

    }

    public function edit(PeriodeBantuan $periodeBantuan)
    {
        return view('admin.master.bantuan.periode_bantuan.edit', ['data' => $periodeBantuan]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => ['required'],
            'tahun' => ['required'],
            'tgl_mulai' => ['required'],
            'tgl_selesai' => ['required']
        ]);

        $data = $request->all();
        $data['is_published'] = $request->has('is_published') ? 1 : 0;

        try {
            $this->periodeBantuanRepository->update($data, $id);

        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withSuccess('Data Periode gagal ditambah!');

        }

        return redirect()->route('admin.master.periode_bantuan.index')->withSuccess('Data berhasil diubah!');
    }

    public function destroy($id)
    {
        $periodeBantuan = $this->periodeBantuanRepository->getById($id);
        abort_if(!$periodeBantuan, 404);

        try {
            $periodeBantuan->delete();

            return $this->ok(null, 'Data berhasil dihapus');
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }
}
