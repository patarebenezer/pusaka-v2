<?php

namespace App\Http\Controllers\Datatables;

use App\Http\Controllers\Controller;
use App\Models\KategoriLayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class DatatableKategoriLayananController extends Controller
{
    public function list(Request $request)
    {
        $data = KategoriLayanan::query()
            ->withCount('menuPublik')
            ->orderBy('sequence', 'ASC');

        if ($request->ajax()) {

            return DataTables::of($data)
                ->filter(function ($query) {
                    if (request('search.value')) {
                        $query->where(function ($q) {

                            $q->whereRaw('LOWER(name) like ?', '%' . Str::lower(request('search.value')) . '%');
                        });
                    }
                })
                ->addIndexColumn()
                ->editColumn('is_publish', function ($row) {
                    if ($row->is_publish) {
                        return '<span class="badge badge-success mr-1 mb-1 mt-1">Published</span>';
                    } else {
                        return '<span class="badge badge-danger mr-1 mb-1 mt-1">Unpublished</span>';
                    }
                })
                ->editColumn('created_at', function ($row) {
                    return $row->created_at->isoFormat('LLLL');
                })
                ->editColumn('updated_at', function ($row) {
                    return $row->updated_at->isoFormat('LLLL');
                })
                ->addColumn('actions', function ($row) {

                    $btn = '<div class="btn-group btn-group-sm">';
                    $btn .= '<a href="' . route('admin.kategori-layanan.show', ['kategori_layanan' => $row]) . '" class="btn btn-icon btn-dark"><i class="fa fa-fw fa-info"></i></a>';
                    $btn .= '<button type="button" data-id="' . $row->id . '" data-toggle="modal" data-target="#edit-modal-kategori-layanan" class="btn btn-icon btn-primary"><i class="fa fa-fw fa-edit"></i></button>';
                    if (!$row->menuPublik()->exists()) {
                        $btn .= '<a href="javascript:void(0);" data-id="' . $row->id . '" class="btn btn-icon btn-danger btn-destroy"><i class="fa fa-fw fa-trash"></i></a>';
                    }
                    $btn .= '</div>';

                    return $btn;
                })
                ->rawColumns([
                    'is_publish',
                    'created_at',
                    'updated_at',
                    'actions',
                ])
                ->toJson();
        }
    }
}
