<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProfesiCollection;
use App\Models\Profesi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProfesiController extends Controller
{
    /**
     * Summary of index
     * @param \Illuminate\Http\Request $request
     * @return ProfesiCollection
     */
    public function index(Request $request)
    {
        $data = Profesi::query()
            ->when($request->query('search'), function ($q) use ($request) {
                return $q->whereRaw('LOWER(nama_profesi) like ?', '%' . Str::lower($request->query('search')) . '%');
            })
            ->paginate((int) $request->query('limit'));

        return new ProfesiCollection($data);
    }
}
