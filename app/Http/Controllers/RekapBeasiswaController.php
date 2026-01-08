<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRekapBeasiswaRequest;
use App\Http\Requests\UpdateRekapBeasiswaRequest;
use App\Imports\RekapBeasiswaImport;
use App\Models\Beasiswa;
use App\Models\KelolaMenu;
use App\Models\RekapBeasiswa;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class RekapBeasiswaController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($idBeasiswa)
    {
        $kelolaMenu = KelolaMenu::get();

        $beasiswa = Beasiswa::findOrFail($idBeasiswa);

        return view('pages.beasiswa.rekap.create', [
            'kelolaMenu' => $kelolaMenu,
            'beasiswa' => $beasiswa
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreRekapBeasiswaRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRekapBeasiswaRequest $request)
    {
        DB::beginTransaction();

        try {
            RekapBeasiswa::create($request->validated());

            DB::commit();

            return to_route('beasiswa.show', ['id' => $request->beasiswa_id])->withSuccess('Data berhasil disimpan');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error($e->getMessage());

            return redirect()->back()->withErrors('Data gagal disimpan');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\RekapBeasiswa  $rekapBeasiswa
     * @return \Illuminate\Http\Response
     */
    public function edit($id, $idBeasiswa)
    {
        $data = RekapBeasiswa::findOrFail($id);

        $beasiswa = Beasiswa::findOrFail($idBeasiswa);

        $kelolaMenu = KelolaMenu::get();

        return view('pages.beasiswa.rekap.edit', [
            'kelolaMenu' => $kelolaMenu,
            'beasiswa' => $beasiswa,
            'data' => $data,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateRekapBeasiswaRequest  $request
     * @param  \App\Models\RekapBeasiswa  $rekapBeasiswa
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRekapBeasiswaRequest $request, $id)
    {
        DB::beginTransaction();

        try {
            $data = RekapBeasiswa::query()
                ->findOrFail($id);
            $data->update($request->validated());

            DB::commit();

            return to_route('beasiswa.show', ['id' => $data->beasiswa_id])->withSuccess('Data berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error($e->getMessage());

            return redirect()->back()->withErrors('Data gagal diperbarui');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\RekapBeasiswa  $rekapBeasiswa
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            RekapBeasiswa::query()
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
                RekapBeasiswa::query()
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
                RekapBeasiswa::query()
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

    public function import($beasiswaId)
    {
        $beasiswa = Beasiswa::findOrFail($beasiswaId);

        return view('pages.beasiswa.rekap.import', ['data' => $beasiswa]);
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

            Excel::import(new RekapBeasiswaImport($request->agama_id, $request->satker_id, $request->beasiswa_id), $request->file('file'));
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
