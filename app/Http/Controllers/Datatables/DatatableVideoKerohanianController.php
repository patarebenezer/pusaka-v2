<?php

namespace App\Http\Controllers\Datatables;

use App\Http\Controllers\Controller;
use App\Models\VideoKerohanian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class DatatableVideoKerohanianController extends Controller
{
    public function list(Request $request)
    {
        $data = VideoKerohanian::latest();

        if ($request->ajax()) {
            return DataTables::of($data)
            ->filter(function ($query) {
                if (request('search.value')) {
                    $query->where(function ($q) {

                        $q->whereRaw('LOWER(judul) like ?', '%' . Str::lower(request('search.value')) . '%')
                            ->orWhereHas('agama', function ($q) {
                                return $q->whereRaw('LOWER(nama_agama) like ?', '%' . Str::lower(request('search.value')) . '%');
                            });
                    });
                }
            })
            ->addIndexColumn()
                ->addIndexColumn()
                ->editColumn('agama_id', function ($data) {
                    return $data->agama->nama_agama;
                })
                ->editColumn('video_url', function ($data) {
                    return '<a class="badge badge-success mr-1 mb-1 mt-1" href="' . $data->video_url . '"><i class="fa fa-fw fa-eye mr-2"></i>Lihat</a>';
                })
                ->editColumn('path_thumbnail', function ($data) {
                    if ($data->path_thumbnail) {
                        return '<a class="badge badge-success mr-1 mb-1 mt-1" href="' . Storage::disk('public')->url($data->path_thumbnail) . '"><i class="fa fa-fw fa-eye mr-2"></i>Lihat</a>';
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
                ->addColumn('aksi', function ($data) {
                    $button = '<div class="btn-group btn-group-sm">';
                    $button .= '<a type="button" class="btn btn-icon btn-primary" href="' . route('admin.video_kerohanian.edit', $data->id) . '"><i class="fa fa-fw fa-edit"></i></a>';
                    $button .= '<button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('admin.video_kerohanian.destroy', $data->id) . '`)"><i class="fa fa-fw fa-trash"></i></button>';
                    $button .= '</div>';

                    return $button;
                })
                ->rawColumns([
                    'aksi',
                    'status_publish',
                    'path_thumbnail',
                    'video_url'
                ])
                ->toJson();
        }
    }
}
