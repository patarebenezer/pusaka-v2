<?php

namespace App\Http\Controllers\Datatables;

use App\Http\Controllers\Controller;
use App\Models\TempatIbadah;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class DatatableTempatIbadahController extends Controller
{
    public function list(Request $request)
    {
        $data = TempatIbadah::query()
            ->when($request->integer('provinsi_id'), function ($q) use ($request) {
                return $q->where('provinsi_id', $request->integer('provinsi_id'));
            })
            ->latest();

        if ($request->ajax()) {

            return DataTables::of($data)
                ->filter(function ($query) {
                    if (request('search.value')) {
                        $query->where(function ($q) {

                            $q->whereRaw('LOWER(nama_tempat_ibadah) like ?', '%' . Str::lower(request('search.value')) . '%')
                                ->orWhereRaw('LOWER(alamat) like ?', '%' . Str::lower(request('search.value')) . '%')
                                ->orWhereRaw('LOWER(email) like ?', '%' . Str::lower(request('search.value')) . '%')
                                ->orWhereRaw('LOWER(telepon) like ?', '%' . Str::lower(request('search.value')) . '%')
                                ->orWhereRaw('LOWER(kode_pos) like ?', '%' . Str::lower(request('search.value')) . '%')
                                ->orWhereHas('provinsi', function ($q) {
                                    return $q->whereRaw('LOWER(nama_provinsi) like ?', '%' . Str::lower(request('search.value')) . '%');
                                })
                                ->orWhereHas('kabupaten', function ($q) {
                                    return $q->whereRaw('LOWER(nama_kabupaten) like ?', '%' . Str::lower(request('search.value')) . '%');
                                });
                        });
                    }
                })
                ->addIndexColumn()
                ->editColumn('provinsi_id', function ($data) {
                    return $data->provinsi->nama_provinsi;
                })
                ->editColumn('kabupaten_id', function ($data) {
                    return $data->kabupaten->nama_kabupaten;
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
                    $button .= '<a type="button" class="btn btn-icon btn-primary" href="' . route('admin.tempat_ibadah.edit', [$data->id]) . '"><i class="fa fa-fw fa-edit"></i></a>';
                    $button .= '<button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('admin.tempat_ibadah.destroy', [$data->id]) . '`)"><i class="fa fa-fw fa-trash"></i></button>';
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
