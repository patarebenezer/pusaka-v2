<?php

namespace App\Http\Controllers\Datatables;

use App\Http\Controllers\Controller;
use App\Models\Kelurahan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Yajra\DataTables\Facades\DataTables;

class DatatableVillageController extends Controller
{
    /**
     * Summary of list
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function list(Request $request): JsonResponse
    {
        $data = Kelurahan::query()
            ->select([
                'kecamatan_id',
                'nama_kelurahan'
            ])
            ->with('kecamatan:id,nama_kecamatan');

        if ($request->ajax()) {

            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('kecamatan_id', function ($row) {
                    return $row->kecamatan->nama_kecamatan;
                })
                ->toJson();
        }

        return abort(Response::HTTP_UNAUTHORIZED);
    }
}
