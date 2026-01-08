<?php

namespace App\Http\Controllers\Datatables;

use App\Http\Controllers\Controller;
use App\Models\RekapBeasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class DatatableRekapBeasiswaController extends Controller
{
    public function list(Request $request)
    {
        $level = auth()->user()->level;

        $data = RekapBeasiswa::query()
            ->has('beasiswa')
            ->where('beasiswa_id', $request->beasiswa_id)
            ->when($level == 'satker', function ($q) {
                return $q->where('satker_id', auth()->user()->satker_id);
            })
            ->latest('updated_at');

        if ($request->ajax()) {

            return DataTables::of($data)
                ->filter(function ($query) {
                    if (request('search.value')) {
                        $query->where(function ($q) {

                            $q->whereRaw('LOWER(asal_sekolah) like ?', '%' . Str::lower(request('search.value')) . '%')
                                ->orWhereRaw('LOWER(nama) like ?', '%' . Str::lower(request('search.value')) . '%')
                                ->orWhereRaw('LOWER(alamat) like ?', '%' . Str::lower(request('search.value')) . '%')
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
                ->addColumn('checkbox', function ($row) {
                    return '<input name="selector[]" class="selector form-control" type="checkbox" value="' . $row->id . '" />';
                })
                ->editColumn('jumlah', function ($row) {
                    return $row->jumlah_format;
                })
                ->editColumn('provinsi_id', function ($row) {
                    return $row->provinsi->nama_provinsi;
                })
                ->editColumn('kabupaten_id', function ($row) {
                    return $row->kabupaten->nama_kabupaten;
                })
                ->editColumn('status', function ($row) {
                    if ($row->status_publish) {
                        return '<span class="badge badge-success mr-1 mb-1 mt-1">Published</span>';
                    } else {
                        return '<span class="badge badge-danger mr-1 mb-1 mt-1">Unpublished</span>';
                    }
                })
                ->addColumn('actions', function ($row) {

                    $btn = '<div class="btn-group btn-group-sm">';
                    $btn .= '<a type="button" class="btn btn-icon btn-primary" href="' . route('beasiswa.rekap.edit', ['id' => $row->id, 'beasiswa_id' => $row->beasiswa_id]) . '"><i class="fa fa-fw fa-edit"></i></a>';
                    $btn .= '<button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('beasiswa.rekap.destroy', ['id' => $row->id]) . '`)"><i class="fa fa-fw fa-trash"></i></button>';
                    $btn .= '</div>';

                    return $btn;
                })
                ->rawColumns([
                    'checkbox',
                    'url',
                    'status',
                    'actions'
                ])
                ->toJson();
        }
    }
}
