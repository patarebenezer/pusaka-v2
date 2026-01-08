<?php

namespace App\Http\Controllers\Select;

use App\Http\Controllers\Controller;
use App\Models\Kabupaten;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class SelectKabupatenController extends Controller
{
    public function get(Request $request, int $idProvinsi)
    {
        $data = Kabupaten::query()
            ->select('id', 'nama_kabupaten as text')
            ->where('provinsi_id', $idProvinsi)
            ->when($request->search, function ($q) use ($request) {
                return $q->whereRaw('LOWER(nama_kabupaten) like ?', '%' . Str::lower($request->search) . '%');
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
        $data = Kabupaten::query()
            ->select('id', 'nama_kabupaten as text')
            ->find($id);

        if ($data) {
            return response()->json([
                'status' => true,
                'data' => $data
            ], Response::HTTP_OK);
        }
    }
}
