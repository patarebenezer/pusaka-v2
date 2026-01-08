<?php

namespace App\Http\Controllers\Select;

use App\Http\Controllers\Controller;
use App\Models\Agama;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class SelectReligionController extends Controller
{
    /**
     * Summary of get
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function get(Request $request): JsonResponse
    {
        $data = Agama::query()
            ->select('id', 'nama_agama as text')
            ->when($request->id, function ($q) use ($request) {
                return $q->where('id', $request->id);
            })
            ->when($request->search, function ($q) use ($request) {
                return $q->whereRaw('LOWER(nama_agama) like ?', '%' . Str::lower($request->search) . '%');
            })
            ->simplePaginate();

        return response()->json([
            'results' => $data->items(),
            'pagination' => [
                'more' => $data->hasMorePages()
            ]
        ]);
    }

    /**
     * Summary of selected
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function selected($id): JsonResponse
    {
        $data = Agama::query()
            ->select('id', 'nama_agama as text')
            ->find($id);

        if ($data) {
            return response()->json([
                'status' => true,
                'data' => $data
            ], Response::HTTP_OK);
        }

        return abort(Response::HTTP_NOT_FOUND);
    }
}
