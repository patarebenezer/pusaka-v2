<?php

namespace App\Http\Controllers\Datatables;

use App\Http\Controllers\Controller;
use App\Models\Kecamatan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Yajra\DataTables\Facades\DataTables;

class DatatableDistrictController extends Controller
{
    /**
     * Summary of list
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function list(Request $request): JsonResponse
    {
        $data = Kecamatan::query()
            ->select([
                'kabupaten_id',
                'nama_kecamatan'
            ])
            ->with('kabupaten:id,nama_kabupaten');

        if ($request->ajax()) {

            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('kabupaten_id', function ($row) {
                    return $row->kabupaten->nama_kabupaten;
                })
                ->toJson();
        }

        return abort(Response::HTTP_UNAUTHORIZED);
    }
}
