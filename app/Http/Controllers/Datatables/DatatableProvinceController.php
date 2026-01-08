<?php

namespace App\Http\Controllers\Datatables;

use App\Http\Controllers\Controller;
use App\Models\Provinsi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Yajra\DataTables\Facades\DataTables;

class DatatableProvinceController extends Controller
{
    /**
     * Summary of list
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function list(Request $request): JsonResponse
    {
        $data = Provinsi::query();

        if ($request->ajax()) {

            return DataTables::of($data)
                ->addIndexColumn()
                ->toJson();
        }

        return abort(Response::HTTP_UNAUTHORIZED);
    }
}
