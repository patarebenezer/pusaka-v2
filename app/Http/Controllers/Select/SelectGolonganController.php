<?php

namespace App\Http\Controllers\Select;

use App\Http\Controllers\Controller;
use App\Models\Golongan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Http\Response;

class SelectGolonganController extends Controller
{
    public function get(Request $request)
    {
        $data = Golongan::query()
            ->select('id', 'nama_golongan as text')
            ->when($request->id, function ($q) use ($request) {
                return $q->where('id', $request->id);
            })
            ->when($request->search, function ($q) use ($request) {
                return $q->whereRaw('LOWER(nama_golongan) like ?', '%' . Str::lower($request->search) . '%');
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
        $data = Golongan::query()
            ->select('id', 'nama_golongan as text')
            ->find($id);

        if ($data) {
            return response()->json([
                'status' => true,
                'data' => $data
            ], Response::HTTP_OK);
        }
    }
}
