<?php

namespace App\Http\Controllers\Api\Wilayah;

use App\Http\Controllers\Controller;
use App\Models\Kabupaten;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class KabupatenController extends Controller
{
    public function index(Request $request, int $idProvinsi)
    {
        $data = Kabupaten::query()
            ->select('id', 'provinsi_id', 'nama_kabupaten')
            ->with('provinsi:id,nama_provinsi')
            ->where('provinsi_id', $idProvinsi)
            ->when($request->search, function ($q) {
                return $q->whereRaw('LOWER(nama_kabupaten) like ?', '%' . Str::lower(request('search')) . '%');
            })
            ->paginate();

        return response()->json([
            'status' => true,
            'data' => $data,
        ], Response::HTTP_OK);
    }
}
