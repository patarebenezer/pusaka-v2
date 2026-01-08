<?php

namespace App\Http\Controllers\Select;

use App\Http\Controllers\Controller;
use App\Models\KategoriLayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SelectKategoriLayananController extends Controller
{
    public function get(Request $request)
    {
        $data = KategoriLayanan::query()
            ->select('id', 'name as text')
            ->where('is_publish', true)
            ->when($request->search, function ($q) use ($request) {
                return $q->whereRaw('LOWER(name) like ?', '%' . Str::lower($request->search) . '%');
            })
            ->simplePaginate();

        return response()->json([
            'results' => $data->items(),
            'pagination' => [
                'more' => $data->hasMorePages()
            ]
        ]);
    }
}
