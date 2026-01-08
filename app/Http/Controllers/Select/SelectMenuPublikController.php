<?php

namespace App\Http\Controllers\Select;

use App\Http\Controllers\Controller;
use App\Models\MenuPublikMobile;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class SelectMenuPublikController extends Controller
{
    public function get(Request $request)
    {
        $data = MenuPublikMobile::query()
            ->select('id', 'title as text')
            ->when($request->id, function ($q) use ($request) {
                return $q->whereNotIn('id', [$request->id]);
            })
            ->when($request->kategori_layanan_id, function ($q) use ($request) {
                return $q->where('kategori_layanan_id', $request->kategori_layanan_id);
            })
            ->when($request->search, function ($q) use ($request) {
                return $q->whereRaw('LOWER(title) like ?', '%' . Str::lower($request->search) . '%');
            })
            ->where('status_publish', true)
            ->simplePaginate();

        return response()->json([
            'results' => $data->items(),
            'pagination' => [
                'more' => $data->hasMorePages()
            ]
        ], Response::HTTP_OK);
    }

    public function selected($id)
    {
        $data = MenuPublikMobile::query()
            ->select('id', 'title as text')
            ->find($id);

        if ($data) {
            return response()->json([
                'status' => true,
                'data' => $data
            ], Response::HTTP_OK);
        }
    }
}
