<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PangkatCollection;
use App\Models\Pangkat;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PangkatController extends Controller
{
    /**
     * Summary of index
     * @param \Illuminate\Http\Request $request
     * @return PangkatCollection
     */
    public function index(Request $request)
    {
        $data = Pangkat::query()
            ->when($request->query('search'), function ($q) use ($request) {
                return $q->whereRaw('LOWER(nama_pangkat) like ?', '%' . Str::lower($request->query('search')) . '%');
            })
            ->paginate((int) $request->query('limit'));

        return new PangkatCollection($data);
    }
}
