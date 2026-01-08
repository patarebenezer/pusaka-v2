<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PendidikanCollection;
use App\Models\Pendidikan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PendidikanController extends Controller
{
    /**
     * Summary of index
     * @param \Illuminate\Http\Request $request
     * @return PendidikanCollection
     */
    public function index(Request $request)
    {
        $data = Pendidikan::query()
            ->when($request->query('search'), function ($q) use ($request) {
                return $q->whereRaw('LOWER(nama_pendidikan) like ?', '%' . Str::lower($request->query('search')) . '%');
            })
            ->paginate((int) $request->query('limit'));

        return new PendidikanCollection($data);
    }
}
