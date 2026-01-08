<?php

namespace App\Http\Controllers\Datatables;

use App\Http\Controllers\Controller;
use App\Models\JenisTempatIbadah;
use App\View\Components\ButtonAction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Blade;
use Yajra\DataTables\DataTables;

class DatatableTypeWorshipPlaceController extends Controller
{
    /**
     * Summary of list
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function list(Request $request): JsonResponse
    {
        $data = JenisTempatIbadah::query()
            ->with('agama:id,nama_agama')
            ->latest();

        if ($request->ajax()) {
            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('agama_id', function ($row) {
                    return $row->agama->nama_agama;
                })
                ->addColumn('actions', function ($row) {
                    $btn = '<div class="btn-group btn-group-sm">';
                    $btn .= Blade::renderComponent(
                        new ButtonAction(
                            'edit',
                            route('admin.master.jenis_tempat_ibadah.edit', $row->id)
                        )
                    );
                    $btn .= Blade::renderComponent(
                        new ButtonAction(
                            'delete',
                            route('admin.master.jenis_tempat_ibadah.destroy', $row->id)
                        )
                    );
                    $btn .= '</div>';

                    return $btn;
                })
                ->rawColumns([
                    'actions'
                ])
                ->toJson();
        }

        return abort(Response::HTTP_UNAUTHORIZED);
    }
}
