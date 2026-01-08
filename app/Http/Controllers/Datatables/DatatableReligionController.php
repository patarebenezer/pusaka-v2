<?php

namespace App\Http\Controllers\Datatables;

use App\Http\Controllers\Controller;
use App\Models\Agama;
use App\View\Components\BadgeStatusPublish;
use App\View\Components\ButtonAction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Blade;
use Yajra\DataTables\Facades\DataTables;

class DatatableReligionController extends Controller
{
    public function list(Request $request): JsonResponse
    {
        $data = Agama::latest();

        if ($request->ajax()) {
            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('status_publish', function ($row) {
                    return Blade::renderComponent(
                        new BadgeStatusPublish(
                            $row->status_publish
                        )
                    );
                })
                ->addColumn('actions', function ($row) {
                    $btn = '<div class="btn-group btn-group-sm">';
                    $btn .= Blade::renderComponent(
                        new ButtonAction(
                            'edit',
                            route('admin.master.agama.edit', $row->id)
                        )
                    );
                    $btn .= Blade::renderComponent(
                        new ButtonAction(
                            'delete',
                            route('admin.master.agama.destroy', $row->id)
                        )
                    );
                    $btn .= '</div>';

                    return $btn;
                })
                ->rawColumns([
                    'status_publish',
                    'actions'
                ])
                ->toJson();
        }

        return abort(Response::HTTP_UNAUTHORIZED);
    }
}
