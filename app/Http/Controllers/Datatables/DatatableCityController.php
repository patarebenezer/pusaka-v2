<?php

namespace App\Http\Controllers\Datatables;

use App\Http\Controllers\Controller;
use App\Models\Kabupaten;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Yajra\DataTables\Facades\DataTables;

class DatatableCityController extends Controller
{
    /**
     * Summary of list
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function list(Request $request): JsonResponse
    {
        $data = Kabupaten::query()
            ->select([
                'provinsi_id',
                'nama_kabupaten'
            ])
            ->with('provinsi:id,nama_provinsi');

        if ($request->ajax()) {

            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('provinsi_id', function ($row) {
                    return $row->provinsi->nama_provinsi;
                })
                ->toJson();
        }

        return abort(Response::HTTP_UNAUTHORIZED);
    }
}
