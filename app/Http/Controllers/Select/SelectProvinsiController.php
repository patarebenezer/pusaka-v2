<?php

namespace App\Http\Controllers\Select;

use App\Http\Controllers\Controller;
use App\Models\Provinsi;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class SelectProvinsiController extends Controller
{
    public function get(Request $request)
    {
        $data = Provinsi::query()
            ->select('id', 'nama_provinsi as text')
            ->when($request->id, function ($q) use ($request) {
                return $q->where('id', $request->id);
            })
            ->when($request->search, function ($q) use ($request) {
                return $q->whereRaw('LOWER(nama_provinsi) like ?', '%' . Str::lower($request->search) . '%');
            })
            ->simplePaginate();

        return response()->json([
            'results' => $data->items(),
            'pagination' => [
                'more' => $data->hasMorePages()
            ]
        ]);
    }

    public function selected($id)
    {
        $data = Provinsi::query()
            ->select('id', 'nama_provinsi as text')
            ->find($id);

        if ($data) {
            return response()->json([
                'status' => true,
                'data' => $data
            ], Response::HTTP_OK);
        }
    }
}
