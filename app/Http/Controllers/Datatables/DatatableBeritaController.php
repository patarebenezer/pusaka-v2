<?php

namespace App\Http\Controllers\Datatables;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class DatatableBeritaController extends Controller
{
    public function list(Request $request)
    {
        $data = Berita::latest();

        if ($request->ajax()) {

            return DataTables::of($data)
                ->filter(function ($query) {
                    if (request('search.value')) {
                        $query->where(function ($q) {

                            $q->whereRaw('LOWER(judul) like ?', '%' . Str::lower(request('search.value')) . '%')
                                ->orWhereHas('kategori', function ($q) {
                                    return $q->whereRaw('LOWER(kategori) like ?', '%' . Str::lower(request('search.value')) . '%');
                                });
                        });
                    }
                })
                ->addIndexColumn()
                ->addColumn('nama_agama', function ($data) {
                    return $data->agama->nama_agama;
                })
                ->addColumn('kategori_berita', function ($data) {
                    return $data->kategori->kategori;
                })
                ->editColumn('path_thumbnail', function ($data) {
                    if ($data->path_thumbnail) {
                        return '<a class="badge badge-success mr-1 mb-1 mt-1" href="' . Storage::disk('public')->url($data->path_thumbnail) . '"><i class="fa fa-fw fa-eye mr-2"></i>Lihat</a>';
                    } else {
                        return '<span class="badge badge-danger mr-1 mb-1 mt-1">Tidak ada</span>';
                    }
                })
                ->editColumn('status_publish', function ($data) {
                    switch ($data->status) {
                        case 'pending':
                            $button = '<span class="badge badge-warning mr-1 mb-1 mt-1">Pending</span>';
                            break;
                        case 'publish':
                            $button = '<span class="badge badge-success mr-1 mb-1 mt-1">Published</span>';
                            break;
                        case 'unpublish':
                            $button = '<span class="badge badge-danger mr-1 mb-1 mt-1">Unpublished</span>';
                            break;
                    }
                    return $button;
                })
                ->addColumn('aksi', function ($data) {

                    $button = '<div class="btn-group btn-group-sm">';
                    $button .= '<a type="button" class="btn btn-icon btn-primary" href="' . route('admin.berita.edit', $data->id) . '" data-cy="edit"><i class="fa fa-fw fa-edit"></i></a>';
                    $button .= '<button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('admin.berita.destroy', $data->id) . '`)" data-cy="delete"><i class="fa fa-fw fa-trash"></i></button>';
                    $button .= '</div>';

                    return $button;
                })
                ->rawColumns([
                    'aksi',
                    'status_publish',
                    'path_thumbnail',
                    'path_buku'
                ])
                ->toJson();
        }
    }
}
