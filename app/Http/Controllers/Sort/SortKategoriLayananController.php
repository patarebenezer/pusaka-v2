<?php

namespace App\Http\Controllers\Sort;

use App\Http\Controllers\Controller;
use App\Models\KategoriLayanan;
use Illuminate\Http\Response;

class SortKategoriLayananController extends Controller
{
    /**
     * Get resource
     *
     * @return void
     */
    public function list()
    {
        $data = KategoriLayanan::query()
            ->orderBy('sequence', 'ASC')
            ->get(['id', 'name']);

        $result = '';
        foreach ($data as $value) {
            $result .= '<li class="dd-item" data-id="' . $value->id . '">';
            $result .= '<div class="dd-handle btn btn-lg btn-block bg-teal text-white">' . $value->name . '</div>';
            $result .= '</li>';
        }

        return response()->json([
            'status' => true,
            'data' => $result
        ], Response::HTTP_OK);
    }
}
