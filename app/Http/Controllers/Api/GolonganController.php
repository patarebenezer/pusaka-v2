<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GolonganCollection;
use App\Models\Golongan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GolonganController extends Controller
{
    /**
     * Summary of index
     * @param \Illuminate\Http\Request $request
     * @return GolonganCollection
     */
    public function index(Request $request)
    {
        $data = Golongan::query()
            ->when($request->query('search'), function ($q) use ($request) {
                return $q->whereRaw('LOWER(nama_golongan) like ?', '%' . Str::lower($request->query('search')) . '%');
            })
            ->paginate((int) $request->query('limit'));

        return new GolonganCollection($data);
    }
}
