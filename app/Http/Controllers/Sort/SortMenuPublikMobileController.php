<?php

namespace App\Http\Controllers\Sort;

use App\Http\Controllers\Controller;
use App\Models\MenuPublikMobile;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SortMenuPublikMobileController extends Controller
{
    /**
     * Get resource
     *
     * @param Request $request
     * @return void
     */
    public function list(Request $request)
    {
        $data = MenuPublikMobile::query()
            ->where('parent_id', $request->parent_id)
            ->where('kategori_layanan_id', $request->integer('kategori_layanan_id'))
            ->orderBy('nomor_urutan', 'ASC')
            ->get(['id', 'title']);

        $result = '';
        foreach ($data as $value) {
            $result .= '<li class="dd-item" data-id="' . $value->id . '">';
            $result .= '<div class="dd-handle btn btn-lg btn-block bg-teal text-white">' . $value->title . '</div>';
            $result .= '</li>';
        }

        return response()->json([
            'status' => true,
            'data' => $result
        ], Response::HTTP_OK);
    }
}
