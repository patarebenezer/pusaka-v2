<?php

namespace App\Http\Controllers\Api\Wilayah;

use App\Http\Controllers\Controller;
use App\Models\Provinsi;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProvinsiController extends Controller
{
    public function index(Request $request)
    {
        $data = Provinsi::query()
            ->select('id','nama_provinsi')
            ->when($request->search, function($q){
                return $q->whereRaw('LOWER(nama_provinsi) like ?', '%' . Str::lower(request('search')) . '%');
            })
            ->paginate();

        return response()->json([
            'status' => true,
            'data' => $data,
        ], Response::HTTP_OK);
    }
}
