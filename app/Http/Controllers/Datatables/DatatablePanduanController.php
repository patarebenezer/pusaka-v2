<?php

namespace App\Http\Controllers\Datatables;

use App\Http\Controllers\Controller;
use App\Models\Panduan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class DatatablePanduanController extends Controller
{
    public function list(Request $request)
    {
        $data = Panduan::latest();

        if ($request->ajax()) {

            return DataTables::of($data)
                ->filter(function ($query) {
                    if (request('search.value')) {
                        $query->where(function ($q) {

                            $q->whereRaw('LOWER(kode) like ?', '%' . Str::lower(request('search.value')) . '%')
                                ->orWhereRaw('LOWER(judul) like ?', '%' . Str::lower(request('search.value')) . '%')
                                ->orWhereRaw('LOWER(deskripsi) like ?', '%' . Str::lower(request('search.value')) . '%');
                        });
                    }
                })
                ->addIndexColumn()
                ->editColumn('pdf_link', function ($data) {
                    return '<a class="badge badge-success mr-1 mb-1 mt-1"  href="' . $data->pdf_link . '"><i class="fa fa-fw fa-eye mr-2"></i> Lihat</a>';
                })
                ->editColumn('path_file', function ($data) {
                    if ($data->path_file) {
                        return '<a class="badge badge-success mr-1 mb-1 mt-1" href="' . config('do.url') . $data->path_file . '"><i class="fa fa-fw fa-eye mr-2"></i>Lihat</a>';
                    } else {
                        return '<span class="badge badge-danger mr-1 mb-1 mt-1">Tidak ada</span>';
                    }
                })
                ->editColumn('status_publish', function ($data) {
                    if ($data->status_publish) {
                        return '<span class="badge badge-success mr-1 mb-1 mt-1">Published</span>';
                    } else {
                        return '<span class="badge badge-danger mr-1 mb-1 mt-1">Unpublished</span>';
                    }
                })
                ->editColumn('deskripsi', function ($data) {
                    return $data->deskripsi ?? '-';
                })
                ->addColumn('aksi', function ($data) {
                    $button = '<div class="btn-group btn-group-sm">';
                    $button .= '<a type="button" class="btn btn-icon btn-primary" href="' . route('admin.panduan.edit', $data->id) . '"><i class="fa fa-fw fa-edit"></i></a>';
                    $button .= '<button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('admin.panduan.destroy', $data->id) . '`)"><i class="fa fa-fw fa-trash"></i></button>';
                    $button .= '</div>';

                    return $button;
                })
                ->rawColumns([
                    'aksi',
                    'pdf_link',
                    'path_file',
                    'status_publish'
                ])
                ->toJson();
        }
    }
}
