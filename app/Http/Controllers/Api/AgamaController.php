<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Agama;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AgamaController extends Controller
{
    public function index()
    {
        $data = Agama::query()
            ->select('id','nama_agama')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $data,
        ], Response::HTTP_OK);
    }
}
