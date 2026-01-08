<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdatePelatihanRequest;
use App\Models\Pelatihan;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PelatihanController extends Controller
{
    public function index()
    {
        return view('pages.pelatihan.index');
    }

    public function edit($id)
    {
        $data = Pelatihan::query()
            ->where(function ($q) {
                return $q->where('satker_id', auth()->user()->satker_id)->orWhereNull('satker_id');
            })
            ->findOrFail($id);

        return view('pages.pelatihan.edit', [
            'data' => $data
        ]);
    }

    public function update(UpdatePelatihanRequest $request, $id)
    {
        DB::beginTransaction();

        try {
            Pelatihan::query()
                ->where(function ($q) {
                    return $q->where('satker_id', auth()->user()->satker_id)->orWhereNull('satker_id');
                })
                ->findOrFail($id)
                ->update($request->validated());

            DB::commit();

            return to_route('pelatihan.index')->withSuccess('Data berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error($e);

            return redirect()->back()->withErrors('Data gagal diperbarui');
        }
    }

    public function published(Request $request)
    {
        DB::beginTransaction();

        try {
            foreach ($request->selector as $item) {
                Pelatihan::query()
                    ->where(function ($q) {
                        return $q->where('satker_id', auth()->user()->satker_id)->orWhereNull('satker_id');
                    })
                    ->findOrFail($item)
                    ->update(['is_publish' => true]);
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
                Pelatihan::query()
                    ->where(function ($q) {
                        return $q->where('satker_id', auth()->user()->satker_id)->orWhereNull('satker_id');
                    })
                    ->findOrFail($item)
                    ->update(['is_publish' => false]);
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
}
