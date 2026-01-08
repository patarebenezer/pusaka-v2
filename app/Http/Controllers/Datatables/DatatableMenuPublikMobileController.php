<?php

namespace App\Http\Controllers\Datatables;

use App\Http\Controllers\Controller;
use App\Models\MenuPublikMobile;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class DatatableMenuPublikMobileController extends Controller
{
    public function list(Request $request)
    {
        $data = MenuPublikMobile::query()
            ->with('children')
            ->where('kategori_layanan_id', $request->integer('kategori_layanan_id'))
            ->orderBy('nomor_urutan', 'ASC');

        if ($request->ajax()) {
            return DataTables::of($data)
                ->filter(function ($query) {
                    if (request('search.value')) {
                        $query->where(function ($q) {
                            $q->whereRaw('LOWER(title) like ?', '%' . Str::lower(request('search.value')) . '%');
                        });
                    }
                })
                ->addIndexColumn()
                ->editColumn('parent_id', function ($row) {
                    return $row->parent->title ?? null;
                })
                ->editColumn('icon', function ($row) {
                    if ($row->icon) {
                        return '<a class="badge badge-success mr-1 mb-1 mt-1" target="_blank" href="' . config('do.url') . $row->icon . '"><i class="fa fa-fw fa-eye mr-2"></i>Lihat</a>';
                    } else {
                        return '<span class="badge badge-danger mr-1 mb-1 mt-1">Tidak ada</span>';
                    }
                })
                ->editColumn('created_at', function ($row) {
                    return $row->created_at->isoFormat('LLLL');
                })
                ->editColumn('updated_at', function ($row) {
                    return $row->updated_at->isoFormat('LLLL');
                })
                ->editColumn('status_publish', function ($row) {
                    if ($row->status_publish) {
                        return '<span class="badge badge-success mr-1 mb-1 mt-1">Published</span>';
                    } else {
                        return '<span class="badge badge-danger mr-1 mb-1 mt-1">Unpublished</span>';
                    }
                })
                ->addColumn('actions', function ($row) {
                    $button = '<div class="btn-group btn-group-sm">';
                    if ($row->children()->exists()) {
                        $button .= '<button data-toggle="modal" data-target="#sequence-menu-publik-mobile-modal" data-parent-id="' . $row->id . '" class="btn btn-icon btn-info"><i class="fa fa-fw fa-sort"></i></button>';
                    }
                    $button .= '<a href="' . route('admin.menu-publik.edit', ['id' => $row->id]) . '" class="btn btn-icon btn-primary"><i class="fa fa-fw fa-edit"></i></a>';
                    $button .= '<button type="button" class="btn btn-icon btn-destroy btn-danger" data-id="' . $row->id . '" data-cy="delete"><i class="fa fa-fw fa-trash"></i></button>';
                    $button .= '</div>';

                    return $button;
                })
                ->rawColumns(['status_publish', 'icon', 'created_at', 'updated_at', 'actions'])
                ->toJson();
        }
    }
}
