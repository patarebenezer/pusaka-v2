<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRekapBantuanRequest;
use App\Http\Requests\UpdateRekapBantuanRequest;
use App\Imports\RekapBantuanImport;
use App\Models\Bantuan;
use App\Models\KelolaMenu;
use App\Models\RekapBantuan;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class RekapBantuanController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($idBantuan)
    {
        $kelolaMenu = KelolaMenu::get();

        $bantuan = Bantuan::findOrFail($idBantuan);

        return view('pages.bantuan.rekap.create', [
            'kelolaMenu' => $kelolaMenu,
            'bantuan' => $bantuan
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRekapBantuanRequest $request)
    {
        DB::beginTransaction();

        try {
            RekapBantuan::create($request->validated());

            DB::commit();

            return to_route('bantuan.show', ['id' => $request->bantuan_id])->withSuccess('Data berhasil disimpan');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error($e->getMessage());

            return redirect()->back()->withErrors('Data gagal disimpan');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id, $idBantuan)
    {
        $data = RekapBantuan::findOrFail($id);

        $bantuan = Bantuan::findOrFail($idBantuan);

        $kelolaMenu = KelolaMenu::get();

        return view('pages.bantuan.rekap.edit', [
            'kelolaMenu' => $kelolaMenu,
            'bantuan' => $bantuan,
            'data' => $data,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRekapBantuanRequest $request, $id)
    {
        DB::beginTransaction();

        try {
            $data = RekapBantuan::query()
                ->findOrFail($id);
            $data->update($request->validated());

            DB::commit();

            return to_route('bantuan.show', ['id' => $data->bantuan_id])->withSuccess('Data berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error($e->getMessage());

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
            RekapBantuan::query()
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
                RekapBantuan::query()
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
                RekapBantuan::query()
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

    public function import($bantuanId)
    {
        $bantuan = Bantuan::findOrFail($bantuanId);

        return view('pages.bantuan.rekap.import', [
            'data' => $bantuan
        ]);
    }

    public function process(Request $request)
    {
        $rules = [
            'file' => ['required', 'mimes:xlsx', 'max:16384'],
        ];

        $attributes = [
            'file' => 'File Excel',
        ];

        $this->validate($request, $rules, [], $attributes);

        try {
            Excel::import(new RekapBantuanImport($request->agama_id, $request->satker_id ?? null, $request->bantuan_id, $request->type), $request->file('file'));
        } catch (ValidationException $e) {
            $failures = $e->failures();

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
