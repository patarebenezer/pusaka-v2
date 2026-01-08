<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Repositories\{
    AsramaHajiRepository,
    PLHUTRepository,
    PIHKRepository,
    PPIUTravelRepository
};
use App\Models\AsramaHaji;
use App\Models\Plhut;
use App\Models\Pihk;
use App\Models\PpiuTravel;

class HajiController extends Controller
{
    /**
     * Repository constructor.
     * define repository as variable
     *
     * @param AsramaHajiRepository $asramaHaji
     * @param PLHUTRepository $plhut
     * @param PIHKRepository $pihk
     * @param PPIUTravelRepository $ppiu
     * @return mixed
     */
    public function __construct(
        AsramaHajiRepository $asramaHaji,
        PLHUTRepository $plhut,
        PIHKRepository $pihk,
        PPIUTravelRepository $ppiu
    ) {
        $this->asramaHaji  = $asramaHaji;
        $this->plhut = $plhut;
        $this->pihk = $pihk;
        $this->ppiu = $ppiu;
    }
    /**
     * Display a listing of the resource.
     * 
     * @param $jenis required
     * @return \Illuminate\Http\Response
     */
    public function index($jenis)
    {
        switch ($jenis) {
            case 'estimasi':
                $title = "Estimasi Keberangkatan";
                break;
            case 'pembatalan':
                $title = "Cek Pembatalan Haji";
                break;
            case 'pelunasan':
                $title = "Cek Pelunasan Haji";
                break;
            default:
                abort(404);
                break;
        }

        return view('mobile.page.keagamaan.islam.hajiumroh.index', compact('title', 'jenis'));
    }

    /**
     * Return a resource data from SIKOHAT services.
     * 
     * Request object 'jenis' and 'nomor_porsi' is required
     * @param Request $request
     * @return Response
     */
    public function cek_nomor_porsi(Request $request)
    {
        $validate = \Validator::make($request->all(), [
            'jenis' => 'required|in:estimasi,pembatalan,pelunasan',
            'nomor_porsi' => 'required|string',
        ]);

        if ($validate->fails()) {
            return $this->invalid($validate->errors());
        }

        // Services SISKOHAT
        $endpoint = config('services.siskohat.endpoint') . '/' . $request->jenis . '/' . $request->nomor_porsi;
        $key      = config('services.siskohat.key');

        try {

            $response = Http::withHeaders([
                'x-key' => $key,
            ])->get($endpoint);

            if ($response->clientError()) {
                return $this->oops('Data tidak ditemukan');
            }

            $results    = json_decode($response->getBody());
            $data       = $results->Data[0];
            $jenis      = $request->jenis;
            $returnHTML = view('mobile.page.keagamaan.islam.hajiumroh.result', compact('data', 'jenis'))->render();

            return $this->ok($returnHTML);
        } catch (\Exception $e) {
            return $this->oops('Coba beberapa saat lagi.');
        }
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function asrama_haji()
    {
        $title = "Asmara Haji";
        return view('mobile.page.keagamaan.islam.asrama_haji', compact('title'));
    }


    /**
     * Return a responses data for pagination scroll
     *
     *  @param  Request $request
     * @return \Illuminate\Http\Response
     */
    public function data_asrama_haji(Request $request)
    {

        $asrama = AsramaHaji::select('m_asrama_haji.*', 'm_provinsi.nama_provinsi', 'm_kabupaten.nama_kabupaten')
            ->join('m_provinsi', 'm_provinsi.id', '=', 'm_asrama_haji.provinsi_id')
            ->join('m_kabupaten', 'm_kabupaten.id', '=', 'm_asrama_haji.kabupaten_id')
            ->paginate(10);

        if ($request->search != null) {
            $asrama = AsramaHaji::select('m_asrama_haji.*', 'm_provinsi.nama_provinsi', 'm_kabupaten.nama_kabupaten')
                ->join('m_kabupaten', 'm_kabupaten.id', '=', 'm_asrama_haji.kabupaten_id')
                ->join('m_provinsi', 'm_provinsi.id', '=', 'm_asrama_haji.provinsi_id')
                ->where('m_asrama_haji.nama_asrama', 'like', '%' . $request->search . '%')
                ->orWhere('m_provinsi.nama_provinsi', 'like', '%' . $request->search . '%')
                ->orWhere('m_kabupaten.nama_kabupaten', 'like', '%' . $request->search . '%')
                ->paginate(10);
        }

        $html = '';

        if (count($asrama) == 0) {
            return $html;
        }

        $html .= '<div class="cart-items-wrapper"><ul class="cart-item-list">';

        foreach ($asrama as $k) {
            $html .= ' <li class="single-cart-item" onclick="location.href=' . route('public.agama.islam.haji.detail_asrama_haji', ['id' => $k->id]) . '">
                    <div class="image">
                        <img width="90" height="90" src="' . asset('mobile') . '/assets/images/img_asrama_haji.svg" alt="image">
                    </div>
                    <div class="content">
                        <a href="' . route('public.agama.islam.haji.detail_asrama_haji', ['id' => $k->id]) . '" class="title">' . $k->nama_asrama . '</a>
                        <div class="details">
                            <div class="left">
                                <span class="brand">' . $k->alamat . '</span>
                                <span class="price">' . $k->nama_kabupaten . '</span>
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
     * @param $id required
     * @return \Illuminate\Http\Response
     */
    public function detail_asrama_haji($id)
    {
        $title = "Detail Asmara Haji";
        $asrama = $this->asramaHaji->getById($id);
        return view('mobile.page.keagamaan.islam.detail_asrama_haji', compact('title', 'asrama'));
    }



    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function plhut()
    {
        $title = "Penyelenggara Perjalanan Ibadah Umrah";
        return view('mobile.page.keagamaan.islam.plhut', compact('title'));
    }


    /**
     * Return a responses data for pagination scroll
     *
     *  @param  Request $request
     * @return \Illuminate\Http\Response
     */
    public function data_plhut(Request $request)
    {

        $plhut = Plhut::paginate(10);

        if ($request->search != null) {
            $plhut = Plhut::where('m_plhut.tempat_layanan_haji', 'like', '%' . $request->search . '%')
                ->paginate(10);
        }

        $html = '';

        if (count($plhut) == 0) {
            return $html;
        }

        $html .= '<div class="cart-items-wrapper"><ul class="cart-item-list">';

        foreach ($plhut as $k) {
            $html .= ' <li class="single-cart-item" onclick="location.href=' . route('public.agama.islam.haji.detail_plhut', ['id' => $k->id]) . '">
                    <div class="image">
                        <img width="90" height="90" src="' . asset('mobile') . '/assets/images/img_asrama_haji.svg" alt="image">
                    </div>
                    <div class="content">
                        <a href="' . route('public.agama.islam.haji.detail_plhut', ['id' => $k->id]) . '" class="title">' . $k->tempat_layanan_haji . '</a>
                        <div class="details">
                            <div class="left">
                                <span class="brand">' . $k->alamat_layanan_haji . '</span>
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
     * @param $id required
     * @return \Illuminate\Http\Response
     */
    public function detail_plhut($id)
    {
        $title = "Detail PLHUT";
        $plhut = $this->plhut->getById($id);
        return view('mobile.page.keagamaan.islam.detail_plhut', compact('title', 'plhut'));
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function pihk()
    {
        $title = "Penyelenggara Ibadah Haji Khusus";
        return view('mobile.page.keagamaan.islam.pihk', compact('title'));
    }


    /**
     * Return a responses data for pagination scroll
     *
     *  @param  Request $request
     * @return \Illuminate\Http\Response
     */
    public function data_pihk(Request $request)
    {

        $pihk = Pihk::where('status_pihk', 'AKTIF')->paginate(10);

        if ($request->search != null) {
            $pihk = Pihk::where('status_pihk', 'AKTIF')
                ->where('m_pihk.nama_pihk', 'like', '%' . $request->search . '%')
                ->paginate(10);
        }

        $html = '';

        if (count($pihk) == 0) {
            return $html;
        }

        $html .= '<div class="cart-items-wrapper"><ul class="cart-item-list">';

        foreach ($pihk as $k) {
            $html .= ' <li class="single-cart-item" onclick="location.href=' . route('public.agama.islam.haji.detail_pihk', ['id' => $k->id]) . '">
                    <div class="image">
                        <img width="90" height="90" src="' . asset('mobile') . '/assets/images/img_asrama_haji.svg" alt="image">
                    </div>
                    <div class="content">
                        <a href="' . route('public.agama.islam.haji.detail_pihk', ['id' => $k->id]) . '" class="title">' . $k->nama_pihk . '</a>
                        <div class="details">
                            <div class="left">
                                <span class="brand">' . $k->alamat . '</span>
                                <a href="tel:' . $k->nomor_telepon . '" class="price">' . $k->nomor_telepon . '</a>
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
     * @param $id required
     * @return \Illuminate\Http\Response
     */
    public function detail_pihk($id)
    {
        $title = "Detail PIHK";
        $pihk = $this->pihk->getById($id);
        return view('mobile.page.keagamaan.islam.detail_pihk', compact('title', 'pihk'));
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function ppiu_travel()
    {
        $title = "Penyelenggara Ibadah Haji Khusus";
        return view('mobile.page.keagamaan.islam.ppiu_travel', compact('title'));
    }


    /**
     * Return a responses data for pagination scroll
     *
     *  @param  Request $request
     * @return \Illuminate\Http\Response
     */
    public function data_ppiu_travel(Request $request)
    {

        $ppiu = PpiuTravel::select('m_ppiu_travel.*', 'm_provinsi.nama_provinsi', 'm_kabupaten.nama_kabupaten')
            ->leftJoin('m_provinsi', 'm_provinsi.id', 'm_ppiu_travel.provinsi')
            ->leftJoin('m_kabupaten', 'm_kabupaten.id', 'm_ppiu_travel.kabupaten')
            ->paginate(10);

        if ($request->search != null) {
            $ppiu = PpiuTravel::select('m_ppiu_travel.*', 'm_provinsi.nama_provinsi', 'm_kabupaten.nama_kabupaten')
                ->leftJoin('m_provinsi', 'm_provinsi.id', 'm_ppiu_travel.provinsi')
                ->leftJoin('m_kabupaten', 'm_kabupaten.id', 'm_ppiu_travel.kabupaten')
                ->where('m_ppiu_travel.nama_travel', 'like', '%' . $request->search . '%')
                ->orWhere('m_provinsi.nama_provinsi', 'like', '%' . $request->search . '%')
                ->orWhere('m_kabupaten.nama_kabupaten', 'like', '%' . $request->search . '%')
                ->paginate(10);
        }

        $html = '';

        if (count($ppiu) == 0) {
            return $html;
        }

        $html .= '<div class="cart-items-wrapper"><ul class="cart-item-list">';

        foreach ($ppiu as $k) {
            $html .= ' <li class="single-cart-item" onclick="location.href=' . route('public.agama.islam.haji.detail_ppiu_travel', ['id' => $k->id]) . '">
                    <div class="image">
                        <img width="90" height="90" src="' . asset('mobile') . '/assets/images/img_asrama_haji.svg" alt="image">
                    </div>
                    <div class="content">
                        <a href="' . route('public.agama.islam.haji.detail_ppiu_travel', ['id' => $k->id]) . '" class="title">' . $k->nama_travel . '</a>
                        <div class="details">
                            <div class="left">
                                <span class="brand">' . $k->alamat . '</span>
                                <a href="tel:' . $k->telepon . '" class="price">' . $k->telepon . '</a>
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
     * @param $id required
     * @return \Illuminate\Http\Response
     */
    public function detail_ppiu_travel($id)
    {
        $title = "Detail PPIU Travel";
        $ppiuTravel = $this->ppiu->getById($id);
        return view('mobile.page.keagamaan.islam.detail_ppiu_travel', compact('title', 'ppiuTravel'));
    }
}
