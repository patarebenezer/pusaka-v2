<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\TempatIbadah;
use App\Repositories\KabupatenRepository;
use App\Repositories\PanduanRepository;
use App\Repositories\ProvinsiRepository;
use Galahad\TimezoneMapper\TimezoneMapper;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Traits\Redis;
use Illuminate\Support\Facades\Crypt;

class AllController extends Controller
{
    use Redis;

    private $panduan;
    private $provinsi;
    private $kabupaten;

    /**
     * Repository constructor.
     * define repository as variable
     *
     * @param PanduanRepository $panduan
     * @param ProvinsiRepository $provinsi
     * @param KabupatenRepository $kabupaten
     * @return mixed
     */
    public function __construct(
        PanduanRepository $panduan,
        ProvinsiRepository $provinsi,
        KabupatenRepository $kabupaten
    ) {
        $this->panduan = $panduan;
        $this->provinsi = $provinsi;
        $this->kabupaten = $kabupaten;
    }

    /**
     * Summary of panduan
     * @param mixed $menu
     * @param string $title
     * @return \Illuminate\Contracts\View\View
     */
    public function panduan($menu, $title): View
    {
        if ($title == "pendaftaran-haji") {

            $response = Http::withHeaders([
                'x-key' => 'RQ4!2@4VSr'
            ])
                ->get('https://haji.kemenag.go.id/haji-pintar/api/mobile/get_info_html_by_type/pendaftaran_haji_reguler');

            if ($response->status() == 200) {
                $dataPanduan = $response['data']['isi'];
            }
        } elseif ($title == "pendaftaran-umroh") {

            $response = Http::withHeaders([
                'x-key' => 'RQ4!2@4VSr'
            ])
                ->get('https://haji.kemenag.go.id/haji-pintar/api/mobile/get_info_html_by_type/pendaftaran_umrah');

            if ($response->status() == 200) {
                $dataPanduan = $response['data']['isi'];
            }
        } elseif ($title == "pendaftaran-haji-khusus") {

            $response = Http::withHeaders([
                'x-key' => 'RQ4!2@4VSr'
            ])
                ->get('https://haji.kemenag.go.id/haji-pintar/api/mobile/get_info_html_by_type/pendaftaran_haji_khusus');

            if ($response->status() == 200) {
                $dataPanduan = $response['data']['isi'];
            }
        } else {

            $dataPanduan = $this->panduan->getByTitle($title);
        }

        return view('mobile.page.all.panduan', compact("title", "menu", "dataPanduan"));
    }

    /**
     * Summary of getProvinsi
     * @return \Illuminate\Http\JsonResponse
     */
    public function getProvinsi(): JsonResponse
    {
        $data = $this->provinsi->getToSelect();
        return response()->json($data);
    }

    /**
     * Summary of getKabupaten
     * @param int $provId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getKabupaten($provId): JsonResponse
    {
        $data = $this->kabupaten->getToSelect($provId);
        return response()->json($data);
    }

    /**
     * Summary of get_provinsi_bimas
     * @return \Illuminate\Http\JsonResponse
     */
    public function get_provinsi_bimas(): JsonResponse
    {
        // Services Bimas Islam Kemenag
        $endpoint = config('services.jadwalsholat_bimasislam_api.endpoint') . 'getShalatProv?param_token=af7c667b9819378c0bddb3baede9525b';

        try {

            $response = Http::retry(5, 100)->timeout(20)->get($endpoint);

            if ($response->clientError()) {
                return $this->oops('Data tidak ditemukan');
            }

            return $response->getBody();
        } catch (\Exception $e) {
            error_log($e);
            return $this->oops('Coba beberapa saat lagi.');
        }
    }

    /**
     * Summary of get_kabko_bimas
     * @param mixed $paramProv
     * @return \Illuminate\Http\JsonResponse
     */
    public function get_kabko_bimas($paramProv): JsonResponse
    {
        // Services Bimas Islam Kemenag
        $endpoint = config('services.jadwalsholat_bimasislam_api.endpoint') . 'getShalatKabko?param_token=af7c667b9819378c0bddb3baede9525b' . '&param_prov=' . $paramProv;

        try {

            $response = Http::retry(5, 100)->timeout(20)->get($endpoint);

            if ($response->clientError()) {
                return $this->oops('Data tidak ditemukan');
            }

            return $response->getBody();
        } catch (\Exception $e) {
            error_log($e);
            return $this->oops('Coba beberapa saat lagi.');
        }
    }

    /**
     * Summary of get_buku
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Contracts\View\View
     */
    public function get_buku(Request $request): View
    {
        $title = 'Buku : Guru Madrasah Mendulang Prestasi';
        return view('mobile.page.buku_materi.buku_guru', compact('title'));
    }

    /**
     * Summary of getKeuskupan
     * @return \Illuminate\Http\JsonResponse
     */
    public function getKeuskupan(): JsonResponse
    {
        $data = TempatIbadah::query()
            ->select('keuskupan')
            ->distinct()
            ->get();

        return response()->json($data);
    }

    /**
     * Summary of getParokiByKeuskupan
     * @param int $keuskupan
     * @return \Illuminate\Http\JsonResponse
     */
    public function getParokiByKeuskupan($keuskupan): JsonResponse
    {
        $data = TempatIbadah::query()
            ->select('paroki')
            ->where('keuskupan', $keuskupan)
            ->distinct()
            ->get();

        return response()->json($data);
    }


    /**
     * Display a listing of the resource json.
     *
     * @param string $lat required
     * @param string $long required
     * @return \Illuminate\Http\JsonResponse
     */
    public function getTimeZone($lat, $long): JsonResponse
    {
        $timezoneMapper = new TimezoneMapper();

        $getTimeZone = $timezoneMapper->mapCoordinates(
            latitude: $lat,
            longitude: $long
        );

        $dataTimeZone = [
            "timeZone" => $getTimeZone
        ];

        return response()->json($dataTimeZone);
    }


    /**
     * Setting Adzan.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function setting_adzan(): View
    {
        $title = "Setting Notifikasi Adzan";

        return view('mobile.page.all.setting_adzan', compact('title'));
    }


    /**
     * Privacy Policy.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function privacy_policy(): View
    {
        $title = "Privacy Policy";
        return view('mobile.page.all.privacy_policy', compact('title'));
    }

    /**
     * Redirects to pusaka v3
     *
     * @param   string  $module
     *
     * @return  Redirect
     */
    public function redirectToPusakaV3($module)
    {
        $user = Auth::user();

        if ($user) {
            $url = '';

            $encryptId = Crypt::encryptString($user->id);

            $url = config('services.pusaka_v3.url');

            switch ($module) {
                case 'dumas':
                    $url = $url . 'dumas?sessionId=' . $encryptId;
                    break;

                case 'halal':
                    $url = $url . 'halal/nib?sessionId=' . $encryptId;
                    break;

                case 'bantuan':
                    $url = $url . 'bantuan?sessionId=' . $encryptId;
                    break;

                case 'nikah':
                    $url = $url . 'nikah?sessionId=' . $encryptId;
                    break;

                case 'buddha':
                    $url = $url . 'buddha';
                    break;

                default:
                    break;
            }
            return redirect($url);
        } else {

            if($module=='buddha'){
                $url = config('services.pusaka_v3.url') . 'buddha';
                return redirect($url);
            }

            return redirect()->route('public.login');
        }
    }
}
