<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\{
    KabupatenRepository,
    KecamatanRepository,
    KelurahanRepository
};
use Illuminate\Support\Facades\Validator;

class MainController extends Controller
{
    private $kabupaten;
    private $kecamatan;
    private $kelurahan;

    public function __construct(
        KabupatenRepository $kabupaten,
        KecamatanRepository $kecamatan,
        KelurahanRepository $kelurahan
    ) {
        $this->kabupaten  = $kabupaten;
        $this->kecamatan  = $kecamatan;
        $this->kelurahan  = $kelurahan;
    }

    /**
     * Menampilkan data list kabupaten sesuai request provinsi_id.
     *
     * @return \Illuminate\Http\Response
     */
    public function list_kabupaten(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'provinsi_id' => 'required|integer|exists:m_provinsi,id'
        ]);

        if ($validator->passes()) {
            $kabupaten = $this->kabupaten->all([
                'provinsi_id' => $request->provinsi_id
            ]);

            if ($kabupaten->isEmpty()) {
                return response()->json(['error' => 'Kabupaten/Kota tidak ditemukan'], 404);
            } else {
                return response()->json($kabupaten);
            }
        } else {
            return response()->json(['error' => $validator->errors()->all()], 400);
        }
    }


    /**
     * Menampilkan data list kecamatan sesuai request kabupaten_id.
     *
     * @return \Illuminate\Http\Response
     */
    public function list_kecamatan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kabupaten_id' => 'required|integer|exists:m_kabupaten,id'
        ]);

        if ($validator->passes()) {
            $kecamatan = $this->kecamatan->all([
                'kabupaten_id' => $request->kabupaten_id
            ]);

            if ($kecamatan->isEmpty()) {
                return response()->json(['error' => 'Kecamatan Tidak Ditemukan'], 404);
            } else {
                return response()->json($kecamatan);
            }
        } else {
            return response()->json(['error' => $validator->errors()->all()], 400);
        }
    }

    /**
     * Menampilkan data list kelurahan sesuai request kecamatan_id.
     *
     * @return \Illuminate\Http\Response
     */
    public function list_kelurahan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kecamatan_id' => 'required|integer|exists:m_kecamatan,id'
        ]);

        if ($validator->passes()) {
            $kelurahan = $this->kelurahan->all([
                'kecamatan_id' => $request->kecamatan_id
            ]);

            if ($kelurahan->isEmpty()) {
                return response()->json(['error' => 'Kelurahan Tidak Ditemukan'], 404);
            } else {
                return response()->json($kelurahan);
            }
        } else {
            return response()->json(['error' => $validator->errors()->all()], 400);
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function maintenance()
    {
        return view('errors.maintenance_laporan_kerja');
    }
}
