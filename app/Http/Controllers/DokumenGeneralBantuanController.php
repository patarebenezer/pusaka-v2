<?php

namespace App\Http\Controllers;

use App\Models\Satker;
use App\Repositories\DokumenGeneralBantuanRepository;
use Illuminate\Http\Request;

class DokumenGeneralBantuanController extends Controller
{
    public $repository;
    public function __construct(DokumenGeneralBantuanRepository $repository)
    {
        $this->repository = $repository;
    }

    public function data()
    {
        $user = auth()->user();

        $data = $this->repository->all($user->satker_id);

        return datatables($data)
            ->addIndexColumn()
            ->addColumn('satker', function($data) {
                return $data->owner->nama_satker;
            })
            ->editColumn('status', function($data) {
                return $data->status == 1 ? 'aktif' : 'tidak aktif';
            })
            ->addColumn('aksi', function ($data) {
                return '
                <div class="btn-group btn-group-sm">
                    <a type="button" class="btn btn-icon btn-primary" href="'. route('dokumen_general_bantuan.edit', $data->id) .'"><i class="fa fa-fw fa-edit"></i></a>
                    <button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('dokumen_general_bantuan.destroy', $data->id) . '`)"><i class="fa fa-fw fa-trash"></i></button>
                </div>';
            })
            ->rawColumns(['aksi'])
            ->toJson(true);
    }

    public function index()
    {
        $user = auth()->user();

        if($user->level == 'satker') {
            return view('pages.bantuan.dokumen_general_bantuan.index-satker');
        }

        return view('pages.bantuan.dokumen_general_bantuan.index-admin');
    }

    public function create()
    {
        $user = auth()->user();

        if($user->level == 'satker') {
            return view('pages.bantuan.dokumen_general_bantuan.create-satker');
        }

        $list_satker = Satker::pluck('nama_satker', 'id')->toArray();
        return view('pages.bantuan.dokumen_general_bantuan.create-admin', ['list_satker' => $list_satker]);
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        if ($user->level == 'satker') {
            $request->validate([
                'nama' => ['required'],
                'tipe' => ['required',],
                'ukuran' => ['required','integer'],
            ]);
        } else {
            $request->validate([
                'nama' => ['required'],
                'tipe' => ['required',],
                'ukuran' => ['required','integer'],
                'satker_id' => ['required']
            ]);
        }

        $data = $request->all();

        if ($user->level == 'satker') {
            $data['satker_id'] = $user->satker_id;
        }

        try {
            $this->repository->create($data);

        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withSuccess('Dokumen general gagal ditambah!');
        }

        return redirect()->route('dokumen_general_bantuan.index')->withSuccess('Data berhasil ditambah!');

    }

    public function edit ($id)
    {
        $user = auth()->user();
        $data = $this->repository->find($id);

        if (!$data) {
            abort(404);
        }

        if ($user->level == 'satker') {
            return view('pages.bantuan.dokumen_general_bantuan.edit-satker', ['data' => $data]);
        }

        $list_satker = Satker::pluck('nama_satker', 'id')->toArray();
        return view('pages.bantuan.dokumen_general_bantuan.edit-admin', ['data' => $data, 'list_satker' => $list_satker]);
    }

    public function update(Request $request, $id)
    {
        $user = auth()->user();

        if ($user->level == 'satker') {
            $request->validate([
                'nama' => ['required'],
                'tipe' => ['required',],
                'ukuran' => ['required','integer'],
            ]);
        } else {
            $request->validate([
                'nama' => ['required'],
                'tipe' => ['required',],
                'ukuran' => ['required','integer'],
                'satker_id' => ['required']
            ]);
        }

        $data = $request->all();

        if ($user->level == 'satker') {
            $data['satker_id'] = $user->satker_id;
        }

        $data['status'] = $request->has('status') ? 1:0;

        try {
            $this->repository->update($data, $id);
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withSuccess('Dokumen general gagal diubah!');
        }

        return redirect()->route('dokumen_general_bantuan.index')->withSuccess('Data berhasil diubah!');
    }

    public function destroy($id)
    {
        $dokumen = $this->repository->find($id);
        abort_if(!$dokumen, 404);

        try {
            $dokumen->delete();

            return $this->ok(null, 'Data berhasil dihapus');
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }
}
