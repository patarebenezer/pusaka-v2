<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Agama;
use App\Models\Bantuan;
use App\Models\Beasiswa;
use App\Models\JenisOrmas;
use App\Models\KategoriLayanan;
use App\Models\LembagaBuddha;
use App\Models\LembagaHindu;
use App\Models\MenuPublikMobile;
use App\Models\Ormas;
use App\Models\PenyuluhKhonghucu;
use App\Models\RekapBantuan;
use App\Models\RekapBeasiswa;
use App\Models\TempatIbadah;
use App\Models\TokohAgama;
use App\Models\VideoKerohanian;
use App\Models\YayasanKhonghucu;
use App\Repositories\AgamaRepository;
use App\Repositories\BannerRepository;
use App\Repositories\BantuanRepository;
use App\Repositories\BeritaRepository;
use App\Repositories\DoaRepository;
use App\Repositories\JenisDoaRepository;
use App\Repositories\KabupatenRepository;
use App\Repositories\KalenderAgamaRepository;
use App\Repositories\LembagaBuddhaRepository;
use App\Repositories\LembagaHinduRepository;
use App\Repositories\LembagaPendidikanRepository;
use App\Repositories\MasjidRepository;
use App\Repositories\MateriKeagamaanRepository;
use App\Repositories\OrmasRepository;
use App\Repositories\PemberianRohaniawanRepository;
use App\Repositories\PenyuluhKhonghucuRepository;
use App\Repositories\ProvinsiRepository;
use App\Repositories\RekapBantuanRepository;
use App\Repositories\RekapBeasiswaRepository;
use App\Repositories\SinodeRepository;
use App\Repositories\TempatIbadahRepository;
use App\Repositories\TokohAgamaRepository;
use App\Repositories\VideoKerohanianRepository;
use App\Repositories\YayasanKhonghucuRepository;
use App\Traits\Redis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class KeagamaanController extends Controller
{
    use Redis;

    private $kemenag_url;
    private $provinsi;
    private $tempatIbadah;
    private $jenisDoa;
    private $doa;
    private $tokohAgama;
    private $materiKeagamaan;
    private $ormas;
    private $videoKerohanian;
    private $sinode;
    private $lembagaPendidikan;
    private $pemberianRohaniawan;
    private $lembagaBuddha;
    private $masjid;
    private $berita;
    private $lembagaHindu;
    private $yayasanKhonghucu;
    private $penyuluhKhonghucu;
    private $kalenderAgama;
    private $bantuan;
    private $rekapBantuan;
    private $rekapBeasiswa;
    private $banner;
    private $agama;
    private $kabupaten;

    /**
     * Repository constructor.
     * define repository as variable
     *
     * @param ProvinsiRepository $provinsi
     * @param TempatIbadahRepository $tempatIbadah
     * @param JenisDoaRepository $jenisDoa
     * @param DoaRepository $doa
     * @param MateriKeagamaanRepository $materiKeagamaan
     * @param OrmasRepository $ormas
     * @param VideoKerohanianRepository $videoKerohanian
     * @param SinodeRepository $sinode
     * @param LembagaPendidikanRepository $lembagaPendidikan
     * @param PemberianRohaniawanRepository $pemberianRohaniawan
     * @param LembagaBuddhaRepository $lembagaBuddha
     * @param MasjidRepository $masjid
     * @param BeritaRepository $berita
     * @param LembagaHinduRepository $lembagaHindu
     * @param YayasanKhonghucuRepository $yayasanKhonghucu
     * @param PenyuluhKhonghucuRepository $penyuluhKhonghucu
     * @param KalenderAgamaRepository $kalenderAgama
     * @param BantuanRepository $bantuan
     * @param RekapBantuanRepository $rekapBantuan
     * @param RekapBeasiswaRepository $rekapBeasiswa
     * @param BannerRepository $banner
     * @param AgamaRepository $agama
     * @param KabupatenRepository $kabupaten
     * @return mixed
     */
    public function __construct(
        ProvinsiRepository $provinsi,
        TempatIbadahRepository $tempatIbadah,
        JenisDoaRepository $jenisDoa,
        DoaRepository $doa,
        TokohAgamaRepository $tokohAgama,
        MateriKeagamaanRepository $materiKeagamaan,
        OrmasRepository $ormas,
        VideoKerohanianRepository $videoKerohanian,
        SinodeRepository $sinode,
        LembagaPendidikanRepository $lembagaPendidikan,
        PemberianRohaniawanRepository $pemberianRohaniawan,
        LembagaBuddhaRepository $lembagaBuddha,
        MasjidRepository $masjid,
        BeritaRepository $berita,
        LembagaHinduRepository $lembagaHindu,
        YayasanKhonghucuRepository $yayasanKhonghucu,
        PenyuluhKhonghucuRepository $penyuluhKhonghucu,
        KalenderAgamaRepository $kalenderAgama,
        BantuanRepository $bantuan,
        RekapBantuanRepository $rekapBantuan,
        RekapBeasiswaRepository $rekapBeasiswa,
        BannerRepository $banner,
        AgamaRepository $agama,
        KabupatenRepository $kabupaten
    ) {
        $this->provinsi = $provinsi;
        $this->tempatIbadah = $tempatIbadah;
        $this->jenisDoa = $jenisDoa;
        $this->doa = $doa;
        $this->tokohAgama = $tokohAgama;
        $this->materiKeagamaan = $materiKeagamaan;
        $this->ormas = $ormas;
        $this->videoKerohanian = $videoKerohanian;
        $this->sinode = $sinode;
        $this->lembagaPendidikan = $lembagaPendidikan;
        $this->pemberianRohaniawan = $pemberianRohaniawan;
        $this->lembagaBuddha = $lembagaBuddha;
        $this->masjid = $masjid;
        $this->berita = $berita;
        $this->lembagaHindu = $lembagaHindu;
        $this->yayasanKhonghucu = $yayasanKhonghucu;
        $this->penyuluhKhonghucu = $penyuluhKhonghucu;
        $this->kalenderAgama = $kalenderAgama;
        $this->banner = $banner;
        $this->agama = $agama;
        $this->bantuan = $bantuan;
        $this->rekapBantuan = $rekapBantuan;
        $this->rekapBeasiswa = $rekapBeasiswa;
        $this->kemenag_url = config('services.kemenag.news.endpoint');
        $this->kabupaten = $kabupaten;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $title = "home_keagamaan";

        $banner = Cache::remember('users', 30, function () {
            return $this->banner->isPublish();
        });

        $kategoriLayanan = KategoriLayanan::query()
            ->where('is_publish', true)
            ->orderBy('sequence', 'ASC')
            ->get();

        return view('mobile.page.keagamaan.home', compact('title', 'banner', 'kategoriLayanan'));
    }

    public function getBerita()
    {

        if ($this->checkCache('get_berita')) {
            $berita = $this->getCache('get_berita');
        } else {
            $endpoint = $this->kemenag_url . '/news?limit=2';
            $response = Http::retry(5, 100)->timeout(20)->get($endpoint);
            $berita = json_decode($response);

            $this->cache('get_berita', $berita, 300);
        }
        return response()->json($berita);
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function agama_islam()
    {
        $title = "Islam";
        // $endpoint = "https://rudabi.kemenag.dev/api/data-berita?offset=0&limit=5";

        // $response = Http::retry(5, 100)->timeout(20)->get($endpoint);

        // $statusCode = $response->getStatusCode();

        return view('mobile.page.keagamaan.islam', compact('title'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function agama_kristen()
    {
        $title = "Kristen";
        return view('mobile.page.keagamaan.kristen', compact('title'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function agama_katolik()
    {
        $title = "Katolik";
        return view('mobile.page.keagamaan.katolik', compact('title'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function agama_hindu()
    {
        $title = "Hindu";
        return view('mobile.page.keagamaan.hindu', compact('title'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function agama_buddha()
    {
        $title = "Buddha";
        return view('mobile.page.keagamaan.buddha', compact('title'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function agama_khonghucu()
    {
        $title = "Khonghucu";
        return view('mobile.page.keagamaan.khonghucu', compact('title'));
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function jadwal_sholat()
    {
        $title = "Jadwal Sholat";
        return view('mobile.page.keagamaan.islam.jadwalsholat', compact('title'));
    }

    /**
     * Return a resource data from jadwalsholat.idn services.
     *
     * @param Request $request
     * @return Response
     */
    public function jadwal_sholat_by_location(Request $request)
    {

        // Services jadwalsholat
        // $endpoint = config('services.jadwalsholat_bylocation_api.endpoint').'?tahun='.date('Y').'&bulan='.date('m').'&tanggal='.date('d').'&lat='.$request->lat.'&long='.$request->long;
        $endpoint = config('services.jadwalsholat_bimasislam_api.endpoint') . 'getShalatJadwal';

        $dataKota = $this->kabupaten->terdekat($request);

        try {

            $response = Http::asForm()->post($endpoint, [
                'param_prov' => $dataKota->provKode,
                'param_kabko' => $dataKota->kabkoKode,
                'param_thn' =>  date('Y'),
                'param_bln' => date('m'),
                'param_token' => 'af7c667b9819378c0bddb3baede9525b'
            ]);

            if ($response->clientError()) {
                return $this->oops('Data tidak ditemukan');
            }

            $statusCode = $response->getStatusCode();
            $data    = json_decode($response->getBody());

            $html = '';


            // $html.='<ul class="billing-information-lists alert-default" >
            //     <li class="billing-information-list">
            //         <span>Imsak</span>
            //         <span>'.$data->data[0]->jadwal->Imsak.'</span>
            //     </li>
            //     <li class="billing-information-list">
            //         <span>Subuh</span>
            //         <span>'.$data->data[0]->jadwal->Subuh.'</span>
            //     </li>
            //     <li class="billing-information-list">
            //         <span>Terbit</span>
            //         <span>'.$data->data[0]->jadwal->Terbit.'</span>
            //     </li>
            //     <li class="billing-information-list">
            //         <span>Dzuhur</span>
            //         <span>'.$data->data[0]->jadwal->Duhur.'</span>
            //     </li>
            //     <li class="billing-information-list">
            //         <span>Ashar</span>
            //         <span>'.$data->data[0]->jadwal->Ashar.'</span>
            //     </li>
            //     <li class="billing-information-list">
            //         <span>Maghrib</span>
            //         <span>'.$data->data[0]->jadwal->Maghrib.'</span>
            //     </li>
            //     <li class="billing-information-list">
            //         <span>Isya</span>
            //         <span>'.$data->data[0]->jadwal->Isya.'</span>
            //     </li>
            // </ul>';

            return $data;
        } catch (Exception $e) {
            return $this->oops('Coba beberapa saat lagi.');
        }
    }



    /**
     * Return a resource data from jadwalsholat.idn services.
     *
     * @param Request $request
     * @return Response
     */
    public function jadwal_sholat_by_location_raw(Request $request)
    {

        // Services jadwalsholat
        // $endpoint = config('services.jadwalsholat_bylocation_api.endpoint').'?tahun='.date('Y').'&bulan='.date('m').'&tanggal='.date('d').'&lat='.$request->lat.'&long='.$request->long;
        $endpoint = config('services.jadwalsholat_bimasislam_api.endpoint') . 'getShalatJadwal';

        $dataKota = $this->kabupaten->terdekat($request);

        try {

            $response = Http::asForm()->post($endpoint, [
                'param_prov' => $dataKota->provKode,
                'param_kabko' => $dataKota->kabkoKode,
                'param_thn' =>  date('Y'),
                'param_bln' => date('m'),
                'param_token' => 'af7c667b9819378c0bddb3baede9525b'
            ]);

            if ($response->clientError()) {
                return $this->oops('Data tidak ditemukan');
            }

            $statusCode = $response->getStatusCode();
            $data = json_decode($response->getBody());

            return $data;
        } catch (Exception $e) {
            return $this->oops('Coba beberapa saat lagi.');
        }
    }


    /**
     * Return a resource data from Bimas Islam services.
     *
     * @param Request $request
     * @return Response
     */
    public function jadwal_sholat_bimas(Request $request)
    {

        // Services jadwalsholat Bimas Islam
        $endpoint = config('services.jadwalsholat_bimasislam_api.endpoint') . 'getShalatJadwal';

        try {

            $response = Http::asForm()->post($endpoint, [
                'param_prov' => $request->param_prov,
                'param_kabko' => $request->param_kabko,
                'param_thn' => $request->param_thn,
                'param_bln' => $request->param_bln,
                'param_token' => 'af7c667b9819378c0bddb3baede9525b'
            ]);

            if ($response->clientError()) {
                return $this->oops('Data tidak ditemukan');
            }

            $statusCode = $response->getStatusCode();
            $data = json_decode($response->getBody(), True);

            $html = '';

            $html .= '<div class="cart-items-wrapper"><ul class="cart-item-list">';

            foreach ($data['data'] as $key => $value) {

                $html .= '<div style="margin-top:10px;" class="alert-default"> <li class="single-cart-item" style="padding:0px;background:#f2f2f2;">
                    <div>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7 11H9V13H7V11ZM7 15H9V17H7V15ZM11 11H13V13H11V11ZM11 15H13V17H11V15ZM15 11H17V13H15V11ZM15 15H17V17H15V15Z" fill="#EB5757"/>
                            <path d="M5 22H19C20.103 22 21 21.103 21 20V6C21 4.897 20.103 4 19 4H17V2H15V4H9V2H7V4H5C3.897 4 3 4.897 3 6V20C3 21.103 3.897 22 5 22ZM19 8L19.001 20H5V8H19Z" fill="#EB5757"/>
                        </svg>
                    </div>
                    <div class="content">
                        <div class="details" >
                            <div class="left" style="margin-left:10px;">
                                <span class="brand">' . $value['tanggal'] . '</span>
                            </div>
                        </div>
                    </div>
                </li></div>';

                $html .= '<li class="single-cart-item" ><ul class="billing-information-lists alert-default" >
                    <li class="billing-information-list">
                        <span>Imsak</span>
                        <span>' . $value['imsak'] . '</span>
                    </li>
                    <li class="billing-information-list">
                        <span>Subuh</span>
                        <span>' . $value['subuh'] . '</span>
                    </li>
                    <li class="billing-information-list">
                        <span>Terbit</span>
                        <span>' . $value['terbit'] . '</span>
                    </li>
                    <li class="billing-information-list">
                        <span>Dzuhur</span>
                        <span>' . $value['dzuhur'] . '</span>
                    </li>
                    <li class="billing-information-list">
                        <span>Ashar</span>
                        <span>' . $value['ashar'] . '</span>
                    </li>
                    <li class="billing-information-list">
                        <span>Maghrib</span>
                        <span>' . $value['maghrib'] . '</span>
                    </li>
                    <li class="billing-information-list">
                        <span>Isya</span>
                        <span>' . $value['isya'] . '</span>
                    </li>
                </ul></li>';
            }


            $html .= '</ul></div>';

            return $html;
        } catch (Exception $e) {

            return $this->oops('Coba beberapa saat lagi.');
        }
    }


    /**
     * Display a listing of the resource.
     * @param string $agama in Url object 'agama'is required
     * @return \Illuminate\Http\Response
     */
    public function tempat_ibadah(string $agama)
    {

        $title = "Tempat Ibadah";
        $prov = $this->provinsi->getToSelect();
        $tempatIbadah = "";
        $keuskupan  = "";
        if ($agama == "islam") {
            $tempatIbadah = "Masjid";
        } else if ($agama == "kristen") {
            $tempatIbadah = "Gereja";
        } elseif ($agama == "katolik") {

            $keuskupan = TempatIbadah::select('keuskupan')->distinct()->get();

            $tempatIbadah = "Gereja";
        } else if ($agama == "hindu") {
            $tempatIbadah = "Pura";
        } else if ($agama == "buddha") {
            $tempatIbadah = "Vihara";
        } else if ($agama == "khonghucu") {
            $tempatIbadah = "Kelenteng";
        }

        return view('mobile.page.keagamaan.all.tempat_ibadah', compact('title', 'tempatIbadah', 'agama', 'prov', 'keuskupan'));
    }


    /**
     * Return a responses data for pagination scroll
     *
     * @param Request $request ,
     * @param $agama in Url object 'agama'is required
     * @return \Illuminate\Http\Response
     */
    public function data_tempat_ibadah(Request $request, string $agama)
    {
        $tempatIbadah = TempatIbadah::select('m_tempat_ibadah.*', 'm_provinsi.nama_provinsi', 'm_agama.nama_agama')
            ->join('m_agama', 'm_agama.id', '=', 'm_tempat_ibadah.agama_id')
            ->join('m_provinsi', 'm_provinsi.id', '=', 'm_tempat_ibadah.provinsi_id')
            ->where('m_agama.nama_agama', $agama)
            ->when($request->has('search'), function ($query) use ($request) {
                $query->where('m_tempat_ibadah.nama_tempat_ibadah', 'like', '%' . $request->search . '%');
            })
            ->when($request->has('provinsi_id'), function ($query) use ($request) {
                $query->where('m_tempat_ibadah.provinsi_id', $request->provinsi_id);
            })
            ->when($request->has('kabupaten_id'), function ($query) use ($request) {
                $query->where('m_tempat_ibadah.kabupaten_id', $request->kabupaten_id);
            })
            ->when($request->has('keuskupan'), function ($query) use ($request) {
                $query->where('m_tempat_ibadah.keuskupan', 'like', '%' . $request->keuskupan . '%');
            })
            ->when($request->has('paroki'), function ($query) use ($request) {
                $query->where('m_tempat_ibadah.paroki', 'like', '%' . $request->paroki . '%');
            })
            ->paginate(10);


        $html = '';

        if (count($tempatIbadah) == 0) {
            return $html;
        }

        $html .= '<div class="cart-items-wrapper" style="margin-top:20px;"><ul class="cart-item-list">';

        $img = "";

        switch ($agama) {
            case 'kristen':
                $img = "img_gereja_kristen.svg";
                break;
            case 'katolik':
                $img = "img_gereja_katolik.svg";
                break;
            case 'hindu':
                $img = "img_pura.svg";
                break;
            case 'buddha':
                $img = "img_vihara.svg";
                break;
            case 'khonghucu':
                $img = "img_klenteng.svg";
                break;
        }

        foreach ($tempatIbadah as $k) {
            $html .= ' <li class="single-cart-item shadow-sm" onclick="location.href=' . route('public.agama.detail_tempat_ibadah', ['id' => $k->id, 'agama' => $agama]) . '">
                    <div class="image">
                        <img width="90" height="90" src="' . asset('mobile') . '/assets/images/' . $img . '" alt="image">
                    </div>
                    <div class="content">
                        <a href="' . route('public.agama.detail_tempat_ibadah', ['id' => $k->id, 'agama' => $agama]) . '" class="title fw-bold">' . $k->nama_tempat_ibadah . '</a>
                        <div class="details mt-2">
                            <div class="left">
                                <span class="brand"><i class="fas fa-map-marker-alt mr-2 text-danger"></i>' . $k->alamat . '</span>
                            </div>
                        </div>
                    </div>
                </li>';
        }

        $html .= '</ul></div>';
        return $html;
    }


    /**
     * Return a responses data for pagination scroll
     *
     *  @param  Request $request
     * @return \Illuminate\Http\Response
     */
    public function data_masjid(Request $request, string $agama)
    {

        $masjid = $this->masjid->publicAll($request);

        $html = '';

        if (count($masjid) == 0) {
            return $html;
        }

        $html .= '<div class="cart-items-wrapper" style="margin-top:20px;"><ul class="cart-item-list">';

        foreach ($masjid as $k) {
            $html .= ' <li class="single-cart-item shadow-sm" onclick="location.href=' . route('public.agama.detail_tempat_ibadah', ['id' => $k->id, 'agama' => $agama]) . '">
                    <div class="image">
                        <img width="90" height="90" src="' . asset('mobile') . '/assets/images/img_masjid.svg" alt="image">
                    </div>
                    <div class="content">
                        <a href="' . route('public.agama.detail_tempat_ibadah', ['id' => $k->id, 'agama' => $agama]) . '" class="title fw-bold">' . $k->nama_masjid . '</a>
                        <div class="details mt-2">
                            <div class="left">
                                <span class="brand"><i class="fas fa-map-marker-alt mr-2 text-danger"></i>' . $k->alamat . '</span>
                            </div>
                        </div>
                    </div>
                </li>';
        }

        $html .= '</ul></div>';
        return $html;
    }



    /**
     * Display a listing of the resource.
     *
     * @param $agama required
     * @param $id required
     * @return \Illuminate\Http\Response
     */
    public function detail_tempat_ibadah(string $agama, int $id)
    {
        $title = "Detail Tempat Ibadah";

        if ($agama != 'islam') {
            $tempatIbadah = $this->tempatIbadah->getById($id);
        } else {
            $tempatIbadah = $this->masjid->getById($id);
        }

        $img = "";

        switch ($agama) {
            case 'islam':
                $img = "img_masjid.svg";
                break;
            case 'kristen':
                $img = "img_gereja_kristen.svg";
                break;
            case 'katolik':
                $img = "img_gereja_katolik.svg";
                break;
            case 'hindu':
                $img = "img_pura.svg";
                break;
            case 'buddha':
                $img = "img_vihara.svg";
                break;
            case 'khonghucu':
                $img = "img_klenteng.svg";
                break;
        }

        return view('mobile.page.keagamaan.all.detail_tempat_ibadah', compact('title', 'tempatIbadah', 'img', 'agama'));
    }


    /**
     * Display a listing of the resource.
     *
     * @param $agama in Url object 'agama'is required
     * @return \Illuminate\Http\Response
     */
    public function pilihan_doa($agama)
    {
        $title = "Pilihan Doa";
        return view('mobile.page.keagamaan.all.pilihan_doa', compact('title', 'agama'));
    }



    /**
     * Return a responses data for pagination scroll
     *
     * @param Request $request ,
     * @param $agama in Url object 'agama'is required
     * @return \Illuminate\Http\Response
     */
    public function data_jenis_doa(Request $request, string $agama)
    {

        $html = '';

        $response = Http::withToken('TZbJfLLHN6ZOIAd0QRbY8zvQoREdlE07jnEIDMtD')->get('https://kontenpusaka.kemenag.go.id/api/doa/categories?group=' . strtolower($agama) . '&page=' . $request->page . '&limit=10');

        if ($response->getStatusCode() == 200) {

            $data = json_decode($response->getBody());

            if (sizeof($data->data) > 0) {
                $html .= '<div class="cart-items-wrapper"><ul class="cart-item-list">';
                $no = 1;
                foreach ($data->data as $k) {
                    $html .= ' <li class="kitab-list-item" onclick="location.href=' . route('public.agama.list_pilihan_doa', ['idJenisDoa' => urlencode($k->id), 'agama' => $agama]) . '?label=' . urlencode($k->name) . '">
                                    <div class="number" style="background-image:url(' . asset('mobile') . '/assets/images/icons/ic_star.svg);background-size: cover;  background-repeat: no-repeat;background-color:#42CAB4;margin-right:10px;">
                                        ' . $k->order . '
                                    </div>
                                    <div class="content">
                                        <div class="details">
                                            <div>
                                                <a href="' . route('public.agama.list_pilihan_doa', ['idJenisDoa' => $k->id, 'agama' => $agama]) . '?label=' . urlencode($k->name) . '">' . $k->name . '</a>
                                            </div>
                                        </div>
                                    </div>
                                </li>';
                }

                $html .= '</ul></div>';
            }
        }

        return $html;
    }



    /**
     * Display a listing of the resource.
     *
     * @param $agama in Url object 'agama'is required
     * @param $idJenisDoa in Url object 'idJenisDoa'is required
     * @return \Illuminate\Http\Response
     */
    public function list_pilihan_doa(string $agama, string $idJenisDoa, Request $request)
    {
        $title = "List Pilihan Doa";
        return view('mobile.page.keagamaan.all.list_pilihan_doa', compact('title', 'agama', 'idJenisDoa', 'request'));
    }


    /**
     * Return a responses data for pagination scroll
     *
     * @param Request $request ,
     * @param $agama in Url object 'agama'is required
     * @return \Illuminate\Http\Response
     */
    public function data_pilihan_doa(Request $request, string $agama)
    {

        $html = '';

        $response = Http::withToken('TZbJfLLHN6ZOIAd0QRbY8zvQoREdlE07jnEIDMtD')->get('https://kontenpusaka.kemenag.go.id/api/doa/sub-categories/' . $request->idJenisDoa . '?page=' . $request->page . '&limit=5');

        if ($response->getStatusCode() == 200) {

            $data = json_decode($response->getBody());

            if (sizeof($data->data) > 0) {
                $html .= '<div class="cart-items-wrapper"><ul class="cart-item-list">';
                $no = 1;
                foreach ($data->data as $k) {

                    $html .= ' <li class="pilihan-doa"  onclick="location.href=' . route('public.agama.detail_pilihan_doa', ['id' => $k->id, 'agama' => $agama]) . '?label=' . urlencode($k->name) . '">
                                <div class="number" style="color:#42CAB4;">
                                ' . $k->order . '
                                </div>
                                <div class="content">
                                    <div class="details">
                                        <div>
                                            <a href="' . route('public.agama.detail_pilihan_doa', ['id' => $k->id, 'agama' => $agama]) . '?label=' . urlencode($k->name) . '"> ' . $k->name . '</a>
                                        </div>
                                        <div>
                                            <a href="' . route('public.agama.detail_pilihan_doa', ['id' => $k->id, 'agama' => $agama]) . '?label=' . urlencode($k->name) . '" style="padding-top: 20px;">
                                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M9 0.75C4.44375 0.75 0.75 4.44375 0.75 9C0.75 13.5562 4.44375 17.25 9 17.25C13.5562 17.25 17.25 13.5562 17.25 9C17.25 4.44375 13.5562 0.75 9 0.75ZM7.34475 6.53025C7.20813 6.3888 7.13254 6.19935 7.13424 6.0027C7.13595 5.80605 7.21483 5.61794 7.35389 5.47889C7.49294 5.33983 7.68105 5.26095 7.8777 5.25924C8.07435 5.25754 8.2638 5.33313 8.40525 5.46975L11.4052 8.46975C11.5459 8.6104 11.6248 8.80113 11.6248 9C11.6248 9.19887 11.5459 9.3896 11.4052 9.53025L8.40525 12.5303C8.2638 12.6669 8.07435 12.7425 7.8777 12.7408C7.68105 12.739 7.49294 12.6602 7.35389 12.5211C7.21483 12.3821 7.13595 12.1939 7.13424 11.9973C7.13254 11.8007 7.20813 11.6112 7.34475 11.4698L9.8145 9L7.34475 6.53025Z" fill="#6370E7"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </li>';
                }

                $html .= '</ul></div>';
            }
        }

        return $html;
    }


    /**
     * Display a listing of the resource.
     *
     * @param $agama in Url object 'agama'is required
     * @param $id in Url object 'id'is required
     * @return \Illuminate\Http\Response
     */
    public function detail_pilihan_doa(string $agama, string $id, Request $request)
    {
        $title = "List Pilihan Doa";
        $response2 = Http::withToken('TZbJfLLHN6ZOIAd0QRbY8zvQoREdlE07jnEIDMtD')->get('https://kontenpusaka.kemenag.go.id/api/doa/contents/' . $id);
        $dataDoa = json_decode($response2->getBody())->data[0];
        $deskripsiDoa = json_decode($response2->getBody())->description;

        return view('mobile.page.keagamaan.all.detail_pilihan_doa', compact('title', 'agama', 'dataDoa', 'request', 'deskripsiDoa'));
    }


    /**
     * Display a listing of the resource.
     *
     * @param $agama in Url object 'agama'is required
     * @return \Illuminate\Http\Response
     */
    public function tokoh_agama(string $agama)
    {
        $title = "Tokoh Agama";
        $prov = $this->provinsi->getToSelect();
        return view('mobile.page.keagamaan.all.tokoh_agama', compact('title', 'agama', 'prov'));
    }


    /**
     * Return a responses data for pagination scroll
     *
     * @param Request $request
     * @param $agama in Url object 'agama'is required
     * @return \Illuminate\Http\Response
     */
    public function data_tokoh_agama(Request $request, string $agama)
    {
        $parsedUrl = parse_url(config('services.ustadzkita.endpoint'));
        $baseUrlUstadKita = $parsedUrl['scheme'] . '://' . $parsedUrl['host'] . '/';
        $html = '';

        if ($agama != 'islam') {

            $tokohAgama = TokohAgama::select('m_tokoh_agama.*', 'm_provinsi.nama_provinsi', 'm_agama.nama_agama')
                ->join('m_agama', 'm_agama.id', '=', 'm_tokoh_agama.agama_id')
                ->join('m_provinsi', 'm_provinsi.id', '=', 'm_tokoh_agama.provinsi_id')
                ->where('m_agama.nama_agama', $agama)
                ->when($request->has('search'), function ($query) use ($request) {
                    $query->where('m_tokoh_agama.nama', 'like', '%' . $request->search . '%');
                })
                ->when($request->has('provinsi_id'), function ($query) use ($request) {
                    $query->where('m_tokoh_agama.provinsi_id', $request->provinsi_id);
                })
                ->paginate(10);


            if (count($tokohAgama) == 0) {
                return $html;
            }

            $html .= '<div class="cart-items-wrapper"><ul class="cart-item-list">';

            foreach ($tokohAgama as $k) {

                if ($k->image == null || $k->image == '') {
                    $image = asset('mobile') . '/assets/images/img_tokoh_agama.svg';
                } else {
                    $image = $k->image;
                }

                $html .= ' <li class="single-cart-item" onclick="location.href=' . route('public.agama.detail_tokoh_agama', ['id' => $k->id, 'agama' => $agama]) . '">
                        <div class="image">
                            <img width="90" height="90" src="' . $image . '" alt="image">
                        </div>
                        <div class="content">
                            <a href="' . route('public.agama.detail_tokoh_agama', ['id' => $k->id, 'agama' => $agama]) . '" class="title">' . $k->nama . '</a>
                            <div class="details">
                                <div class="left">
                                    <span class="brand">' . $k->nama_provinsi . '</span>
                                </div>
                            </div>
                        </div>
                    </li>';
            }

            $html .= '</ul></div>';
        } else {
            $response = Http::asForm()->post(config('services.ustadzkita.endpoint') . 'auth/login', [
                'email' => config('services.ustadzkita.email'),
                'password' => config('services.ustadzkita.password'),
            ]);

            if ($response->getStatusCode() == 200) {

                $data = json_decode($response->getBody());

                if ($request->search == "" && $request->provinsi_id == "") {
                    $response2 = Http::withHeaders([
                        'Authorization' => 'bearer ' . $data->data->access_token,
                        'Accept' => 'application/json'
                    ])->post(config('services.ustadzkita.endpoint') . 'system/ustad/all');


                    if ($response2->getStatusCode() == 200) {

                        $data2 = json_decode($response2->getBody());

                        $html .= '<div class="cart-items-wrapper"><ul class="cart-item-list">';

                        foreach ($data2->data as $k) {

                            $photo = asset('mobile') . '/assets/images/img_tokoh_agama.svg';

                            $html .= ' <li class="single-cart-item" onclick="location.href=' . route('public.agama.detail_tokoh_agama', ['id' => $k->public_id, 'agama' => $agama]) . '">
                                    <div class="image">
                                        <img width="90" height="90" src="' . $photo . '" alt="image">
                                    </div>
                                    <div class="content">
                                        <a href="' . route('public.agama.detail_tokoh_agama', ['id' => $k->public_id, 'agama' => $agama]) . '" class="title">' . $k->name . '</a><br>
                                        <a href="' . route('public.agama.detail_tokoh_agama', ['id' => $k->public_id, 'agama' => $agama]) . '" class="title"><span style="font-size:12px;">' . $k->kabkot->nama . '</span></a>
                                    </div>
                                </li>';
                        }

                        $html .= '</ul></div>';
                    } else {

                        return $html;
                    }
                } elseif ($request->provinsi_id != "") {
                    $response2 = Http::withHeaders([
                        'Authorization' => 'bearer ' . $data->data->access_token,
                        'Accept' => 'application/json'
                    ])->asForm()->post(config('services.ustadzkita.endpoint') . 'system/ustad/data-provinsi', [
                        'provinsi' => $request->provinsi_id
                    ]);

                    if ($response2->getStatusCode() == 200) {

                        $data2 = json_decode($response2->getBody());

                        if ($data2->data == null) {
                            return $html;
                        }

                        $html .= '<div class="cart-items-wrapper"><ul class="cart-item-list">';

                        foreach ($data2->data as $k) {

                            $photo = ($k->photo_path != null) ? $baseUrlUstadKita . ltrim($k->photo_path, '/') : asset('mobile') . '/assets/images/img_tokoh_agama.svg';

                            $html .= ' <li class="single-cart-item" onclick="location.href=' . route('public.agama.detail_tokoh_agama', ['id' => $k->public_id, 'agama' => $agama]) . '">
                                    <div class="image">
                                        <img width="90" height="90" src="' . $photo . '" alt="image">
                                    </div>
                                    <div class="content">
                                        <a href="' . route('public.agama.detail_tokoh_agama', ['id' => $k->public_id, 'agama' => $agama]) . '" class="title">' . $k->name . '</a><br>
                                        <a href="' . route('public.agama.detail_tokoh_agama', ['id' => $k->public_id, 'agama' => $agama]) . '" class="title"><span style="font-size:12px;">' . $k->kabkot->nama . '</span></a>
                                    </div>
                                </li>';
                        }

                        $html .= '</ul></div>';
                    } else {

                        return $html;
                    }
                } elseif ($request->search != "") {

                    $response2 = Http::withHeaders([
                        'Authorization' => 'bearer ' . $data->data->access_token,
                        'Accept' => 'application/json'
                    ])->asForm()->post(config('services.ustadzkita.endpoint') . 'system/ustad/filter', [
                        'nama' => $request->search
                    ]);


                    if ($response2->getStatusCode() == 200) {

                        $data2 = json_decode($response2->getBody());

                        if ($data2->data == null) {
                            return $html;
                        }


                        $html .= '<div class="cart-items-wrapper"><ul class="cart-item-list">';

                        foreach ($data2->data as $k) {

                            $photo = ($k->photo_path != null) ? $baseUrlUstadKita . ltrim($k->photo_path, '/') : asset('mobile') . '/assets/images/img_tokoh_agama.svg';

                            $html .= ' <li class="single-cart-item" onclick="location.href=' . route('public.agama.detail_tokoh_agama', ['id' => $k->public_id, 'agama' => $agama]) . '">
                                    <div class="image">
                                        <img width="90" height="90" src="' . $photo . '" alt="image">
                                    </div>
                                    <div class="content">
                                        <a href="' . route('public.agama.detail_tokoh_agama', ['id' => $k->public_id, 'agama' => $agama]) . '" class="title">' . $k->name . '</a>
                                    </div>
                                </li>';
                        }

                        $html .= '</ul></div>';
                    } else {

                        return $html;
                    }
                }
            } else {

                return $html;
            }
        }

        return $html;
    }


    /**
     * Display a listing of the resource.
     *
     * @param $agama in Url object 'agama'is required
     * @param $id in Url object 'id'is required
     * @return \Illuminate\Http\Response
     */
    public function detail_tokoh_agama(string $agama, string $id)
    {
        $title = "Detail Tokoh Agama";
        $img_tokoh_agama = null;
        $parsedUrl = parse_url(config('services.ustadzkita.endpoint'));
        $baseUrlUstadKita = $parsedUrl['scheme'] . '://' . $parsedUrl['host'] . '/';

        if ($agama != 'islam') {

            $dataTokohAgama = $this->tokohAgama->getById($id);
            $img_tokoh_agama = ($dataTokohAgama->image != null)  ? $dataTokohAgama->image : asset('mobile/assets/images/img_tokoh_agama.svg');
        } else {
            $response = Http::asForm()->post(config('services.ustadzkita.endpoint') . 'auth/login', [
                'email' => config('services.ustadzkita.email'),
                'password' => config('services.ustadzkita.password'),
            ]);

            $data = json_decode($response->getBody());

            $response2 = Http::withHeaders([
                'Authorization' => 'bearer ' . $data->data->access_token,
                'Accept' => 'application/json'
            ])->asForm()->post(config('services.ustadzkita.endpoint') . 'system/ustad/detail', [
                'public_id' => $id
            ]);

            $data2 = json_decode($response2->getBody());
            $dataTokohAgama = $data2->data;

            $img_tokoh_agama = $baseUrlUstadKita . $dataTokohAgama->photo_path;
        }
        return view('mobile.page.keagamaan.all.detail_tokoh_agama', compact('title', 'agama', 'dataTokohAgama', 'img_tokoh_agama'));
    }


    /**
     * Display a listing of the resource.
     *
     * @param $agama in Url object 'agama'is required
     * @return \Illuminate\Http\Response
     */
    public function pendaftaran_tokoh_agama(string $agama)
    {
        $title = "Pendaftaran Tokoh Agama";
        return view('mobile.page.keagamaan.all.pendaftaran_tokoh_agama', compact('title', 'agama'));
    }

    /**
     * Display a listing of the resource.
     *
     * @param $agama in Url object 'agama'is required
     * @return \Illuminate\Http\Response
     */
    public function materi_keagamaan(string $agama)
    {
        $title = "Materi Keagamaan";
        return view('mobile.page.keagamaan.all.materi_keagamaan', compact('title', 'agama'));
    }


    /**
     * Return a responses data for pagination scroll
     *
     * @param Request $request
     * @param $agama in Url object 'agama'is required
     * @return \Illuminate\Http\Response
     */
    public function data_materi_keagamaan(Request $request, string $agama)
    {

        $html = '';
        $category_id = '';

        switch ($agama) {
            case 'islam':
                $category_id = 1;
                break;

            case 'kristen':
                $category_id = 2;
                break;

            case 'katolik':
                $category_id = 3;
                break;

            case 'hindu':
                $category_id = 4;
                break;

            case 'buddha':
                $category_id = 5;
                break;

            case 'khonghucu':
                $category_id = 6;
                break;
        }


        $response = Http::withToken('TZbJfLLHN6ZOIAd0QRbY8zvQoREdlE07jnEIDMtD')->get('https://kontenpusaka.kemenag.go.id/api/articles?category_id=' . $category_id . '&page=' . $request->page . '&limit=12');

        if ($response->getStatusCode() == 200) {

            $data = json_decode($response->getBody());

            if (sizeof($data->data) > 0) {

                // $html.='<div class="catagories-wrapper-content">';

                // foreach ($data->data as $k) {
                //     $html.='<div class="single-product-item product-item--style-3" onclick="location.href='.route('public.agama.detail_materi_keagamaan', ['id' => $k->id,'agama' => $agama]).'">
                //                 <div class="image">
                //                     <a href="'.route('public.agama.detail_materi_keagamaan', ['id' => $k->id,'agama' => $agama]).'">
                //                         <img width="140" height="110" class="img-fluid" src="'.$k->image->thumbnail.'" alt="image">
                //                     </a>
                //                 </div>
                //                 <div class="content" style="word-break: break-all;">
                //                         <a href="'.route('public.agama.detail_materi_keagamaan', ['id' => $k->id,'agama' => $agama]).'" class="title" style="display:block">'.$k->title.'</a>
                //                 </div>
                //             </div>';
                // }

                // $html.='</div>';

                $html .= '<div class="cart-items-wrapper"><ul class="cart-item-list">';

                foreach ($data->data as $k) {

                    $html .= ' <div class="single-product-item product-item--style-2 section-gap-top-10">
                            <a href="' . route('public.agama.detail_materi_keagamaan', ['id' => $k->id, 'agama' => $agama]) . '">
                            <image class="image" src="' . $k->image->thumbnail . '" style="object-fit: cover;background-size: cover;object-position: center;"/>
                                <div class="contents">
                                    <div>' . $k->title . '</div>
                                </div>
                            </div>
                            </a>
                        </div>';
                }

                $html .= '</ul></div>';
            }
        }

        return $html;
    }


    /**
     * Display a listing of the resource.
     *
     * @param $agama in Url object 'agama'is required
     * @param $id in Url object 'id'is required
     * @return \Illuminate\Http\Response
     */
    public function detail_materi_keagamaan(string $agama, string $id)
    {
        $title = "Detail Keagamaan";

        $response = Http::withToken('TZbJfLLHN6ZOIAd0QRbY8zvQoREdlE07jnEIDMtD')->get('https://kontenpusaka.kemenag.go.id/api/articles/' . $id);

        $data = json_decode($response->getBody());

        $materiKeagamaan = $data->data;

        return view('mobile.page.keagamaan.all.detail_materi_keagamaan', compact('title', 'agama', 'materiKeagamaan'));
    }


    /**
     * Display a listing of the resource.
     *
     * @param $agama in Url object 'agama'is required
     * @return \Illuminate\Http\Response
     */
    public function video_rohani(string $agama)
    {
        $title = "Video Rohani";
        return view('mobile.page.keagamaan.all.video_rohani', compact('title', 'agama'));
    }

    /**
     * Return a responses data for pagination scroll
     *
     * @param  Request $request
     * @param $agama in Url object 'agama'is required
     * @return \Illuminate\Http\Response
     */
    public function data_video_rohani(string $agama, Request $request)
    {

        $videoKerohanian = VideoKerohanian::select('m_video_kerohanian.*', 'm_agama.nama_agama')
            ->join('m_agama', 'm_agama.id', '=', 'm_video_kerohanian.agama_id')
            ->where('m_agama.nama_agama', $agama)
            ->where('m_video_kerohanian.status_publish', 1)
            ->when($request->has('search'), function ($query) use ($request) {
                $query->where('m_video_kerohanian.judul', 'like', '%' . $request->search . '%');
            })
            ->paginate(10);


        $html = '';

        if (count($videoKerohanian) == 0) {
            return $html;
        }

        $html .= '<div class="cart-items-wrapper"><ul class="cart-item-list">';

        foreach ($videoKerohanian as $k) {

            if ($k->path_thumbnail != null) {
                $path_image = config('do.url') . $k->path_thumbnail;
            } else {
                $path_image = asset('mobile/assets/images/img_video.svg');
            }

            $html .= ' <li class="single-cart-item" onclick="location.href=' . route('public.agama.detail_video_rohani', ['id' => $k->id, 'agama' => $agama]) . '">
                    <a href="' . route('public.agama.detail_video_rohani', ['id' => $k->id, 'agama' => $agama]) . '" class="image">
                        <img width="90" height="90" src="' . $path_image . '" alt="image">
                    </a>
                    <div class="content">
                        <a href="' . route('public.agama.detail_video_rohani', ['id' => $k->id, 'agama' => $agama]) . '" class="title">' . $k->judul . '</a>
                    </div>
                </li>';
        }

        $html .= '</ul></div>';
        return $html;
    }


    /**
     * Display a listing of the resource.
     *
     * @param $agama in Url object 'agama'is required
     * @param $id in Url object 'id'is required
     * @return \Illuminate\Http\Response
     */
    public function detail_video_rohani(string $agama, int $id)
    {
        $title = "Detail Video Rohani";
        $videoRohani = $this->videoKerohanian->getById($id);
        return view('mobile.page.keagamaan.all.detail_video_rohani', compact('title', 'agama', 'videoRohani'));
    }


    /**
     * Display a listing of the resource.
     *
     * @param $agama in Url object 'agama'is required
     * @return \Illuminate\Http\Response
     */
    public function ormas(string $agama, Request $request)
    {
        if ($agama == "kristen") {
            if ($request->j == "aras") {
                $title = "Aras Nasional";
            } else {
                $title = "Ormas " . ucwords($agama);
            }
        } else {
            $title = "Ormas " . ucwords($agama);
        }
        $prov = $this->provinsi->getToSelect();
        return view('mobile.page.keagamaan.all.ormas', compact('title', 'agama', 'prov', 'request'));
    }


    /**
     * Return a responses data for pagination scroll
     *
     * @param  Request $request
     *
     * @param $agama in Url object 'agama'is required
     * @return \Illuminate\Http\Response
     */
    public function data_ormas(string $agama, Request $request)
    {

        if ($agama == "kristen") {

            if ($request->j == "aras") {

                $jenisOrmas = JenisOrmas::where('jenis_ormas', 'Aras Nasional')->first();
            } else {

                $jenisOrmas = JenisOrmas::where('jenis_ormas', 'Ormas Kristen')->first();
            }

            $ormas = Ormas::select('m_ormas.*', 'm_agama.nama_agama')
                ->join('m_agama', 'm_agama.id', '=', 'm_ormas.agama_id')
                ->where('m_agama.nama_agama', $agama)
                ->where('m_ormas.status_publish', 1)
                ->where('m_ormas.jenis_ormas_id', $jenisOrmas->id)
                ->when($request->has('search'), function ($query) use ($request) {
                    $query->where('m_ormas.nama_ormas', 'like', '%' . $request->search . '%');
                })
                ->when($request->has('provinsiId'), function ($query) use ($request) {
                    $query->where('m_ormas.provinsi_id',  $request->provinsiId);
                })
                ->paginate(10);
        } else {

            $ormas = Ormas::select('m_ormas.*', 'm_agama.nama_agama')
                ->join('m_agama', 'm_agama.id', '=', 'm_ormas.agama_id')
                ->where('m_agama.nama_agama', $agama)
                ->where('m_ormas.status_publish', 1)
                ->when($request->has('search'), function ($query) use ($request) {
                    $query->where('m_ormas.nama_ormas', 'like', '%' . $request->search . '%');
                })
                ->when($request->has('provinsiId'), function ($query) use ($request) {
                    $query->where('m_ormas.provinsi_id',  $request->provinsiId);
                })
                ->paginate(10);
        }


        $html = '';

        if (count($ormas) == 0) {
            return $html;
        }

        $html .= '<div class="cart-items-wrapper"><ul class="cart-item-list">';

        foreach ($ormas as $k) {

            if ($k->path_thumbnail != null) {
                $gambar = $k->path_thumbnail;
            } else {
                $gambar = asset('mobile/assets/images/img_ormas.svg');
            }

            $html .= ' <li class="single-cart-item" onclick="location.href=' . route('public.agama.detail_ormas', ['id' => $k->id, 'agama' => $agama]) . '">
                    <div class="image">
                        <img width="90" height="90" src="' . $gambar . '" alt="image">
                    </div>
                    <div class="content">
                        <a href="' . route('public.agama.detail_ormas', ['id' => $k->id, 'agama' => $agama]) . '" class="title">' . $k->nama_ormas . '</a>
                        <div class="details">
                            <div class="left">
                                <span class="brand">' . $k->alamat . '</span>
                            </div>
                        </div>
                    </div>
                </li>';
        }

        $html .= '</ul></div>';
        return $html;
    }


    /**
     * Display a listing of the resource.
     *
     * @param $agama in Url object 'agama'is required
     * @param $id in Url object 'id'is required
     * @return \Illuminate\Http\Response
     */
    public function detail_ormas(string $agama, int $id)
    {
        $title = "Detail Ormas";
        $ormas = $this->ormas->getById($id);
        if ($ormas->path_thumbnail != null) {
            $gambar = $ormas->path_thumbnail;
        } else {
            $gambar = asset('mobile/assets/images/img_ormas.svg');
        }
        return view('mobile.page.keagamaan.all.detail_ormas', compact('title', 'agama', 'ormas', 'gambar'));
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function satu_data_kemenag()
    {
        $title = "Satu Data Kemenag";
        return view('mobile.page.keagamaan.all.satu_data_kemenag', compact('title'));
    }



    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function kalender_hari_besar()
    {
        $title = "Kalender Hari Besar";
        $dataFix = [];
        $data = $this->kalenderAgama->thisYear();

        foreach ($data as $key => $k) {
            $color = "";
            $type = "";
            switch ($k->nama_agama) {
                case 'Islam':
                    $color = "#7DC237";
                    $type = "event";
                    break;
                case 'Kristen':
                    $color = "#F24822";
                    $type = "holiday";
                    break;
                case 'Katolik':
                    $color = "#006BE4";
                    $type = "holiday";
                    break;
                case 'Hindu':
                    $color = "#f4511e";
                    $type = "birthday";
                    break;
                case 'Buddha':
                    $color = "#46c4f3";
                    $type = "birthday";
                    break;
                case 'Khonghucu':
                    $color = "#7e56bd";
                    $type = "birthday";
                    break;
                default:
                    break;
            }

            array_push(
                $dataFix,
                array(
                    'id' => $k->id,
                    'name' => $k->event,
                    'description' => $k->keterangan,
                    'date' => $k->tanggal,
                    'type' => $type,
                    'color' => $color
                )
            );
        }

        // dd($dataFix);

        return view('mobile.page.keagamaan.all.kalender_hari_besar', compact('title', 'dataFix'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function quran()
    {
        $title = "Al-Qur'an";
        return view('mobile.page.keagamaan.islam.alquran', compact('title'));
    }

    /**
     * Return a resource data from Services Qur`an Kemenag.
     *
     * @param $startlimit in Url object 'startlimit' is required
     * @param $jumlahrow  in Url object 'jumlahrow' is required
     * @return Response
     */
    public function get_alquran(int $startlimit, int $jumlahrow)
    {


        // Services Qur`an Kemenag
        $endpoint = config('services.quran_kemenag.endpoint') . '/surah' . '/' . $startlimit . '/' . $jumlahrow;

        try {

            if ($this->checkCache('surah_' . $startlimit . '_' . $jumlahrow)) {
                $data = $this->getCache('surah_' . $startlimit . '_' . $jumlahrow);
            } else {
                $response = Http::retry(5, 100)->timeout(20)->get($endpoint);
                if ($response->clientError()) {
                    return $this->oops('Data tidak ditemukan');
                }
                $statusCode = $response->getStatusCode();
                $result = $response->getBody();
                $data = json_decode($result);

                $this->cache('surah_' . $startlimit . '_' . $jumlahrow, $data);
            }

            $html = '';

            $html .= '<ul class="list-kitab">';

            foreach ($data->data as $k) {
                $html .= '<li class="card-kitab" onclick="location.href=' . route('public.agama.islam.alquran.detail_surat', ['idSurat' => $k->id, 'surat' => $k->surat_name]) . '">
                    <a href="' . route('public.agama.islam.alquran.detail_surat', ['idSurat' => $k->id, 'surat' => $k->surat_name]) . '">
                        <div class="row">
                            <div class="col-2">
                                <span class="number"
                                    style="background-image:url(' . asset("mobile") . '/assets/images/icons/ic_star.svg);background-size: cover; background-repeat:
                        no-repeat;margin-right:10px;">
                                ' . $k->id . '
                                </span>
                            </div>
                            <div class="col-5">
                                <h5>' . $k->surat_name . '</h5>
                                <span class="subtitle">' . $k->surat_terjemahan . ' | ' . $k->count_ayat . ' Ayat</span>
                            </div>
                            <div class="col-4" align="right">
                                <span class="arab">' . $k->surat_text . '</span>
                            </div>
                        </div>
                    </a>
                </li>';
            }

            $html .= '</ul>';

            return $html;
        } catch (\Exception  $e) {
            error_log($e);
            return $this->oops('Coba beberapa saat lagi.');
        }
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function detail_surat_quran(string $surat, int $idSurat)
    {
        $title = "Al-Qur'an";
        return view('mobile.page.keagamaan.islam.detail_surat_alquran', compact('title', 'idSurat', 'surat'));
    }


    /**
     * Return a resource data from Services Qur`an Kemenag.
     *
     * @param $startlimit in Url object 'startlimit' is required
     * @param $jumlahrow in Url object 'jumlahrow' is required
     * @return Response
     */
    public function get_surah_alquran(Request $request)
    {

        // Services Qur`an Kemenag
        $endpoint = config('services.quran_kemenag.endpoint') . '/ayah' . '/' . $request->id . '?page=' . $request->page;

        try {

            if ($this->checkCache('ayat_' . $request->id . '_' . $request->page)) {
                $data = $this->getCache('ayat_' . $request->id . '_' . $request->page);
            } else {
                $response = Http::retry(5, 100)->timeout(20)->get($endpoint);
                if ($response->clientError()) {
                    return $this->oops('Data tidak ditemukan');
                }
                $statusCode = $response->getStatusCode();
                $result = $response->getBody();
                $data = json_decode($result);

                $this->cache('ayat_' . $request->id . '_' . $request->page, $data);
            }

            $html = '';

            if (count($data->ayat->data) == 0) {
                return $html;
            }

            $html .= '<ul class="cart-item-list">';

            $western_arabic = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
            $eastern_arabic = array('٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩');

            foreach ($data->ayat->data as $k) {
                $html .= '
                            <li class="surat-list" >
                                <div class="content">
                                        <div class="details">
                                            <div class="arab">' . $k->text . '</div><br>
                                            <div class="translation">' . $k->no_ayat . '. ' . $k->translation . '</div><br>
                                            <a class="subtitle">' . $k->footnote . '</a>
                                        </div>
                                </div>
                            </li>
                ';
            }

            $html .= '</ul>';

            return $html;
        } catch (\Exception  $e) {
            error_log($e);
            return $this->oops('Coba beberapa saat lagi.');
        }
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function pemberian_rekomendasi_rohaniawan_asing(string $agama)
    {
        $title = "Rohaniawan Asing";
        return view('mobile.page.keagamaan.kristen.pemberian_rekomendasi_rohaniawan_asing', compact('title', 'agama'));
    }


    /**
     * Return a responses data for datatable
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function data_pemberian_rekomendasi_rohaniawan_asing(string $agama, Request $request)
    {
        $data = $this->pemberianRohaniawan->public($agama, $request);

        return datatables($data)
            ->addIndexColumn()
            ->editColumn('nama_rohaniwan', function ($data) {
                return '<a href="' . route('public.agama.detail_pemberian_rekomendasi_rohaniawan_asing', ['id' => $data->id, 'agama' => $data->nama_agama]) . '" style="color:blue;">' . $data->nama_rohaniwan . '</a>';
            })
            ->rawColumns(['nama_rohaniwan'])
            ->toJson(true);
    }


    /**
     * Display a listing of the resource.
     *
     * @param $agama in Url object 'agama' is required
     * @param $id in Url object 'id' is required
     * @return \Illuminate\Http\Response
     */
    public function detail_pemberian_rekomendasi_rohaniawan_asing(string $agama, int $id)
    {
        $title = "Detail Rohaniawan Asing";
        $pemberianRohaniawan = $this->pemberianRohaniawan->getById($id);
        return view('mobile.page.keagamaan.kristen.detail_pemberian_rekomendasi_rohaniawan_asing', compact('title', 'pemberianRohaniawan', 'agama'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function sinode()
    {
        $title = "Sinode";
        $prov = $this->provinsi->getToSelect();
        return view('mobile.page.keagamaan.kristen.sinode', compact('title', 'prov'));
    }

    /**
     * Return a responses data for datatable
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function data_sinode(Request $request)
    {
        $data = $this->sinode->public($request);

        return datatables($data)
            ->addIndexColumn()
            ->editColumn('nama_sinode', function ($data) {
                return '<a href="' . route('public.agama.detail_sinode', ['id' => $data->id]) . '" style="color:blue;">' . $data->nama_sinode . '</a>';
            })
            ->rawColumns(['nama_sinode'])
            ->toJson(true);
    }


    /**
     * Display a listing of the resource.
     *
     * @param $id in Url object 'id' is required
     * @return \Illuminate\Http\Response
     */
    public function detail_sinode(int $id)
    {
        $title = "Detail Sinode";
        $sinode = $this->sinode->getById($id);
        return view('mobile.page.keagamaan.kristen.detail_sinode', compact('title', 'sinode'));
    }



    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function lembaga_agama(string $agama)
    {
        $title = "Lembaga Agama";
        return view('mobile.page.keagamaan.all.lembaga_agama', compact('title', 'agama'));
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function lembaga_keagamaan(string $agama)
    {
        $title = "Lembaga Keagamaan";
        return view('mobile.page.keagamaan.all.lembaga_keagamaan', compact('title', 'agama'));
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function pasraman()
    {
        $title = "Pasraman";
        $prov = $this->provinsi->getToSelect();
        return view('mobile.page.keagamaan.hindu.pasraman', compact('title', 'prov'));
    }


    /**
     * Return a responses data for pagination scroll
     *
     * @param $agama in Url object 'agama' is required
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function data_pasraman(Request $request)
    {
        $data = $this->lembagaPendidikan->publicScrollPaginateHindu('Hindu', $request);

        $html = '';

        if (count($data) == 0) {
            return $html;
        }

        $html .= '<div class="cart-items-wrapper"><ul class="cart-item-list">';


        foreach ($data as $k) {
            $html .= ' <li class="single-cart-item" onclick="location.href=' . route('public.agama.hindu.detail_pasraman', ['id' => $k->id]) . '">
                    <div class="image">
                        <img width="90" height="90" src="' . asset('mobile') . '/assets/images/img_pasraman.svg" alt="image">
                    </div>
                    <div class="content">
                        <a href="' . route('public.agama.hindu.detail_pasraman', ['id' => $k->id]) . '" class="title">' . $k->nama_lembaga . '</a>
                        <div class="details">
                            <div class="left">
                                <span class="brand">' . $k->alamat . '</span>
                            </div>
                        </div>
                    </div>
                </li>';
        }

        $html .= '</ul></div>';
        return $html;
    }


    /**
     * Display a listing of the resource.
     *
     * @param $agama in Url object 'agama' is required
     * @param $id in Url object 'id' is required
     * @return \Illuminate\Http\Response
     */
    public function detail_pasraman(int $id)
    {
        $title = "Detail Pasraman";
        $data = $this->lembagaPendidikan->getById($id);
        return view('mobile.page.keagamaan.hindu.detail_pasraman', compact('title', 'data'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function organisasi()
    {
        $title = "Organisasi";
        return view('mobile.page.keagamaan.buddha.organisasi', compact('title'));
    }

    /**
     * Return a responses data for pagination scroll
     *
     * @param Request $request
     * @param $jenis in Url object 'jenis'is required
     * @return \Illuminate\Http\Response
     */
    public function data_lembaga_buddha(Request $request, string $jenis)
    {
        $jenisText = "";
        switch ($jenis) {
            case "organisasi":
                $jenisText = "Organisasi Keagamaan Buddha";
                break;
            case "majelis_perkumpulan_keagamaan":
                $jenisText = "Majelis Perkumpulan Buddha";
                break;
            case "yayasan_keagamaan":
                $jenisText = "Yayasan Keagamaan Buddha";
                break;
            case "sanggar_seni_keagamaan":
                $jenisText = "Sanggar Seni Buddha";
                break;
        }

        $lembagaBuddha = LembagaBuddha::select('m_lembaga_buddha.*', 'm_provinsi.nama_provinsi')
            ->join('m_provinsi', 'm_provinsi.id', '=', 'm_lembaga_buddha.provinsi_id')
            ->where('m_lembaga_buddha.jenis_lembaga', $jenisText)
            ->when($request->has('search'), function ($query) use ($request) {
                $query->where('m_lembaga_buddha.nama_lembaga', 'like', '%' . $request->search . '%');
            })
            ->paginate(10);


        $html = '';

        if (count($lembagaBuddha) == 0) {
            return $html;
        }

        $html .= '<div class="cart-items-wrapper"><ul class="cart-item-list">';

        foreach ($lembagaBuddha as $k) {
            $html .= ' <li class="single-cart-item" onclick="location.href=' . route('public.buddha.detail_lembaga_buddha', ['id' => $k->id, 'jenis' => $jenis]) . '">
                    <div class="image">
                        <img width="90" height="90" src="' . asset('mobile') . '/assets/images/img_tokoh_agama.svg" alt="image">
                    </div>
                    <div class="content">
                        <a href="' . route('public.buddha.detail_lembaga_buddha', ['id' => $k->id, 'jenis' => $jenis]) . '" class="title">' . $k->nama_lembaga . '</a>
                        <div class="details">
                            <div class="left">
                                <span class="brand">' . $k->nama_provinsi . '</span>
                            </div>
                        </div>
                    </div>
                </li>';
        }

        $html .= '</ul></div>';
        return $html;
    }


    /**
     * Display a listing of the resource.
     *
     * @param $jenis  in Url object 'jenis'is required
     * @param $id in Url object 'id'is required
     * @return \Illuminate\Http\Response
     */
    public function detail_lembaga_buddha(string $jenis, int $id)
    {
        $title = "Detail Lembaga Buddha";
        $dataLembagaBuddha = $this->lembagaBuddha->getById($id);
        $jenisText = "";
        switch ($jenis) {
            case "organisasi":
                $jenisText = "Organisasi";
                break;
            case "majelis_perkumpulan_keagamaan":
                $jenisText = "Majelis/Perkumpulan";
                break;
            case "yayasan_keagamaan":
                $jenisText = "Yayasan Keagamaan";
                break;
            case "sanggar_seni_keagamaan":
                $jenisText = "Sanggar Seni";
                break;
            default:
                $jenisText = "";
        }
        return view('mobile.page.keagamaan.buddha.detail_lembaga_buddha', compact('title', 'jenisText', 'jenis', 'dataLembagaBuddha'));
    }



    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function majelis_perkumpulan_keagamaan()
    {
        $title = "Majelis / Perkumpulan Keagamaan";
        return view('mobile.page.keagamaan.buddha.majelis_perkumpulan_keagamaan', compact('title'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function yayasan_keagamaan()
    {
        $title = "Yayasan Keagamaan";
        return view('mobile.page.keagamaan.buddha.yayasan_keagamaan', compact('title'));
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function sanggar_seni_keagamaan()
    {
        $title = "Sanggar Seni Keagamaan";
        return view('mobile.page.keagamaan.buddha.sanggar_seni_keagamaan', compact('title'));
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function yayasan()
    {
        $title = "Yayasan";
        return view('mobile.page.keagamaan.khonghucu.yayasan', compact('title'));
    }

    /**
     * Return a responses data for pagination scroll
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function data_yayasan_khonghucu(Request $request)
    {

        $yayasan = YayasanKhonghucu::select('m_yayasan_khonghucu.*', 'm_provinsi.nama_provinsi')
            ->join('m_provinsi', 'm_provinsi.id', '=', 'm_yayasan_khonghucu.provinsi_id')
            ->when($request->has('search'), function ($query) use ($request) {
                $query->where('m_yayasan_khonghucu.nama', 'like', '%' . $request->search . '%');
            })
            ->paginate(10);


        $html = '';

        if (count($yayasan) == 0) {
            return $html;
        }

        $html .= '<div class="cart-items-wrapper"><ul class="cart-item-list">';

        foreach ($yayasan as $k) {
            $html .= ' <li class="single-cart-item" onclick="location.href=' . route('public.agama.khonghucu.detail_yayasan_khonghucu', ['id' => $k->id]) . '">
                    <div class="image">
                        <img width="90" height="90" src="' . asset('mobile') . '/assets/images/img_lembaga.svg" alt="image">
                    </div>
                    <div class="content">
                        <a href="' . route('public.agama.khonghucu.detail_yayasan_khonghucu', ['id' => $k->id]) . '" class="title">' . $k->nama . '</a>
                        <div class="details">
                            <div class="left">
                                <span class="brand">' . $k->nama_provinsi . '</span>
                            </div>
                        </div>
                    </div>
                </li>';
        }

        $html .= '</ul></div>';
        return $html;
    }

    /**
     * Display a listing of the resource.
     *
     * @param $id in Url object 'id'is required
     * @return \Illuminate\Http\Response
     */
    public function detail_yayasan_khonghucu(int $id)
    {
        $title = "Detail Yayasan Khonghucu";
        $dataYayasan = $this->yayasanKhonghucu->getById($id);
        return view('mobile.page.keagamaan.khonghucu.detail_yayasan_khonghucu', compact('title', 'dataYayasan'));
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function penyuluh_khonghucu()
    {
        $title = "Penyuluh Khonghucu";
        return view('mobile.page.keagamaan.khonghucu.penyuluh_khonghucu', compact('title'));
    }

    /**
     * Return a responses data for pagination scroll
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function data_penyuluh_khonghucu(Request $request)
    {

        $penyuluh = PenyuluhKhonghucu::select('m_penyuluh_khonghucu.*', 'm_provinsi.nama_provinsi')
            ->join('m_provinsi', 'm_provinsi.id', '=', 'm_penyuluh_khonghucu.provinsi_id')
            ->when($request->has('search'), function ($query) use ($request) {
                $query->where('m_penyuluh_khonghucu.nama', 'like', '%' . $request->search . '%');
            })
            ->paginate(10);


        $html = '';

        if (count($penyuluh) == 0) {
            return $html;
        }

        $html .= '<div class="cart-items-wrapper"><ul class="cart-item-list">';

        foreach ($penyuluh as $k) {
            $html .= ' <li class="single-cart-item" onclick="location.href=' . route('public.agama.khonghucu.detail_penyuluh_khonghucu', ['id' => $k->id]) . '">
                    <div class="image">
                        <img width="90" height="90" src="' . asset('mobile') . '/assets/images/img_tokoh_agama.svg" alt="image">
                    </div>
                    <div class="content">
                        <a href="' . route('public.agama.khonghucu.detail_penyuluh_khonghucu', ['id' => $k->id]) . '" class="title">' . $k->nama . '</a>
                        <div class="details">
                            <div class="left">
                                <span class="brand">' . $k->nama_provinsi . '</span>
                            </div>
                        </div>
                    </div>
                </li>';
        }

        $html .= '</ul></div>';
        return $html;
    }

    /**
     * Display a listing of the resource.
     *
     * @param $id in Url object 'id'is required
     * @return \Illuminate\Http\Response
     */
    public function detail_penyuluh_khonghucu(int $id)
    {
        $title = "Detail Penyuluh Khonghucu";
        $dataPenyuluh = $this->penyuluhKhonghucu->getById($id);
        return view('mobile.page.keagamaan.khonghucu.detail_penyuluh_khonghucu', compact('title', 'dataPenyuluh'));
    }



    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function list_berita(string $agama = null)
    {
        $title = "Berita";
        return view('mobile.page.keagamaan.all.berita', compact('title', 'agama'));
    }


    /**
     * Return a responses data for pagination scroll
     *
     * @param Request $request ,
     * @param $agama in Url object 'agama'is required
     * @return \Illuminate\Http\Response
     */
    public function data_berita($page)
    {

        if ($this->checkCache('berita_' . $page)) {
            $berita = $this->getCache('berita_' . $page);
        } else {
            $endpoint = $this->kemenag_url . '/news?limit=10&page=' . $page;
            $response = Http::retry(5, 100)->timeout(20)->get($endpoint);
            $berita = json_decode($response);

            $this->cache('berita_' . $page, $berita, 300);
        }

        $html = '';

        if ($berita != null && count($berita->data) > 0) {

            $html .= '<div class="cart-items-wrapper"><ul class="cart-item-list">';


            foreach ($berita->data as $k) {
                $html .= ' <div class="single-product-item product-item--style-2 section-gap-top-10">
                        <a href="' . route('public.detail_berita', $k->id) . '">
                        <image class="image" src="' . $k->image->full . '" style="object-fit: cover;background-size: cover;object-position: top;"/>
                            <div class="contents" style="margin-top: -30px">
                                <div>' . substr($k->title, 0, 80) . '</div>
                                <div class="divdc-berita">
                                    <div class="dc-berita">' . $k->published_at . '</div>
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>';
            }

            $html .= '</ul></div>';
        }


        return $html;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function detail_berita(int $id)
    {

        if ($this->checkCache('detail_berita_' . $id)) {
            $berita = $this->getCache('detail_berita_' . $id);
        } else {
            $endpoint = $this->kemenag_url . '/news-detail/' . $id;
            $response = Http::retry(5, 100)->timeout(20)->get($endpoint);
            $berita = json_decode($response);

            $this->cache('detail_berita_' . $id, $berita, 300);
        }

        $title = $berita->data->title;

        return view('mobile.page.keagamaan.all.detail_berita', compact('title', 'berita'));
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function detail_berita_rss(Request $request)
    {
        $title = "Detail Berita";
        $url = $request->link;
        return view('mobile.page.keagamaan.all.detail_berita_rss', compact('title', 'url'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function kitab_kristen()
    {
        $title = "Kitab Suci - Kisten";
        return view('mobile.page.keagamaan.kristen.kitab_suci', compact('title'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function kitab_katolik()
    {
        $title = "Kitab Suci - Katolik";
        return view('mobile.page.keagamaan.katolik.kitab_suci', compact('title'));
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function kitab_hindu(string $kitab = null)
    {
        $title = "Kitab Suci - Hindu";
        return view('mobile.page.keagamaan.hindu.kitab_suci', compact('title', 'kitab'));
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function kitab_buddha(Request $request)
    {
        $title = "";
        $linkKitab = "";
        if ($request->jenis == 'YAMAKA-VAGGA') {
            $title = "YAMAKA VAGGA - Syair Berpasangan";
            $linkKitab = asset('kitab/buddha/1.pdf');
        } else if ($request->jenis == 'APPAMĀDA-VAGGA') {
            $title = "APPAMĀDA VAGGA - Kewaspadaan";
            $linkKitab = asset('kitab/buddha/2.pdf');
        } else if ($request->jenis == 'CITTA-VAGGA') {
            $title = "CITTA VAGGA - Pikiran";
            $linkKitab = asset('kitab/buddha/3.pdf');
        } else if ($request->jenis == 'PUPHA-VAGGA') {
            $title = "PUPHA VAGGA - Bunga-bunga";
            $linkKitab = asset('kitab/buddha/4.pdf');
        } else if ($request->jenis == 'BĀLA-VAGGA') {
            $title = "BĀLA VAGGA - Orang Bodoh";
            $linkKitab = asset('kitab/buddha/5.pdf');
        } else if ($request->jenis == 'PAṆḌITA-VAGGA') {
            $title = "PAṆḌITA VAGGA - Orang Bijaksana";
            $linkKitab = asset('kitab/buddha/6.pdf');
        } else if ($request->jenis == 'ARAHANTA-VAGGA') {
            $title = "ARAHANTA VAGGA - Arahat";
            $linkKitab = asset('kitab/buddha/7.pdf');
        } else if ($request->jenis == 'SAHASSA-VAGGA') {
            $title = "SAHASSA VAGGA - Ribuan";
            $linkKitab = asset('kitab/buddha/8.pdf');
        } else if ($request->jenis == 'PĀPA-VAGGA') {
            $title = "PĀPA VAGGA - Kejahatan";
            $linkKitab = asset('kitab/buddha/9.pdf');
        } else if ($request->jenis == 'DAṆḌA-VAGGA') {
            $title = "DAṆḌA VAGGA - Hukuman";
            $linkKitab = asset('kitab/buddha/10.pdf');
        } else if ($request->jenis == 'JARĀ-VAGGA') {
            $title = "JARĀ VAGGA - Usia Tua";
            $linkKitab = asset('kitab/buddha/11.pdf');
        } else if ($request->jenis == 'ATTA-VAGGA') {
            $title = "ATTA VAGGA - Diri Sendiri";
            $linkKitab = asset('kitab/buddha/12.pdf');
        } else if ($request->jenis == 'LOKA-VAGGA') {
            $title = "LOKA VAGGA - Dunia";
            $linkKitab = asset('kitab/buddha/13.pdf');
        } else if ($request->jenis == 'BUDDHA-VAGGA') {
            $title = "BUDDHA VAGGA - Buddha";
            $linkKitab = asset('kitab/buddha/14.pdf');
        } else if ($request->jenis == 'SUKHA-VAGGA') {
            $title = "SUKHA VAGGA - Kebahagiaan";
            $linkKitab = asset('kitab/buddha/15.pdf');
        } else if ($request->jenis == 'PIYA-VAGGA') {
            $title = "PIYA VAGGA - Kecintaan";
            $linkKitab = asset('kitab/buddha/16.pdf');
        } else if ($request->jenis == 'KODHA-VAGGA') {
            $title = "KODHA VAGGA - Kemarahan";
            $linkKitab = asset('kitab/buddha/17.pdf');
        } else if ($request->jenis == 'MALA-VAGGA') {
            $title = "MALA VAGGA - Noda-noda";
            $linkKitab = asset('kitab/buddha/18.pdf');
        } else if ($request->jenis == 'DHAMMAṬṬHA-VAGGA') {
            $title = "DHAMMAṬṬHA VAGGA - Orang Adil";
            $linkKitab = asset('kitab/buddha/19.pdf');
        } else if ($request->jenis == 'MAGGA-VAGGA') {
            $title = "MAGGA VAGGA - Jalan";
            $linkKitab = asset('kitab/buddha/20.pdf');
        } else if ($request->jenis == 'PAKIṆṆAKA-VAGGA') {
            $title = "PAKIṆṆAKA VAGGA - Bunga Rampai";
            $linkKitab = asset('kitab/buddha/21.pdf');
        } else if ($request->jenis == 'NIRAYA-VAGGA') {
            $title = "NIRAYA VAGGA - Neraka";
            $linkKitab = asset('kitab/buddha/22.pdf');
        } else if ($request->jenis == 'NĀGA-VAGGA') {
            $title = "NĀGA VAGGA - Gajah";
            $linkKitab = asset('kitab/buddha/23.pdf');
        } else if ($request->jenis == 'TANHĀ-VAGGA') {
            $title = "TANHĀ VAGGA - Nafsu Keinginan";
            $linkKitab = asset('kitab/buddha/24.pdf');
        } else if ($request->jenis == 'BHIKKHU-VAGGA') {
            $title = "BHIKKHU VAGGA - Bhikkhu";
            $linkKitab = asset('kitab/buddha/25.pdf');
        } else if ($request->jenis == 'BRĀHMAṆA-VAGGA') {
            $title = "BRĀHMAṆA VAGGA - Brahmana";
            $linkKitab = asset('kitab/buddha/26.pdf');
        }

        return view('mobile.page.keagamaan.buddha.kitab_suci', compact('title', 'request', 'linkKitab'));
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function kitab_khonghucu(string $kitab = null)
    {
        $title = "Kitab Suci - Khonghucu";
        return view('mobile.page.keagamaan.khonghucu.kitab_suci', compact('title', 'kitab'));
    }


    /**
     * Return a responses data for pagination scroll
     *
     * @param Request $request
     * @param $jenis in Url object 'jenis'is required
     * @return \Illuminate\Http\Response
     */
    public function data_lembaga_hindu(Request $request, string $jenis)
    {
        $jenisText = "";
        switch ($jenis) {
            case "lembaga_agama":
                $jenisText = "Lembaga Agama";
                break;
            case "lembaga_keagamaan":
                $jenisText = "Lembaga Keagamaan";
                break;
        }

        $lembagaHindu = LembagaHindu::select('m_lembaga_hindu.*')
            ->where('m_lembaga_hindu.jenis', $jenisText)
            ->when($request->has('search'), function ($query) use ($request) {
                $query->where('m_lembaga_hindu.nama_lembaga', 'like', '%' . $request->search . '%');
            })
            ->paginate(10);


        $html = '';

        if (count($lembagaHindu) == 0) {
            return $html;
        }

        $html .= '<div class="cart-items-wrapper"><ul class="cart-item-list">';

        foreach ($lembagaHindu as $k) {
            $html .= ' <li class="single-cart-item" onclick="location.href=' . route('public.hindu.detail_lembaga_hindu', ['id' => $k->id, 'jenis' => $jenis]) . '">
                    <div class="image" >
                        <center><img  src="' . asset('mobile') . '/assets/images/img_lembaga_buddha.svg" alt="image" style="width:40px;height:40px;transform: translateY(50%);"></center>
                    </div>
                    <div class="content">
                        <a href="' . route('public.hindu.detail_lembaga_hindu', ['id' => $k->id, 'jenis' => $jenis]) . '" class="title">' . $k->nama_lembaga . '</a>
                        <div class="details">
                            <div class="left">
                                <span class="brand">' . $k->alamat . '</span>
                            </div>
                        </div>
                    </div>
                </li>';
        }

        $html .= '</ul></div>';
        return $html;
    }


    /**
     * Display a listing of the resource.
     *
     * @param $jenis  in Url object 'jenis'is required
     * @param $id in Url object 'id'is required
     * @return \Illuminate\Http\Response
     */
    public function detail_lembaga_hindu(string $jenis, int $id)
    {
        $title = "Detail Lembaga Hindu";
        $dataLembagaHindu = $this->lembagaHindu->getById($id);
        $jenisText = "";
        switch ($jenis) {
            case "lembaga_agama":
                $jenisText = "Lembaga Agama";
                break;
            case "lembaga_keagamaan":
                $jenisText = "Lembaga Keagamaan";
                break;
            default:
                $jenisText = "";
        }
        return view('mobile.page.keagamaan.hindu.detail_lembaga_hindu', compact('title', 'jenisText', 'jenis', 'dataLembagaHindu'));
    }


    /**
     * Display a listing of the resource.
     *
     * @param string $jenis
     * @return \Illuminate\Http\Response
     */
    public function menu_bantuan(Request $request, string $jenis)
    {
        $title = ucwords($jenis);

        return view('mobile.page.keagamaan.all.main_bantuan', compact('title', 'jenis', 'request'));
    }


    /**
     * Display a listing of the resource.
     *
     * @param string $jenis
     * @return \Illuminate\Http\Response
     */
    public function menu_type_bantuan(Request $request, string $jenis)
    {
        $title = ucwords($jenis);
        return view('mobile.page.keagamaan.all.type_main_bantuan', compact('title', 'jenis', 'request'));
    }


    /**
     * Display a listing of the resource.
     *
     * @param string $jenis
     * @return \Illuminate\Http\Response
     */
    public function menu_pilih_pendis_bantuan($jenis)
    {
        $title = 'Pilih Pendis ' . ucwords($jenis);
        return view('mobile.page.keagamaan.all.pilih_pendis_bantuan', compact('title', 'jenis'));
    }


    /**
     * Display a listing of the resource.
     *
     * @param string $jenis
     * @return \Illuminate\Http\Response
     */
    public function bantuan(Request $request, string $jenis)
    {
        $title = ucwords($jenis);
        return view('mobile.page.keagamaan.all.bantuan', compact('title', 'jenis', 'request'));
    }

    /**
     * Return a responses data for pagination scroll
     *
     * @param Request $request
     * @param $jenis in Url object 'jenis'is required
     * @return \Illuminate\Http\Response
     */
    public function data_bantuan(Request $request, string $jenis)
    {
        if ($jenis == 'beasiswa') {
            $bantuan = Beasiswa::query()
                ->when($request->has('search'), function ($query) use ($request) {
                    return $query->where('nama_beasiswa', 'like', '%' . $request->search . '%');
                });
        } else {
            $bantuan = Bantuan::query()
                // ->where('jenis', $jenis)
                ->when($request->has('type'), function ($query) use ($request) {
                    return $query->where('type', $request->type);
                })
                ->when($request->has('search'), function ($query) use ($request) {
                    return $query->where('nama_bantuan', 'like', '%' . $request->search . '%');
                })
                ->when($request->has('pendis'), function ($query) use ($request) {
                    return $query->where('pendis', $request->pendis);
                });
        }

        $bantuan = $bantuan
            ->when($request->has('agama'), function ($query) use ($request) {
                return $query->whereHas('agama', function ($q) use ($request) {
                    return $q->whereRaw('LOWER(nama_agama) like ?', Str::lower('%' . $request->agama . '%'));
                });
            })
            ->where('tanggal_penutupan', '>=', date('Y-m-d'))
            ->where('status_publish', 1)
            ->orderBy('id', 'DESC')
            ->paginate(100);

        $html = '';

        if ($jenis == "pelatihan") {

            $response = Http::asForm()->post('https://simdiklat-kemenag.id/api/user-management/api/login', [
                'user_name_or_email' => 'pusaka',
                'password' => 'pusaka123',
                'application_id' => '303468fd-d56b-4e08-abec-b041847112c2'
            ]);

            if ($response->getStatusCode() == 200) {


                if ($request->search != null) {

                    if ($this->checkCache('data_pelatihan_' . $request->search . '_' . $request->page)) {
                        $resp = $this->getCache('data_pelatihan_' . $request->search . '_' . $request->page);
                    } else {
                        $response2 = Http::withHeaders([
                            'AuthKey' => $response->getHeaders()['AuthKey'][0],
                            'Accept' => 'application/json'
                        ])->get('https://simdiklat-kemenag.id/api/kediklatan/api/diklat?criteria=nama_diklat_nama:' . $request->search . '&sortby=&exactmatch=false&usingorincriteria=false&limit=10&page=' . $request->page);

                        if ($response2->getStatusCode() == 200) {

                            $result = $response2->getBody();
                            $resp = json_decode($result);
                            $this->cache('data_pelatihan_' . $request->search . '_' . $request->page, $resp);
                        }
                    }
                } else {

                    if ($this->checkCache('data_pelatihan_' . $request->page)) {
                        $resp = $this->getCache('data_pelatihan_' . $request->page);
                    } else {
                        $response2 = Http::withHeaders([
                            'AuthKey' => $response->getHeaders()['AuthKey'][0],
                            'Accept' => 'application/json'
                        ])->get('https://simdiklat-kemenag.id/api/kediklatan/api/diklat?criteria=&sortby=&exactmatch=false&usingorincriteria=false&limit=10&page=' . $request->page);

                        if ($response2->getStatusCode() == 200) {

                            $result = $response2->getBody();
                            $resp = json_decode($result);
                            $this->cache('data_pelatihan_' . $request->page, $resp);
                        }
                    }
                }

                $html .= '<div class="cart-items-wrapper"><ul class="cart-item-list">';

                foreach ($resp->data as $k) {

                    $thumbnail = asset('mobile/assets/images/img_pelatihan.png');

                    $html .= ' <li class="single-cart-item" onclick="location.href=' . route('public.agama.detail_bantuan', ['jenis' => $jenis, 'id' => $k->id]) . '">
                            <div class="image">
                                <img width="90" height="90" src="' . $thumbnail . '" alt="image">
                            </div>
                            <div class="content">
                                <a href="' . route('public.agama.detail_bantuan', ['jenis' => $jenis, 'id' => $k->id]) . '" class="title">' . $k->nama_diklat_nama . '</a><br>
                                <a href="' . route('public.agama.detail_bantuan', ['jenis' => $jenis, 'id' => $k->id]) . '"><span style="font-size:12px;">' . ($k->pola_diklat_tipe_value ?? "-") . ' <br>' . date('d M Y', strtotime($k->tanggal_mulai)) . ' - ' . date('d M Y', strtotime($k->tanggal_selesai)) . '</span></span></a>
                            </div>
                        </li>';
                }

                $html .= '</ul></div>';
            } else {

                return $html;
            }
        } else if ($jenis == 'bantuan') {

            if (count($bantuan) == 0) {
                return $html;
            }

            $html .= '<div class="cart-items-wrapper"><ul class="cart-item-list">';

            foreach ($bantuan as $k) {

                $html .= ' <li class="single-cart-item" onclick="location.href=' . route('public.agama.detail_bantuan', ['jenis' => $jenis, 'id' => $k->id]) . '">
                        <div class="image">
                            <img width="90" height="90" src="' . $k->thumbnail_url . '" alt="image">
                        </div>
                        <div class="content">
                            <a href="' . route('public.agama.detail_bantuan', ['jenis' => $jenis, 'id' => $k->id]) . '" class="title">' . $k->nama_bantuan . '</a><br>
                            <a href="' . route('public.agama.detail_bantuan', ['jenis' => $jenis, 'id' => $k->id]) . '"><span style="font-size:11px;color:gray;">' . date('d M Y', strtotime($k->tanggal_pembukaan)) . ' - ' . date('d M Y', strtotime($k->tanggal_penutupan)) . '</span></a>
                        </div>
                    </li>';
            }

            $html .= '</ul></div>';
        } else if ($jenis == 'beasiswa') {

            if (count($bantuan) == 0) {
                return $html;
            }

            $html .= '<div class="cart-items-wrapper"><ul class="cart-item-list">';

            foreach ($bantuan as $k) {

                $html .= ' <li class="single-cart-item" onclick="location.href=' . route('public.agama.detail_bantuan', ['jenis' => $jenis, 'id' => $k->id]) . '">
                        <div class="image">
                            <img width="90" height="90" src="' . $k->thumbnail_url . '" alt="image">
                        </div>
                        <div class="content">
                            <a href="' . route('public.agama.detail_bantuan', ['jenis' => $jenis, 'id' => $k->id]) . '" class="title">' . $k->nama_beasiswa . '</a><br>
                            <a href="' . route('public.agama.detail_bantuan', ['jenis' => $jenis, 'id' => $k->id]) . '"><span style="font-size:11px;color:gray;">' . date('d M Y', strtotime($k->tanggal_pembukaan)) . ' - ' . date('d M Y', strtotime($k->tanggal_penutupan)) . '</span></a>
                        </div>
                    </li>';
            }

            $html .= '</ul></div>';
        }

        return $html;
    }

    /**
     * Display a listing of the resource.
     *
     * @param string $agama
     * @return \Illuminate\Http\Response
     */
    public function menu_rekap_bantuan()
    {
        $title = "Menu Rekap Bantuan";
        return view('mobile.page.keagamaan.all.menu_rekap_bantuan', compact('title'));
    }


    /**
     * Display a listing of the resource.
     *
     * @param string $agama
     * @return \Illuminate\Http\Response
     */
    public function menu_type_rekap_bantuan(string $agama)
    {
        $title = "Menu Tipe Rekap Bantuan";
        return view('mobile.page.keagamaan.all.type_menu_rekap_bantuan', compact('title', 'agama'));
    }

    /**
     * Display a listing of the resource.
     *
     * @param string $agama
     * @return \Illuminate\Http\Response
     */
    public function rekap_bantuan(Request $request, string $agama)
    {
        $title = "Rekap Bantuan " . ucwords($agama);
        return view('mobile.page.keagamaan.all.rekap_bantuan', compact('title', 'agama', 'request'));
    }

    /**
     * Return a responses data for pagination scroll
     *
     * @param Request $request
     * @param $agama in Url object 'agama'is required
     * @return \Illuminate\Http\Response
     */
    public function data_rekap_bantuan(Request $request, string $agama)
    {
        $agama = Agama::where('nama_agama', $agama)->first();

        $bantuan = RekapBantuan::select('m_rekap_bantuan.*')
            ->join('m_bantuan', 'm_bantuan.id', '=', 'm_rekap_bantuan.bantuan_id')
            ->where('m_rekap_bantuan.agama_id', $agama->id)
            ->when($request->has('search'), function ($query) use ($request) {
                $query->where('m_rekap_bantuan.nama_lembaga', 'like', '%' . $request->search . '%');
            })
            ->when($request->has('type'), function ($query) use ($request) {
                $query->where('m_bantuan.type', $request->type);
            })
            ->when($request->has('pendis'), function ($query) use ($request) {
                $query->where('m_bantuan.pendis', $request->pendis);
            })
            ->where('m_rekap_bantuan.status_publish', 1)
            ->orderBy('m_rekap_bantuan.id', 'DESC')
            ->paginate(100);

        $html = '';

        if (count($bantuan) == 0) {
            return $html;
        }


        $html .= '<div class="cart-items-wrapper"><ul class="cart-item-list">';

        foreach ($bantuan as $k) {

            if ($k->thumbnail != null) {
                $thumbnail = config('do.url') . $k->thumbnail;
            } else {
                $thumbnail = asset('mobile/assets/images/img_rekap_bantuan_' . strtolower($agama->nama_agama) . '.svg');
            }

            $html .= ' <li class="single-cart-item" onclick="location.href=' . route('public.agama.detail_rekap_bantuan', ['agama' => $agama->nama_agama, 'id' => $k->id]) . '">
                        <div class="image">
                            <img width="90" height="90" src="' . $thumbnail . '" style="object-fit: cover;">
                        </div>
                        <div class="content">
                            <a href="' . route('public.agama.detail_rekap_bantuan', ['agama' => $agama->nama_agama, 'id' => $k->id]) . '" class="title">' . $k->nama_lembaga . '</a><br>
                            <a href="' . route('public.agama.detail_rekap_bantuan', ['agama' => $agama->nama_agama, 'id' => $k->id]) . '" class="title">' . $k->id_lembaga . '</a><br>
                            <a href="' . route('public.agama.detail_rekap_bantuan', ['agama' => $agama->nama_agama, 'id' => $k->id]) . '"><span style="font-size:12px;">' . ($k->alamat ?? "-") . '<br><h6>Rp.' . number_format($k->total_bantuan) . '</span></a>
                        </div>
                    </li>';
        }

        $html .= '</ul></div>';


        return $html;
    }

    /**
     * Display a listing of the resource.
     *
     * @param string $jenis
     * @return \Illuminate\Http\Response
     */
    public function detail_bantuan(string $jenis, string $id)
    {
        $title = ucwords($jenis);

        $fileJuknis = "";

        if ($jenis != "pelatihan") {
            if ($jenis == 'bantuan') {
                $dataBantuan = $this->bantuan->getById($id);

                if ($dataBantuan->file_url != null) {
                    $fileJuknis = $dataBantuan->file_url;
                }

                if ($dataBantuan->thumbnail != null) {
                    $thumbnail = config('do.url') . $dataBantuan->thumbnail;
                } else {
                    $thumbnail = asset('mobile/assets/images/img_' . strtolower($dataBantuan->jenis) . '.png');
                }
            } else if ($jenis == 'beasiswa') {
                $dataBantuan = Beasiswa::findOrFail($id);

                if ($dataBantuan->thumbnail != null) {
                    $thumbnail = config('do.url') . $dataBantuan->thumbnail;
                } else {
                    $thumbnail = asset('mobile/assets/images/img_' . strtolower('beasiswa') . '.png');
                }
            }
        } else {

            $response = Http::asForm()->post('https://simdiklat-kemenag.id/api/user-management/api/login', [
                'user_name_or_email' => 'pusaka',
                'password' => 'pusaka123',
                'application_id' => '303468fd-d56b-4e08-abec-b041847112c2'
            ]);

            if ($response->getStatusCode() == 200) {

                if ($this->checkCache('detail_pelatihan_' . $id)) {
                    $dataBantuan = $this->getCache('detail_pelatihan_' . $id);
                } else {
                    $response2 = Http::withHeaders([
                        'AuthKey' => $response->getHeaders()['AuthKey'][0],
                        'Accept' => 'application/json'
                    ])->get('https://simdiklat-kemenag.id/api/kediklatan/api/diklat?id=' . $id);

                    if ($response2->getStatusCode() == 200) {

                        $result = $response2->getBody();
                        $dataBantuan = json_decode($result)->data;
                        $this->cache('detail_pelatihan_' . $id, $dataBantuan);
                    }
                }
            }

            $thumbnail = asset('mobile/assets/images/img_pelatihan.png');
        }

        return view('mobile.page.keagamaan.all.detail_bantuan', compact('title', 'jenis', 'dataBantuan', 'thumbnail', 'fileJuknis'));
    }

    /**
     * Display a listing of the resource.
     *
     * @param string $jenis
     * @return \Illuminate\Http\Response
     */
    public function detail_rekap_bantuan(string $agama, string $id)
    {
        $title = "Rekap Bantuan " . ucwords($agama);

        $dataBantuan = $this->rekapBantuan->getById($id);

        if ($dataBantuan->thumbnail != null) {
            $thumbnail = config('do.url') . $dataBantuan->thumbnail;
        } else {
            $thumbnail = asset('mobile/assets/images/img_rekap_bantuan_' . strtolower($agama) . '.svg');
        }


        return view('mobile.page.keagamaan.all.detail_rekap_bantuan', compact('title', 'agama', 'dataBantuan', 'thumbnail'));
    }

    /**
     * Display a listing of the resource.
     *
     * @param string $agama
     * @return \Illuminate\Http\Response
     */
    public function menu_rekap_beasiswa()
    {
        $title = "Menu Rekap Beasiswa";
        return view('mobile.page.keagamaan.all.menu_rekap_beasiswa', compact('title'));
    }


    /**
     * Display a listing of the resource.
     *
     * @param string $agama
     * @return \Illuminate\Http\Response
     */
    public function menu_type_rekap_beasiswa(string $agama)
    {
        $title = "Menu Tipe Rekap Beasiswa";
        return view('mobile.page.keagamaan.all.type_menu_rekap_beasiswa', compact('title', 'agama'));
    }

    /**
     * Display a listing of the resource.
     *
     * @param string $agama
     * @return \Illuminate\Http\Response
     */
    public function rekap_beasiswa(Request $request, string $agama)
    {
        $title = "Rekap Beasiswa " . ucwords($agama);
        return view('mobile.page.keagamaan.all.rekap_beasiswa', compact('title', 'agama', 'request'));
    }

    /**
     * Return a responses data for pagination scroll
     *
     * @param Request $request
     * @param $agama in Url object 'agama'is required
     * @return \Illuminate\Http\Response
     */
    public function data_rekap_beasiswa(Request $request, string $agama)
    {
        $agama = Agama::where(function ($query) use ($agama) {
            $query->whereRaw('LOWER(nama_agama) = ?', [strtolower($agama)]);
        })->first();

        $beasiswa = RekapBeasiswa::select('m_rekap_beasiswa.*')
            ->join('m_beasiswa', 'm_beasiswa.id', '=', 'm_rekap_beasiswa.beasiswa_id')
            ->where('m_beasiswa.agama_id', $agama->id)
            ->when($request->has('search'), function ($query) use ($request) {
                $query->where('nama', 'like', '%' . $request->search . '%');
            })
            ->when($request->has('pendis'), function ($query) use ($request) {
                $query->where('m_beasiswa.pendis', $request->pendis);
            })
            ->where('m_rekap_beasiswa.status_publish', 1)
            ->orderBy('m_rekap_beasiswa.id', 'DESC')
            ->paginate(100);


        $html = '';

        if (count($beasiswa) == 0) {
            return $html;
        }

        $html .= '<div class="cart-items-wrapper"><ul class="cart-item-list">';

        foreach ($beasiswa as $k) {

            if ($k->thumbnail != null) {
                $thumbnail = $k->thumbnail;
            } else {
                $thumbnail = asset('mobile/assets/images/img_rekap_beasiswa_' . strtolower($agama->nama_agama) . '.svg');
            }

            $html .= ' <li class="single-cart-item" onclick="location.href=' . route('public.agama.detail_rekap_beasiswa', ['agama' => $agama->nama_agama, 'id' => $k->id]) . '">
                        <div class="image">
                            <img width="90" height="90" src="' . $thumbnail . '" style="object-fit: cover;">
                        </div>
                        <div class="content">
                            <a href="' . route('public.agama.detail_rekap_beasiswa', ['agama' => $agama->nama_agama, 'id' => $k->id]) . '" class="title">' . $k->nama . '</a><br>
                            <a href="' . route('public.agama.detail_rekap_beasiswa', ['agama' => $agama->nama_agama, 'id' => $k->id]) . '" class="title">' . $k->asal_sekolah . '</a><br>
                            <a href="' . route('public.agama.detail_rekap_beasiswa', ['agama' => $agama->nama_agama, 'id' => $k->id]) . '"><span style="font-size:12px;">' . ($k->alamat ?? "-") . '<br><h6>Rp.' . number_format($k->jumlah) . '</span></a>
                        </div>
                    </li>';
        }

        $html .= '</ul></div>';

        return $html;
    }

    /**
     * Display a listing of the resource.
     *
     * @param string $jenis
     * @return \Illuminate\Http\Response
     */
    public function detail_rekap_beasiswa(string $agama, string $id)
    {
        $title = "Rekap Beasiswa " . ucwords($agama);

        $dataBeasiswa = $this->rekapBeasiswa->getById($id);

        if ($dataBeasiswa->thumbnail != null) {
            $thumbnail = $dataBeasiswa->thumbnail;
        } else {
            $thumbnail = asset('mobile/assets/images/img_rekap_bantuan_' . strtolower($agama) . '.svg');
        }

        return view('mobile.page.keagamaan.all.detail_rekap_beasiswa', compact('title', 'agama', 'dataBeasiswa', 'thumbnail'));
    }

    /**
     * [detailKategoriLayanan description]
     *
     * @param   string  $slugKategoriLayanan  [$slugKategoriLayanan description]
     *
     * @return  [type]                        [return description]
     */
    public function detailKategoriLayanan(string $slugKategoriLayanan)
    {
        $data = KategoriLayanan::query()
            ->where('slug', $slugKategoriLayanan)
            ->where('is_publish', true)
            ->firstOrFail();

        $menuPublik = MenuPublikMobile::query()
            ->where('kategori_layanan_id', $data->id)
            ->where('parent_id', null)
            ->where('status_publish', true)
            ->with('descendants')
            ->orderBy('nomor_urutan', 'ASC')
            ->get();

        return view('mobile.page.keagamaan.kategori_layanan.index', [
            'data' => $data,
            'menuPublik' => $menuPublik
        ]);
    }

    /**
     * [detailSubMenuPublikMobile description]
     *
     * @param   [type]  $parent_id  [$parent_id description]
     *
     * @return  [type]              [return description]
     */
    public function detailSubMenuPublikMobile($parent_id)
    {
        $menuPublik = MenuPublikMobile::query()
            ->where('id', $parent_id)
            ->where('status_publish', true)
            ->with('descendants')
            ->first();

        return view('mobile.page.keagamaan.sub_menu_publik_mobile.index', [
            'menuPublik' => $menuPublik
        ]);
    }

    /**
     * [data_beasiswa description]
     *
     * @param   Request  $request  [$request description]
     * @param   string   $jenis    [$jenis description]
     *
     * @return  [type]             [return description]
     */
    public function data_beasiswa(Request $request, string $jenis)
    {
        $bantuan = Beasiswa::query()
            ->when($request->has('search'), function ($query) use ($request) {
                return $query->where('nama_beasiswa', 'like', '%' . $request->search . '%');
            })
            ->when($request->has('agama'), function ($query) use ($request) {
                if ($request->agama != '') {
                    return $query->whereHas('agama', function ($q) use ($request) {
                        return $q->whereRaw('LOWER(nama_agama) like ?', Str::lower('%' . $request->agama . '%'));
                    });
                }
            })
            ->where('tanggal_penutupan', '>=', date('Y-m-d'))
            ->where('status_publish', 1)
            ->orderBy('id', 'DESC')
            ->paginate(15);

        $html = '';

        if (count($bantuan) == 0) {
            return $this->ok([
                'totalBantuan' => count($bantuan),
                'html' => $html
            ]);
        }

        $html .= '<div class="row">';

        foreach ($bantuan as $k) {
            $html .= '
            <div class="col-6">
                <div class="single-product-item product-item--style-2">
                        <a href="' . route(
                'public.agama.detail_bantuan',
                ['jenis' => $jenis, 'id' => $k->id]
            ) . '" aria-label="card-' . $k->id . '">
                        <img class="image"
                            alt="image_' . $k->id . '"
                            src="' . asset('default_beasiswa.png')  . '"
                            style="object-fit: cover;background-size: cover;
                            object-position: top -20px; border-bottom-left-radius: 10px;
                            border-bottom-right-radius: 10px"
                            lazy="loading">
                        <div class="contents-type2 text-truncate-container" style="margin-top: -30px; height: 100%">
                            <h4 style="font-size: 14px; font-weight: 700"
                            title="' . $k->nama_beasiswa . '">
                            ' . $k->nama_beasiswa . '
                            </h4>
                            <p style="margin-top: 5px; font-size: 12px">
                                ' . $k->target_penerima_beasiswa . '
                            </p>
                            <p style="margin-top: 5px; font-size: 12px">
                            ' . date('d M Y', strtotime($k->tanggal_pembukaan)) .
                ' - ' . date('d M Y', strtotime($k->tanggal_penutupan)) . '
                            </p>
                            <button type="button"
                                class="btn btn--block btn--radius btn--size-xlarge
                                button-linear text-center float-right mb-1 button-preview-pernyataan"
                                style="background-color: #34C1AA; color: #fff;
                                margin-top: 5px; margin-bottom: -5px; width: 100%;
                                font-size: 14px">Lihat</button>
                        </div>
                    </a>
                </div>
            </div>
            ';
        }

        $html .= '</div>';

        return $this->ok([
            'totalBantuan' => count($bantuan),
            'html' => $html
        ]);
    }
}
