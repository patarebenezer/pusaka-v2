<?php

namespace App\Http\Controllers\Select;

use App\Http\Controllers\Controller;
use App\Models\Pangkat;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Http\Response;

class SelectPangkatController extends Controller
{
    public function get(Request $request, int $idGolongan)
    {
        $data = Pangkat::query()
            ->select('id', 'nama_pangkat as text')
            ->where('golongan_id', $idGolongan)
            ->when($request->search, function ($q) use ($request) {
                return $q->whereRaw('LOWER(nama_pangkat) like ?', '%' . Str::lower($request->search) . '%');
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
        $data = Pangkat::query()
            ->select('id', 'nama_pangkat as text')
            ->find($id);

        if ($data) {
            return response()->json([
                'status' => true,
                'data' => $data
            ], Response::HTTP_OK);
        }
    }
}
