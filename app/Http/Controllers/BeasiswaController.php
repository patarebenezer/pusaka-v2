<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBeasiswaRequest;
use App\Http\Requests\UpdateBeasiswaRequest;
use App\Imports\BeasiswaImport;
use App\Models\Agama;
use App\Models\Beasiswa;
use App\Models\Pendis;
use App\Models\Satker;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class BeasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.beasiswa.index');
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

        $pendis = Pendis::query()
            ->select('kode', 'nama')
            ->get();

        return view('pages.beasiswa.create', compact('agama', 'satker', 'pendis'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreBeasiswaRequest $request)
    {
        DB::beginTransaction();

        try {
            Beasiswa::create($request->validated());

            DB::commit();

            return to_route('beasiswa.index')->withSuccess('Data berhasil disimpan');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error($e->getMessage());

            return back()->withErrors('Data gagal disimpan');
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
        $data = Beasiswa::query()
            ->when(auth()->user()->level == 'satker', function ($q) {
                return $q->where('satker_id', auth()->user()->satker_id);
            })
            ->findOrFail($id);

        return view('pages.beasiswa.show', ['data' => $data]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Beasiswa::query()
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

        $pendis = Pendis::query()
            ->select('kode', 'nama')
            ->get();

        return view('pages.beasiswa.edit', compact('data', 'agama', 'satker', 'pendis'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateBeasiswaRequest $request, $id)
    {
        DB::beginTransaction();

        try {
            Beasiswa::query()
                ->when(auth()->user()->level == 'satker', function ($q) {
                    return $q->where('satker_id', auth()->user()->satker_id);
                })
                ->findOrFail($id)
                ->update($request->validated());

            DB::commit();

            return to_route('beasiswa.index')->withSuccess('Data berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error($e->getMessage());

            return back()->withErrors('Data gagal diperbarui');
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
            Beasiswa::query()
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
                Beasiswa::query()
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
                Beasiswa::query()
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

        return view('pages.beasiswa.import', compact('agama', 'satker'));
    }

    public function process(Request $request)
    {
        $rules = [
            'agama_id' => ['required'],
            'file' => ['required', 'mimes:xlsx', 'max:16384'],
        ];

        $attributes = [
            'agama_id' => 'Agama',
            'file' => 'File Excel',
        ];

        $this->validate($request, $rules, [], $attributes);

        try {
            Excel::import(new BeasiswaImport($request->agama_id), $request->file('file'));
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
