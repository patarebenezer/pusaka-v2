<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBantuanRequest;
use App\Http\Requests\UpdateBantuanRequest;
use App\Imports\BantuanImport;
use App\Models\Agama;
use App\Models\Bantuan;
use App\Models\Satker;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class BantuanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.bantuan.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $agama = Agama::query()
            ->select('id', 'nama_agama')
            ->get();

        $satker = Satker::query()
            ->select('id', 'nama_satker')
            ->get();

        return view('pages.bantuan.create', compact('agama', 'satker'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreBantuanRequest $request)
    {
        DB::beginTransaction();

        try {
            Bantuan::create($request->validated());

            DB::commit();

            return to_route('bantuan.index')->withSuccess('Data berhasil disimpan');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e);

            return redirect()->back()->withErrors('Data gagal disimpan');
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
        $data = Bantuan::query()
            ->when(auth()->user()->level == 'satker', function ($q) {
                return $q->where('satker_id', auth()->user()->satker_id);
            })
            ->findOrFail($id);

        return view('pages.bantuan.show', ['data' => $data]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Bantuan::query()
            ->when(auth()->user()->level == 'satker', function ($q) {
                return $q->where('satker_id', auth()->user()->satker_id);
            })
            ->findOrFail($id);

        $agama = Agama::query()
            ->select('id', 'nama_agama')
            ->get();

        $satker = Satker::query()
            ->select('id', 'nama_satker')
            ->get();

        return view('pages.bantuan.edit', compact('data', 'agama', 'satker'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateBantuanRequest $request, $id)
    {
        DB::beginTransaction();

        try {
            Bantuan::query()
                ->findOrFail($id)
                ->update($request->validated());

            DB::commit();

            return to_route('bantuan.index')->withSuccess('Data berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e);

            return redirect()->back()->withErrors('Data gagal diperbarui');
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
        DB::beginTransaction();

        try {
            Bantuan::query()
                ->when(auth()->user()->level == 'satker', function ($q) {
                    return $q->where('satker_id', auth()->user()->satker_id);
                })
                ->findOrFail($id)
                ->delete();

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Data berhasil dihapus'
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error($e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Data gagal dihapus'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function published(Request $request)
    {
        DB::beginTransaction();

        try {

            foreach ($request->selector as $item) {
                Bantuan::query()
                    ->when(auth()->user()->level == 'satker', function ($q) {
                        return $q->where('satker_id', auth()->user()->satker_id);
                    })
                    ->findOrFail($item)
                    ->update(['status_publish' => true]);
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Data berhasil dipublikasikan',
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Data gagal dipublikasikan',
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function unpublished(Request $request)
    {
        DB::beginTransaction();

        try {

            foreach ($request->selector as $item) {
                Bantuan::query()
                    ->when(auth()->user()->level == 'satker', function ($q) {
                        return $q->where('satker_id', auth()->user()->satker_id);
                    })
                    ->findOrFail($item)
                    ->update(['status_publish' => false]);
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Data berhasil dibatalkan publikasi',
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Data gagal dibatalkan publikasi',
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function import()
    {
        $agama = Agama::query()
            ->select('id', 'nama_agama')
            ->get();

        $satker = Satker::query()
            ->select('id', 'nama_satker')
            ->get();

        return view('pages.bantuan.import', compact('agama', 'satker'));
    }

    public function process(Request $request)
    {
        $rules = [
            'agama_id' => ['required'],
            'type' => ['required', 'in:keagamaan,pendidikan'],
            'pendis' => ['required_if:agama_id,1', 'required_if:type,pendidikan'],
            'file' => ['required', 'mimes:xlsx', 'max:16384'],
        ];

        $attributes = [
            'agama_id' => 'Agama',
            'type' => 'Tipe Bantuan',
            'pendis' => 'Eselon Pendis',
            'file' => 'File Excel',
        ];

        $this->validate($request, $rules, [], $attributes);

        try {

            Excel::import(new BantuanImport($request->agama_id, $request->jenis, $request->pendis, $request->type), $request->file('file'));
        } catch (ValidationException $e) {
            $failures = $e->failures();
            Log::error($failures);

            return response()->json([
                'status' => false,
                'message' => $failures[0]
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return response()->json([
            'status' => true,
            'message' => 'Berhasil import data'
        ], Response::HTTP_OK);
    }
}
