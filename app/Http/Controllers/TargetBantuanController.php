<?php

namespace App\Http\Controllers;

use App\Models\Satker;
use App\Models\TargetBantuan;
use App\Repositories\TargetBantuanRepository;
use Illuminate\Http\Request;

class TargetBantuanController extends Controller
{
    private $repository;

    public function __construct(TargetBantuanRepository $targetBantuanRepository)
    {
        $this->repository = $targetBantuanRepository;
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
                    <a type="button" class="btn btn-icon btn-primary" href="'. route('target_bantuan.edit', $data->id) .'"><i class="fa fa-fw fa-edit"></i></a>
                    <button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('target_bantuan.destroy', $data->id) . '`)"><i class="fa fa-fw fa-trash"></i></button>
                </div>';
            })
            ->rawColumns(['aksi'])
            ->toJson(true);
    }

    public function index()
    {
        return view('pages.bantuan.target_bantuan.index');
    }

    public function create()
    {
        $user = auth()->user();

        if ($user->level == 'satker') {
            return view('pages.bantuan.target_bantuan.create-satker');
        }

        $list_satker = $list_satker = Satker::pluck('nama_satker', 'id')->toArray();

        return view('pages.bantuan.target_bantuan.create-admin', [
            'list_satker' => $list_satker,
        ]);
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        if ($user->level == 'satker') {

            $request->validate([
                'target_bantuan' => [
                    'required',
                    function($attribute, $value, $fail) use ($request, $user) {
                        $satker_id = $satker_id = $request->has('satker_id') ? $request->satker_id : $user->satker_id;
                        $checkTahapan = TargetBantuan::where('target_bantuan', $value)->where('satker_id', $satker_id)->first();

                        if($checkTahapan) {
                            $fail("Target Bantuan '{$value}' sudah terdaftar pada satker ini");
                        }
                    }
                ]
            ]);
        } else {
            $request->validate([
                'target_bantuan' => [
                    'required',
                    function($attribute, $value, $fail) use ($request) {
                        $satker_id = $request->satker_id;
                        $checkTahapan = TargetBantuan::where('target_bantuan', $value)->where('satker_id', $satker_id)->first();

                        if($checkTahapan) {
                            $fail("Tahapan Bantuan '{$value}' sudah terdaftar pada satker ini");
                        }
                    }
                ],
                'satker_id' => 'required'
            ]);
        }

        $data = $request->all();
        $data['satker_id'] = $request->has('satker_id') ? $request->satker_id : $user->satker_id;
        $data['status'] = $request->has('status') ? 1 : 0;

        try {
            $this->repository->create($data);
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withSuccess('Target Bantuan gagal ditambah!');
        }

        return redirect()->route('target_bantuan.index')->withSuccess('Data berhasil ditambah!');
    }

    public function edit($id)
    {
        $user = auth()->user();

        $data = $this->repository->find($id);

        if (!$data) {
            abort(404);
        }

        if ($user->level == 'satker') {
            return view('pages.bantuan.target_bantuan.edit-satker', ['data' => $data]);
        }

        $list_satker = Satker::pluck('nama_satker', 'id')->toArray();

        return view('pages.bantuan.target_bantuan.edit-admin', [
            'list_satker' => $list_satker,
            'data' => $data
        ]);
    }

    public function update(Request $request, $id)
    {
        $user = auth()->user();

        if ($user->level == 'satker') {
            $request->validate([
                'target_bantuan' => [
                    'required',
                    function($attribute, $value, $fail) use ($request, $user, $id) {
                        $satker_id = $request->has('satker_id') ? $request->satker_id : $user->satker_id;
                        $existingTargetBantuan = TargetBantuan::find($id);
                        $checkTargetBantuan = TargetBantuan::where('target_bantuan', $value)->where('satker_id', $satker_id)->first();

                        if($checkTargetBantuan && $existingTargetBantuan->target_bantuan != $value) {
                            $fail("Target Bantuan '{$value}' sudah terdaftar pada satker ini");
                        }
                    }
                ]
            ]);
        } else {
            $request->validate([
                'target_bantuan' => [
                    'required',
                    function($attribute, $value, $fail) use ($request, $user, $id) {
                        $satker_id = $request->has('satker_id') ? $request->satker_id : $user->satker_id;
                        $existingTargetBantuan = TargetBantuan::find($id);
                        $checkTargetBantuan = TargetBantuan::where('target_bantuan', $value)->where('satker_id', $satker_id)->first();

                        if($checkTargetBantuan && $existingTargetBantuan->target_bantuan != $value) {
                            $fail("Target Bantuan '{$value}' sudah terdaftar pada satker ini");
                        }
                    }
                ],
                'satker_id' => 'required'
            ]);
        }


        $data = $request->all();
        $data['status'] = $request->has('status') ? 1 : 0;

        try {
            $this->repository->update($data, $id);
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withSuccess('Target bantuan gagal diubah!');
        }

        return redirect()->route('target_bantuan.index')->withSuccess('Target Bantuan berhasil ditambah!');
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
