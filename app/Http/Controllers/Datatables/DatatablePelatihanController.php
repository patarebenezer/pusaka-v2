<?php

namespace App\Http\Controllers\Datatables;

use App\Http\Controllers\Controller;
use App\Models\Pelatihan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class DatatablePelatihanController extends Controller
{
    public function list(Request $request)
    {
        $data = Pelatihan::query()
            ->when(auth()->user()->level == 'satker', function ($q) {
                return $q->where(function ($q) {
                    return $q->where('satker_id', auth()->user()->satker_id)->orWhereNull('satker_id');
                });
            })
            ->latest('updated_at');

        if ($request->ajax()) {

            return DataTables::of($data)
                ->filter(function ($query) {
                    if (request('search.value')) {
                        $query->where(function ($q) {

                            $q->whereRaw('LOWER(penyelenggara) like ?', '%' . Str::lower(request('search.value')) . '%')
                                ->orWhereRaw('LOWER(nama_pelatihan) like ?', '%' . Str::lower(request('search.value')) . '%')
                                ->orWhereRaw('LOWER(jenis) like ?', '%' . Str::lower(request('search.value')) . '%')
                                ->orWhereRaw('LOWER(target) like ?', '%' . Str::lower(request('search.value')) . '%');
                        });
                    }
                })
                ->addIndexColumn()
                ->addColumn('checkbox', function ($row) {
                    return '<input name="selector[]" class="selector form-control" type="checkbox" value="' . $row->id . '" />';
                })
                ->editColumn('tanggal_mulai_daftar', function ($row) {
                    return $row->tanggal_mulai_daftar->isoFormat('LLLL');
                })
                ->editColumn('tanggal_akhir_daftar', function ($row) {
                    return $row->tanggal_akhir_daftar->isoFormat('LLLL');
                })
                ->editColumn('url', function ($row) {
                    return ($row->registration_url) ? '<a href="' . $row->registration_url . '" target="_blank">' . $row->registration_url . '</a>' : null;
                })
                ->editColumn('status', function ($row) {
                    if ($row->is_publish) {
                        return '<span class="badge badge-success mr-1 mb-1 mt-1">Published</span>';
                    } else {
                        return '<span class="badge badge-danger mr-1 mb-1 mt-1">Unpublished</span>';
                    }
                })
                ->addColumn('actions', function ($data) {
                    $button = '<div class="btn-group btn-group-sm">';
                    if (auth()->user()->level == 'satker') {
                        $button .= '<a type="button" class="btn btn-icon btn-primary" href="' . route('pelatihan.edit', $data->id) . '"><i class="fa fa-fw fa-edit"></i></a>';
                    } else {
                        $button .= '<span class="badge badge-warning">tidak ada</span>';
                    }
                    $button .= '</div>';

                    return $button;
                })
                ->rawColumns([
                    'checkbox',
                    'url',
                    'status',
                    'actions',
                ])
                ->toJson();
        }
    }
}
