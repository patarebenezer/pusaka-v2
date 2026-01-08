<?php

namespace App\Http\Controllers\Datatables;

use App\Http\Controllers\Controller;
use App\Models\Bantuan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class DatatableBantuanController extends Controller
{
    public function list(Request $request)
    {
        $level = auth()->user()->level;

        $data = Bantuan::query()
            ->when($level == 'satker', function ($q) {
                return $q->where('satker_id', auth()->user()->satker_id);
            })
            ->latest('updated_at');

        if ($request->ajax()) {

            return DataTables::of($data)
                ->filter(function ($query) {
                    if (request('search.value')) {
                        $query->where(function ($q) {

                            $q->whereRaw('LOWER(penyelenggara) like ?', '%' . Str::lower(request('search.value')) . '%')
                                ->orWhereRaw('LOWER(nama_bantuan) like ?', '%' . Str::lower(request('search.value')) . '%')
                                ->orWhereRaw('LOWER(target_penerima_bantuan) like ?', '%' . Str::lower(request('search.value')) . '%')
                                ->orWhereRaw('LOWER(type) like ?', '%' . Str::lower(request('search.value')) . '%')
                                ->orWhereHas('agama', function ($q) {
                                    return $q->whereRaw('LOWER(nama_agama) like ?', '%' . Str::lower(request('search.value')) . '%');
                                });
                        });
                    }
                })
                ->addIndexColumn()
                ->addColumn('checkbox', function ($row) {
                    return '<input name="selector[]" class="selector form-control" type="checkbox" value="' . $row->id . '" />';
                })
                ->editColumn('agama_id', function ($row) {
                    return $row->agama->nama_agama;
                })
                ->editColumn('tanggal_pembukaan', function ($row) {
                    return $row->tanggal_pembukaan;
                })
                ->editColumn('tanggal_penutupan', function ($row) {
                    return $row->tanggal_penutupan;
                })
                ->editColumn('url', function ($row) {
                    return ($row->registration_url) ? '<a href="' . $row->registration_url . '" target="_blank">' . $row->registration_url . '</a>' : null;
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
                    $btn .= '<a type="button" class="btn btn-icon btn-primary" href="' . route('bantuan.edit', ['id' => $row->id]) . '"><i class="fa fa-fw fa-edit"></i></a>';
                    $btn .= '<button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`' . route('bantuan.destroy', ['id' => $row->id]) . '`)"><i class="fa fa-fw fa-trash"></i></button>';
                    $btn .= '<a type="button" class="btn btn-icon btn-success" href="' . route('bantuan.show', ['id' => $row->id]) . '"><i class="fa fa-fw fa-file-text"></i> Rekap</a>';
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
