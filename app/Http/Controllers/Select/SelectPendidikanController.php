<?php

namespace App\Http\Controllers\Select;

use App\Http\Controllers\Controller;
use App\Models\Pendidikan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Http\Response;

class SelectPendidikanController extends Controller
{
    public function get(Request $request)
    {
        $data = Pendidikan::query()
            ->select('id', 'nama_pendidikan as text')
            ->when($request->id, function ($q) use ($request) {
                return $q->where('id', $request->id);
            })
            ->when($request->search, function ($q) use ($request) {
                return $q->whereRaw('LOWER(nama_pendidikan) like ?', '%' . Str::lower($request->search) . '%');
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
        $data = Pendidikan::query()
            ->select('id', 'nama_pendidikan as text')
            ->find($id);

        if ($data) {
            return response()->json([
                'status' => true,
                'data' => $data
            ], Response::HTTP_OK);
        }
    }
}
