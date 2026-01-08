<?php

namespace App\Http\Controllers\Registered;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\t_history_pengajuan_layanan;
use Illuminate\Support\Facades\Auth;

class NikahController extends Controller
{
    private $url_simkah;
    private $token_simkah;
    private $history_pengajuan_layanan;

    public function __construct(t_history_pengajuan_layanan $history_pengajuan_layanan)
    {
        $this->url_simkah = config('services.simkah.endpoint');
        $this->token_simkah = config('services.simkah.token');
        $this->history_pengajuan_layanan = $history_pengajuan_layanan;
    }

    /**
     * [pendaftaran_nikah description]
     *
     * @return  [type]  [return description]
     */
    public function pendaftaran_nikah()
    {
        $title = 'Pendaftaran Nikah';

        $dataProvinsi = [];
        $dataTempatNikah = [];
        $dataWargaNegara = [];
        $dataStatusNikah = [];
        $dataAgama = [];
        $dataPendidikan = [];
        $dataPekerjaan = [];

        // Get Provinsi
        $getProvinsi = Http::asForm()->post($this->url_simkah . '/api/landing/parameterLookup', [
            "token" => $this->token_simkah,
            "model" => 'Provinsi'
        ]);

        if ($getProvinsi->status() == 200) {
            $dataProvinsi = json_decode($getProvinsi);
        }

        // Get Tempat Nikah
        $getTempatNikah = Http::asForm()->post($this->url_simkah . '/api/landing/parameterLookup', [
            "token" => $this->token_simkah,
            "model" => 'Parameter',
            'slug' => 'TEMPAT_NIKAH'
        ]);

        if ($getTempatNikah->status() == 200) {
            $dataTempatNikah = json_decode($getTempatNikah);
        }

        // Get Warga Negara
        $getWargaNegara = Http::asForm()->post($this->url_simkah . '/api/landing/parameterLookup', [
            "token" => $this->token_simkah,
            "model" => 'Parameter',
            'slug' => 'WARGA_NEGARA'
        ]);

        if ($getWargaNegara->status() == 200) {
            $dataWargaNegara = json_decode($getWargaNegara);
        }

        // Get Status Nikah
        $getStatusNikah = Http::asForm()->post($this->url_simkah . '/api/landing/parameterLookup', [
            "token" => $this->token_simkah,
            "model" => 'Parameter',
            'slug' => 'STATUSKAWIN'
        ]);

        if ($getStatusNikah->status() == 200) {
            $dataStatusNikah = json_decode($getStatusNikah);
        }

        // Get Agama
        $getAgama = Http::asForm()->post($this->url_simkah . '/api/landing/parameterLookup', [
            "token" => $this->token_simkah,
            "model" => 'Parameter',
            'slug' => 'AGAMA'
        ]);

        if ($getAgama->status() == 200) {
            $dataAgama = json_decode($getAgama);
        }

        // Get Pendidikan
        $getPendidikan = Http::asForm()->post($this->url_simkah . '/api/landing/parameterLookup', [
            "token" => $this->token_simkah,
            "model" => 'Parameter',
            'slug' => 'PENDIDIKAN'
        ]);

        if ($getPendidikan->status() == 200) {
            $dataPendidikan = json_decode($getPendidikan);
        }

        // Get Pekerjaan
        $getPekerjaan = Http::asForm()->post($this->url_simkah . '/api/landing/parameterLookup', [
            "token" => $this->token_simkah,
            "model" => 'Parameter',
            'slug' => 'PEKERJAAN'
        ]);

        if ($getPekerjaan->status() == 200) {
            $dataPekerjaan = json_decode($getPekerjaan);
        }

        return view('mobile.page.keagamaan.islam.pendaftaran_nikah.pendaftaran_nikah', compact(
            'title',
            'dataProvinsi',
            'dataTempatNikah',
            'dataWargaNegara',
            'dataStatusNikah',
            'dataAgama',
            'dataPendidikan',
            'dataPekerjaan',
        ));
    }

    /**
     * [getKabupaten description]
     *
     * @param   Request  $request  [$request description]
     *
     * @return  [type]             [return description]
     */
    public function getKabupaten(Request $request)
    {
        $getKabupaten = Http::asForm()->post($this->url_simkah . '/api/landing/parameterLookup', [
            "token" => $this->token_simkah,
            "model" => 'Kabupaten',
            "id" => $request->id
        ]);

        if ($getKabupaten->status() == 200) {
            $dataKabupaten = json_decode($getKabupaten);
        }

        if ($getKabupaten->status() == 200) {
            return $this->ok($dataKabupaten, 'Data Kabupaten', 200);
        } else {
            return $this->oops('Gagal Mengambil Data Kabupaten', 400);
        }
    }

    /**
     * [getKecamatan description]
     *
     * @param   Request  $request  [$request description]
     *
     * @return  [type]             [return description]
     */
    public function getKecamatan(Request $request)
    {
        $getKecamatan = Http::asForm()->post($this->url_simkah . '/api/landing/parameterLookup', [
            "token" => $this->token_simkah,
            "model" => 'Kecamatan',
            "id" => $request->id
        ]);

        if ($getKecamatan->status() == 200) {
            $dataKecamatan = json_decode($getKecamatan);
        }

        if ($getKecamatan->status() == 200) {
            return $this->ok($dataKecamatan, 'Data Kecamatan', 200);
        } else {
            return $this->oops('Gagal Mengambil Data Kecamatan', 400);
        }
    }

    /**
     * [getKelurahan description]
     *
     * @param   Request  $request  [$request description]
     *
     * @return  [type]             [return description]
     */
    public function getKelurahan(Request $request)
    {
        $getKelurahan = Http::asForm()->post($this->url_simkah . '/api/landing/parameterLookup', [
            "token" => $this->token_simkah,
            "model" => 'Kelurahan',
            "id" => $request->id
        ]);

        if ($getKelurahan->status() == 200) {
            $dataKelurahan = json_decode($getKelurahan);
        }

        if ($getKelurahan->status() == 200) {
            return $this->ok($dataKelurahan, 'Data Kelurahan', 200);
        } else {
            return $this->oops('Gagal Mengambil Data Kelurahan', 400);
        }
    }

    /**
     * [getKua description]
     *
     * @param   Request  $request  [$request description]
     *
     * @return  [type]             [return description]
     */
    public function getKua(Request $request)
    {
        $getKua = Http::asForm()->post($this->url_simkah . '/api/landing/parameterLookup', [
            "token" => $this->token_simkah,
            "model" => 'Kua',
            "id" => $request->id
        ]);

        if ($getKua->status() == 200) {
            $dataKua = json_decode($getKua);
        }

        if ($getKua->status() == 200) {
            return $this->ok($dataKua, 'Data Kua', 200);
        } else {
            return $this->oops('Gagal Mengambil Data Kua', 400);
        }
    }

    /**
     * [checkNik description]
     *
     * @param   Request  $request  [$request description]
     *
     * @return  [type]             [return description]
     */
    public function cekNik(Request $request)
    {
        $getNik = Http::asForm()->post($this->url_simkah . '/api/daftarnikah/ceknik', [
            "token" => $this->token_simkah,
            "nik" => $request->nik
        ]);

        if ($getNik->status() == 200) {
            $dataNik = json_decode($getNik);
        }

        if ($getNik->status() == 200) {
            return $this->ok($dataNik, 'Data Nik', 200);
        } else {
            return $this->oops('Gagal Mengambil Data Nik', 400);
        }
    }

    /**
     * [postPendaftaranNikah description]
     *
     * @param   Request  $request  [$request description]
     *
     * @return  [type]             [return description]
     */
    public function postPendaftaranNikah(Request $request)
    {
        if ($request->meninggal_ayah_suami) {
            if ($request->meninggal_ayah_suami == 'on') {
                $request->merge([
                    'meninggal_ayah_suami' => '1'
                ]);
            }
        } else {
            $request->merge([
                'meninggal_ayah_suami' => '0'
            ]);
        }

        if ($request->meninggal_ibu_suami) {
            if ($request->meninggal_ibu_suami == 'on') {
                $request->merge([
                    'meninggal_ibu_suami' => '1'
                ]);
            }
        } else {
            $request->merge([
                'meninggal_ibu_suami' => '0'
            ]);
        }

        if ($request->meninggal_ayah_istri) {
            if ($request->meninggal_ayah_istri == 'on') {
                $request->merge([
                    'meninggal_ayah_istri' => '1'
                ]);
            }
        } else {
            $request->merge([
                'meninggal_ayah_istri' => '0'
            ]);
        }

        if ($request->meninggal_ibu_istri) {
            if ($request->meninggal_ibu_istri == 'on') {
                $request->merge([
                    'meninggal_ibu_istri' => '1'
                ]);
            }
        } else {
            $request->merge([
                'meninggal_ibu_istri' => '0'
            ]);
        }

        if ($request->wn_suami == '1') {
            $request->merge([
                'negaraasalsuami' => 'INDONESIA'
            ]);
        }

        if ($request->wn_istri == '1') {
            $request->merge([
                'negaraasalistri' => 'INDONESIA'
            ]);
        }

        $request->merge([
            'token' => $this->token_simkah
        ]);

        $postDaftar = Http::asForm()->post($this->url_simkah . '/api/daftarnikah/daftar', $request->all());

        if ($postDaftar->status() == 200) {
            $dataDaftar = json_decode($postDaftar);

            // Tambah ke history
            $dataHistory = [
                'user_id' => Auth::user()->id,
                'no_referensi_pengajuan' => $dataDaftar->data,
                'registered_app' => 'nikah',
                'registered_at' => now()
            ];

            $this->history_pengajuan_layanan->create($dataHistory);
        }

        if ($postDaftar->status() == 200) {
            return $this->ok($dataDaftar, 'Data Daftar Nikah', 200);
        } else {
            return $this->oops('Gagal Mengambil Data Daftar Nikah', 400);
        }
    }

    /**
     * [dokumenPersyaratan description]
     *
     * @return  [type]  [return description]
     */
    public function dokumenPersyaratan()
    {
        $title = 'Dokumen Persyaratan';
        return view('mobile.page.keagamaan.islam.pendaftaran_nikah.dokumen_persyaratan', compact('title'));
    }

    /**
     * [cetakBuktiPendaftaran description]
     *
     * @param   Request  $request  [$request description]
     *
     * @return  [type]             [return description]
     */
    public function cetakBuktiPendaftaran($no_daftar)
    {
        cetak_bukti_pendaftaran_nikah('POST', [
            'no_daftar' => $no_daftar
        ], true);
    }
}
