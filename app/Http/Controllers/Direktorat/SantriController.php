<?php

namespace App\Http\Controllers\Direktorat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\{
    ProvinsiRepository,
    SiswaRepository,
    JenisLembagaRepository,
};
use DB;
class SantriController extends Controller
{
    public function __construct(
        ProvinsiRepository $provinsi,
        SiswaRepository $siswa,
        JenisLembagaRepository $jenis_lembaga
    )
    {
        $this->provinsi = $provinsi;
        $this->siswa = $siswa;
        $this->jenis_lembaga = $jenis_lembaga;
        $this->client =  new \GuzzleHttp\Client();
    }

    public function santri_index()
    {
        $data_jenis_lembaga =  $this->jenis_lembaga->all();

        foreach ($data_jenis_lembaga as $key => $value) {
            $data_kelembagaan[] = [$value['jenis_lembaga'],count($value->siswa)];
        }
    }
}
