<?php

namespace App\Http\Controllers;

use App\Models\Satker;
use App\Models\TahapanBantuan;
use App\Repositories\TahapanBantuanRepository;
use Illuminate\Http\Request;

class TahapanBantuanController extends Controller
{
    private $repository;

    public function __construct(TahapanBantuanRepository $repository)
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
                    <a type="button" class="btn btn-icon btn-primary" href="'. route('tahapan_bantuan.edit', $data->id) .'"><i class="fa fa-fw fa-edit"></i></a>
                    <button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('tahapan_bantuan.destroy', $data->id) . '`)"><i class="fa fa-fw fa-trash"></i></button>
                </div>';
            })
            ->rawColumns(['aksi'])
            ->toJson(true);
    }

    public function index()
    {
        return view('pages.bantuan.tahapan_bantuan.index');
    }

    public function create()
    {
        $user = auth()->user();

        $list_tahapan = [
            'pendaftaran' => 'Pendaftaran',
            'verifikasi' => 'Verifikasi',
            'revisi' => 'Revisi',
            'aplikasi lain' => 'Aplikasi Lain',
            'pengumuman' => 'Pengumuman'
        ];

        if ($user->level == 'satker') {
            return view('pages.bantuan.tahapan_bantuan.create-satker', [
                'list_tahapan' => $list_tahapan
            ]);
        }

        $list_satker = $list_satker = Satker::pluck('nama_satker', 'id')->toArray();

        return view('pages.bantuan.tahapan_bantuan.create-admin', [
            'list_satker' => $list_satker,
            'list_tahapan' => $list_tahapan
        ]);
    }

    public function store(Request $request)
    {

        $user = auth()->user();

        if ($user->level == 'satker') {

            $request->validate([
                'nama' => [
                    'required',
                    function($attribute, $value, $fail) use ($request, $user) {
                        $satker_id = $satker_id = $request->has('satker_id') ? $request->satker_id : $user->satker_id;
                        $checkTahapan = TahapanBantuan::where('nama', $value)->where('satker_id', $satker_id)->first();

                        if($checkTahapan) {
                            $fail("Tahapan {$value} sudah terdaftar pada satker ini");
                        }
                    }
                ]
            ]);
        } else {
            $request->validate([
                'nama' => [
                    'required',
                    function($attribute, $value, $fail) use ($request) {
                        $satker_id = $request->satker_id;
                        $checkTahapan = TahapanBantuan::where('nama', $value)->where('satker_id', $satker_id)->first();

                        if($checkTahapan) {
                            $fail("Tahapan {$value} sudah terdaftar pada satker ini");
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
            return redirect()->back()->withInput()->withSuccess('Tahapan bantuan gagal ditambah!');
        }

        return redirect()->route('tahapan_bantuan.index')->withSuccess('Data berhasil ditambah!');
    }

    public function edit($id)
    {
        $user = auth()->user();

        $data = $this->repository->find($id);

        if (!$data) {
            abort(404);
        }

        $list_tahapan = [
            'pendaftaran' => 'Pendaftaran',
            'verifikasi' => 'Verifikasi',
            'revisi' => 'Revisi',
            'aplikasi lain' => 'Aplikasi Lain',
            'pengumuman' => 'Pengumuman'
        ];

        if ($user->level == 'satker') {
            return view('pages.bantuan.tahapan_bantuan.edit-satker', [
                'list_tahapan' => $list_tahapan,
                'data' => $data
            ]);
        }

        $list_satker = $list_satker = Satker::pluck('nama_satker', 'id')->toArray();

        return view('pages.bantuan.tahapan_bantuan.edit-admin', [
            'list_satker' => $list_satker,
            'list_tahapan' => $list_tahapan,
            'data' => $data
        ]);
    }

    public function update(Request $request, $id)
    {
        $user = auth()->user();

        if ($user->level == 'satker') {
            $request->validate([
                'nama' => [
                    'required',
                    function($attribute, $value, $fail) use ($request, $user, $id) {
                        $satker_id = $request->has('satker_id') ? $request->satker_id : $user->satker_id;
                        $existingTahapan = TahapanBantuan::find($id);
                        $checkTahapan = TahapanBantuan::where('nama', $value)->where('satker_id', $satker_id)->first();

                        if($checkTahapan && $existingTahapan->nama != $value) {
                            $fail("Tahapan {$value} sudah terdaftar pada satker ini");
                        }
                    }
                ]
            ]);
        } else {
            $request->validate([
                'nama' => [
                    'required',
                    function($attribute, $value, $fail) use ($request, $user, $id) {
                        $satker_id = $request->has('satker_id') ? $request->satker_id : $user->satker_id;
                        $existingTahapan = TahapanBantuan::find($id);
                        $checkTahapan = TahapanBantuan::where('nama', $value)->where('satker_id', $satker_id)->first();

                        if($checkTahapan && $existingTahapan->nama != $value) {
                            $fail("Tahapan {$value} sudah terdaftar pada satker ini");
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
            return redirect()->back()->withInput()->withSuccess('Tahapan bantuan gagal diubah!');
        }

        return redirect()->route('tahapan_bantuan.index')->withSuccess('Tahapan Bantuan berhasil ditambah!');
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
