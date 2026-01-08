<?php

namespace App\Http\Controllers\Datatables;

use App\Http\Controllers\Controller;
use App\Models\Doa;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class DatatableDoaController extends Controller
{
    public function list(Request $request)
    {
        $data = Doa::latest();

        if ($request->ajax()) {

            return DataTables::of($data)
                ->filter(function ($query) {
                    if (request('search.value')) {
                        $query->where(function ($q) {

                            $q->whereRaw('LOWER(judul) like ?', '%' . Str::lower(request('search.value')) . '%')
                                ->orWhereHas('jenis_doa', function ($q) {
                                    return $q->whereRaw('LOWER(jenis_doa) like ?', '%' . Str::lower(request('search.value')) . '%');
                                })
                                ->orWhereHas('agama', function ($q) {
                                    return $q->whereRaw('LOWER(nama_agama) like ?', '%' . Str::lower(request('search.value')) . '%');
                                });
                        });
                    }
                })
                ->addIndexColumn()
                ->editColumn('agama_id', function ($data) {
                    return $data->agama->nama_agama;
                })
                ->editColumn('jenis_doa_id', function ($data) {
                    return $data->jenis_doa->jenis_doa;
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
                    $button .= '<a type="button" class="btn btn-icon btn-primary" href="' . route('admin.doa.edit', $data->id) . '"><i class="fa fa-fw fa-edit"></i></a>';
                    $button .= '<button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('admin.doa.destroy', $data->id) . '`)"><i class="fa fa-fw fa-trash"></i></button>';
                    $button .= '</div>';

                    return $button;
                })
                ->rawColumns([
                    'status_publish',
                    'aksi',
                ])
                ->toJson();
        }
    }
}
