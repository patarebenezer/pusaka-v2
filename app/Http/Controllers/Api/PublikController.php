<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Agama;
use App\Models\AsramaHaji;
use App\Models\Banner;
use App\Models\Kabupaten;
use App\Models\KategoriLayanan;
use App\Models\LembagaBuddha;
use App\Models\LembagaHindu;
use App\Models\MenuPublikMobile;
use App\Models\Pegawai;
use App\Models\Pelatihan;
use App\Models\PenyuluhKhonghucu;
use App\Models\Pihk;
use App\Models\Plhut;
use App\Models\PpiuTravel;
use App\Models\ReleaseMobile;
use App\Models\TempatIbadah;
use App\Models\TMappingServer;
use App\Models\VideoKerohanian;
use App\Models\VideoPelajaran;
use App\Models\YayasanKhonghucu;
use App\Repositories\KabupatenRepository;
use App\Repositories\KalenderAgamaRepository;
use App\Repositories\KuaRepository;
use App\Repositories\LembagaPendidikanBuddhaRepository;
use App\Repositories\LembagaPendidikanRepository;
use App\Repositories\MasjidRepository;
use App\Repositories\PanduanRepository;
use App\Repositories\PemberianRohaniawanRepository;
use App\Repositories\SinodeRepository;
use App\Traits\Redis;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Mail;

class PublikController extends Controller
{
    use Redis;

    private $kua;
    private $masjid;
    private $pemberianRohaniawan;
    private $sinode;
    private $lembagaPendidikan;
    private $lembagaPendidikanBuddha;
    private $kabupaten;
    private $panduan;
    private $kalenderAgama;

    /**
     * Repository constructor.
     * define repository as variable
     *
     * @var KUARepository $kua
     * @var MasjidRepository $masjid
     * @var PemberianRohaniawanRepository $pemberianRohaniawan
     * @var SinodeRepository $sinode
     * @param LembagaPendidikanRepository $lembagaPendidikan
     * @param LembagaPendidikanBuddhaRepository $lembagaPendidikanBuddha
     * @param kabupaten $kabupaten
     * @param PanduanRepository $panduan
     * @param KalenderAgamaRepository $kalenderAgama
     * @return mixed
     */

    public function __construct(KuaRepository $kua, MasjidRepository $masjid, PemberianRohaniawanRepository $pemberianRohaniawan, SinodeRepository $sinode, LembagaPendidikanRepository $lembagaPendidikan, LembagaPendidikanBuddhaRepository $lembagaPendidikanBuddha, KabupatenRepository $kabupaten, PanduanRepository $panduan, KalenderAgamaRepository $kalenderAgama)
    {
        $this->kua = $kua;
        $this->masjid = $masjid;
        $this->pemberianRohaniawan = $pemberianRohaniawan;
        $this->sinode = $sinode;
        $this->lembagaPendidikan = $lembagaPendidikan;
        $this->lembagaPendidikanBuddha = $lembagaPendidikanBuddha;
        $this->kabupaten = $kabupaten;
        $this->panduan = $panduan;
        $this->kalenderAgama = $kalenderAgama;
    }

    /**
     * Encrypt String
     *
     * @return \Illuminate\Http\Response
     */
    public function encrypt()
    {
        $encrypted = Crypt::encryptString('Pusaka123!@#');
        print_r($encrypted);
    }

    /**
     * Decript String
     *
     * @return \Illuminate\Http\Response
     */
    public function decrypt($string)
    {
        $decrypt = Crypt::decryptString($string);
        return $decrypt;
    }

    /**
     * Api List Banner
     *
     * @return \Illuminate\Http\Response
     */
    public function banner(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $banner = Banner::get();
                return $this->ok($banner);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API Video Rohani
     *
     * @return \Illuminate\Http\Response
     */
    public function video_rohani(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $videoRohani = VideoKerohanian::where('agama_id', $request->agama)
                    ->when($request->has('search'), function ($query) use ($request) {
                        $query->where('judul', 'like', '%' . $request->search . '%');
                    })
                    ->paginate($request->rows);
                return $this->ok($videoRohani);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * Api Check Build Release
     *
     * @return \Illuminate\Http\Response
     */
    public function check_build_release(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $buildRelease = ReleaseMobile::where('id', 1)->first();
                return $this->ok($buildRelease);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API Asrama Haji
     *
     * @return \Illuminate\Http\Response
     */
    public function asrama_haji(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $asramaHaji = AsramaHaji::join('m_provinsi', 'm_provinsi.id', '=', 'm_asrama_haji.provinsi_id')
                    ->join('m_kabupaten', 'm_kabupaten.id', '=', 'm_asrama_haji.kabupaten_id')
                    ->when($request->has('provinsi_id'), function ($query) use ($request) {
                        $query->where('m_asrama_haji.provinsi_id', $request->provinsi_id);
                    })
                    ->when($request->has('search'), function ($query) use ($request) {
                        $query->where('m_asrama_haji.nama_asrama', 'like', '%' . $request->search . '%');
                    })
                    ->paginate($request->rows);
                return $this->ok($asramaHaji);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API PLHUT
     *
     * @return \Illuminate\Http\Response
     */
    public function plhut(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $plhut = Plhut::when($request->has('search'), function ($query) use ($request) {
                    $query->where('tempat_layanan_haji', 'like', '%' . $request->search . '%');
                })->paginate($request->rows);
                return $this->ok($plhut);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API PIHK
     *
     * @return \Illuminate\Http\Response
     */
    public function pihk(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $pihk = Pihk::when($request->has('search'), function ($query) use ($request) {
                    $query->where('nama_pihk', 'like', '%' . $request->search . '%');
                })->paginate($request->rows);
                return $this->ok($pihk);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API PPIU Travel
     *
     * @return \Illuminate\Http\Response
     */
    public function ppiu_travel(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $ppiu = PpiuTravel::when($request->has('search'), function ($query) use ($request) {
                    $query->where('nama_travel', 'like', '%' . $request->search . '%');
                })->paginate($request->rows);
                return $this->ok($ppiu);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API Menu Publik Mobile
     *
     * @return \Illuminate\Http\Response
     */
    public function menu_publik_mobile(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $menuPublik = MenuPublikMobile::query()
                    ->with('kategoriLayanan:id,name,slug,sequence')
                    ->with('descendants')
                    ->whereNull('parent_id')
                    ->where('status_publish', 1)
                    ->where('nomor_urutan', '!=', 0)
                    ->whereNotNull('kategori_layanan_id')
                    ->orderBy('nomor_urutan', 'ASC')
                    ->get();

                return $this->ok($menuPublik);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API KUA
     *
     * @return \Illuminate\Http\Response
     */
    public function kua(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $kua = $this->kua->publicAll($request);
                return $this->ok($kua);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API Masjid
     *
     * @return \Illuminate\Http\Response
     */
    public function masjid(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $masjid = $this->masjid->publicAll($request);
                return $this->ok($masjid);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API Tempat Ibadah
     *
     * @return \Illuminate\Http\Response
     */
    public function tempat_ibadah(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $tempatIbadah = TempatIbadah::select('m_tempat_ibadah.*', 'm_provinsi.nama_provinsi', 'm_agama.nama_agama')
                    ->join('m_agama', 'm_agama.id', '=', 'm_tempat_ibadah.agama_id')
                    ->join('m_provinsi', 'm_provinsi.id', '=', 'm_tempat_ibadah.provinsi_id')
                    ->where('m_agama.nama_agama', $request->agama)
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
                return $this->ok($tempatIbadah);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API Pemberian Rohaniawan Asing
     *
     * @return \Illuminate\Http\Response
     */
    public function rohaniawan_asing(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $data = $this->pemberianRohaniawan->public($request->agama, $request);
                return $this->ok($data);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API Sinode
     *
     * @return \Illuminate\Http\Response
     */
    public function sinode(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $data = $this->sinode->public($request);
                return $this->ok($data);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API Lembaga Hindu
     *
     * @return \Illuminate\Http\Response
     */
    public function lembaga_hindu(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $jenisText = '';
                switch ($request->jenis) {
                    case 'lembaga_agama':
                        $jenisText = 'Lembaga Agama';
                        break;
                    case 'lembaga_keagamaan':
                        $jenisText = 'Lembaga Keagamaan';
                        break;
                }

                $data = LembagaHindu::select('m_lembaga_hindu.*')
                    ->where('m_lembaga_hindu.jenis', $jenisText)
                    ->when($request->has('search'), function ($query) use ($request) {
                        $query->where('m_lembaga_hindu.nama_lembaga', 'like', '%' . $request->search . '%');
                    })
                    ->paginate($request->rows);
                return $this->ok($data);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API Pasraman
     *
     * @return \Illuminate\Http\Response
     */
    public function pasraman(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $data = $this->lembagaPendidikan->publicScrollPaginateHindu('Hindu', $request);
                return $this->ok($data);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API Jenjang Pasraman Hindu
     *
     * @return \Illuminate\Http\Response
     */
    public function jenjang_pasraman(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $data = $this->lembagaPendidikan->getJenjangHindu();
                return $this->ok($data);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API Lembaga Buddha
     *
     * @return \Illuminate\Http\Response
     */
    public function lembaga_buddha(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $jenisText = '';
                switch ($request->jenis) {
                    case 'organisasi':
                        $jenisText = 'Organisasi Keagamaan Buddha';
                        break;
                    case 'majelis_perkumpulan_keagamaan':
                        $jenisText = 'Majelis Perkumpulan Buddha';
                        break;
                    case 'yayasan_keagamaan':
                        $jenisText = 'Yayasan Keagamaan Buddha';
                        break;
                    case 'sanggar_seni_keagamaan':
                        $jenisText = 'Sanggar Seni Buddha';
                        break;
                }

                $data = LembagaBuddha::select('m_lembaga_buddha.*', 'm_provinsi.nama_provinsi')
                    ->join('m_provinsi', 'm_provinsi.id', '=', 'm_lembaga_buddha.provinsi_id')
                    ->where('m_lembaga_buddha.jenis_lembaga', $jenisText)
                    ->when($request->has('search'), function ($query) use ($request) {
                        $query->where('m_lembaga_buddha.nama_lembaga', 'like', '%' . $request->search . '%');
                    })
                    ->paginate($request->rows);
                return $this->ok($data);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API Yayasan Khonghucu
     *
     * @return \Illuminate\Http\Response
     */
    public function yayasan_khonghucu(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $data = YayasanKhonghucu::select('m_yayasan_khonghucu.*', 'm_provinsi.nama_provinsi')
                    ->join('m_provinsi', 'm_provinsi.id', '=', 'm_yayasan_khonghucu.provinsi_id')
                    ->when($request->has('search'), function ($query) use ($request) {
                        $query->where('m_yayasan_khonghucu.nama', 'like', '%' . $request->search . '%');
                    })
                    ->paginate($request->rows);
                return $this->ok($data);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API Penyuluh Khonghucu
     *
     * @return \Illuminate\Http\Response
     */
    public function penyuluh_khonghucu(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $data = PenyuluhKhonghucu::select('m_penyuluh_khonghucu.*', 'm_provinsi.nama_provinsi')
                    ->join('m_provinsi', 'm_provinsi.id', '=', 'm_penyuluh_khonghucu.provinsi_id')
                    ->when($request->has('search'), function ($query) use ($request) {
                        $query->where('m_penyuluh_khonghucu.nama', 'like', '%' . $request->search . '%');
                    })
                    ->paginate($request->rows);
                return $this->ok($data);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API Video Pembelajaran
     *
     * @return \Illuminate\Http\Response
     */
    public function video_pembelajaran(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $data = VideoPelajaran::select('m_video_pelajaran.*', 'm_agama.nama_agama')
                    ->join('m_agama', 'm_agama.id', '=', 'm_video_pelajaran.agama_id')
                    ->where('m_video_pelajaran.status_publish', 1)
                    ->when($request->has('search'), function ($query) use ($request) {
                        $query->where('m_video_pelajaran.judul', 'like', '%' . $request->search . '%');
                    })
                    ->when($request->has('agama'), function ($query) use ($request) {
                        $query->where('m_video_pelajaran.agama_id', $request->agama);
                    })
                    ->when($request->has('jenjang'), function ($query) use ($request) {
                        $query->where('m_video_pelajaran.jenjang', $request->jenjang);
                    })
                    ->paginate($request->rows);

                return $this->ok($data);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API Agama
     *
     * @return \Illuminate\Http\Response
     */
    public function agama(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $data = Agama::get();

                return $this->ok($data);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API Kabupaten By Latitude Longitude
     *
     * @return \Illuminate\Http\Response
     */
    public function kabupaten_by_latlong(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $data = $this->kabupaten->terdekat($request);

                return $this->ok($data);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API Lembaga Pendidikan Islam hit pendis
     *
     * @return \Illuminate\Http\Response
     */
    public function lembaga_pendidikan_islam(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                if ($this->checkCache('token_emis_pontren')) {
                    $token = $this->getCache('token_emis_pontren');
                } else {
                    $responseLoginEmis = Http::asForm()->post('https://emispendis.kemenag.go.id/pdpontrenv2/ws/GetToken', [
                        'username' => 'user-sidar',
                        'password' => '@Sid4r',
                    ]);

                    $data1 = json_decode($responseLoginEmis->getBody());

                    if ($responseLoginEmis->getStatusCode() == 200) {
                        $token = $data1->token;
                        $this->cache('token_emis_pontren', $data1->token);
                    }
                }

                if ($request->cprop != null) {
                    if ($request->search != null || $request->search != '') {
                        if ($this->checkCache('data_pendis_pontren_search_' . $request->group_data . '_' . $request->cprop . '_' . $request->page . '_' . $request->search)) {
                            $dataPontren = $this->getCache('data_pendis_pontren_search_' . $request->group_data . '_' . $request->cprop . '_' . $request->page . '_' . $request->search);
                        } else {
                            $responseGetLembaga = Http::retry(5, 100)
                                ->timeout(20)
                                ->withHeaders([
                                    'Authorization' => $token,
                                ])
                                ->asForm()
                                ->post('https://emispendis.kemenag.go.id/pdpontrenv2/ws/Lembaga/propkabko', [
                                    'group_data' => $request->group_data,
                                    'page' => $request->page,
                                    'limit' => $request->limit,
                                    'cprop' => $request->cprop,
                                    'keyword' => $request->search,
                                ]);

                            $dataPontren = json_decode($responseGetLembaga->getBody());

                            $this->cache('data_pendis_pontren_search_' . $request->group_data . '_' . $request->cprop . '_' . $request->page . '_' . $request->search, $dataPontren);
                        }

                        return $dataPontren;
                    } else {
                        if ($this->checkCache('data_pendis_pontren_prop_' . $request->group_data . '_' . $request->cprop . '_' . $request->page)) {
                            $dataPontren = $this->getCache('data_pendis_pontren_prop_' . $request->group_data . '_' . $request->cprop . '_' . $request->page);
                        } else {
                            $responseGetLembaga = Http::retry(5, 100)
                                ->timeout(20)
                                ->withHeaders([
                                    'Authorization' => $token,
                                ])
                                ->asForm()
                                ->post('https://emispendis.kemenag.go.id/pdpontrenv2/ws/Lembaga/propkabko', [
                                    'group_data' => $request->group_data,
                                    'page' => $request->page,
                                    'limit' => $request->limit,
                                    'cprop' => $request->cprop,
                                ]);

                            $dataPontren = json_decode($responseGetLembaga->getBody());

                            $this->cache('data_pendis_pontren_prop_' . $request->group_data . '_' . $request->cprop . '_' . $request->page, $dataPontren);
                        }

                        return $dataPontren;
                    }
                } else {
                    if ($this->checkCache('data_pendis_pontren_' . $request->group_data . '_' . $request->cprop . '_' . $request->page)) {
                        $dataPontren = $this->getCache('data_pendis_pontren_' . $request->group_data . '_' . $request->cprop . '_' . $request->page);
                    } else {
                        $responseGetLembaga = Http::retry(5, 100)
                            ->timeout(20)
                            ->withHeaders([
                                'Authorization' => $token,
                            ])
                            ->asForm()
                            ->post('https://emispendis.kemenag.go.id/pdpontrenv2/ws/Lembaga', [
                                'group_data' => $request->group_data,
                                'page' => $request->page,
                                'limit' => $request->limit,
                            ]);

                        $dataPontren = json_decode($responseGetLembaga->getBody());

                        $this->cache('data_pendis_pontren_' . $request->group_data . '_' . $request->cprop . '_' . $request->page, $dataPontren);
                    }

                    return $dataPontren;
                }
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            if ($e->getCode() == 404) {
                return $this->oops('Data tidak ditemukan.', 404);
            } else {
                return $this->oops($e->getMessage());
            }
        }
    }

    /**
     * API Detail Lembaga Pendidikan Islam hit pendis
     *
     * @return \Illuminate\Http\Response
     */
    public function detail_lembaga_pendidikan_islam(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                if ($this->checkCache('token_emis_pontren')) {
                    $token = $this->getCache('token_emis_pontren');
                } else {
                    $responseLoginEmis = Http::asForm()->post('https://emispendis.kemenag.go.id/pdpontrenv2/ws/GetToken', [
                        'username' => 'user-sidar',
                        'password' => '@Sid4r',
                    ]);

                    $data1 = json_decode($responseLoginEmis->getBody());

                    if ($responseLoginEmis->getStatusCode() == 200) {
                        $token = $data1->token;
                        $this->cache('token_emis_pontren', $data1->token);
                    }
                }

                if ($this->checkCache('detail_pendis_pontren_' . $request->id)) {
                    $dataPontren = $this->getCache('detail_pendis_pontren_' . $request->id);
                } else {
                    $responseGetLembaga = Http::withHeaders([
                        'Authorization' => $data1->token,
                    ])->get('https://emispendis.kemenag.go.id/pdpontrenv2/ws/Lembaga/' . $request->id);

                    if ($responseGetLembaga->getStatusCode() == 200) {
                        $data2 = json_decode($responseGetLembaga->getBody());
                        $dataPontren = $data2->data[0];
                        $this->cache('detail_pendis_pontren_' . $request->id, $dataPontren);
                    }
                }

                return $dataPontren;
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            if ($e->getCode() == 404) {
                return $this->oops('Data tidak ditemukan.', 404);
            } else {
            }
        }
    }

    /**
     * API List PTKI Emis
     *
     * @return \Illuminate\Http\Response
     */
    public function ptki_emis(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                if ($this->checkCache('token_emis_ptki')) {
                    $token = $this->getCache('token_emis_ptki');
                } else {
                    $responseLoginEmis = Http::asForm()->post('https://emispendis.kemenag.go.id/ptkiws/token', [
                        'username' => 'superapps@emis.go.id',
                        'password' => '@sup3r44ps',
                    ]);

                    $data1 = json_decode($responseLoginEmis->getBody());

                    if ($responseLoginEmis->getStatusCode() == 200) {
                        $token = $data1->token;
                        $this->cache('token_emis_ptki', $token);
                    }
                }

                if ($this->checkCache('pendis_all_ptki')) {
                    $dataPontren = $this->getCache('pendis_all_ptki');
                } else {
                    $responseGetLembaga = Http::withHeaders([
                        'Authorization' => $data1->token,
                    ])->get('https://emispendis.kemenag.go.id/ptkiws/api/lembaga/all');

                    if ($responseGetLembaga->getStatusCode() == 200) {
                        $data2 = json_decode($responseGetLembaga->getBody());
                        $dataPontren = $data2;
                        $this->cache('pendis_all_ptki', $dataPontren);
                    }
                }

                return $dataPontren;
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            if ($e->getCode() == 404) {
                return $this->oops('Data tidak ditemukan.', 404);
            } else {
            }
        }
    }

    /**
     * API Lembaga Pendidikan
     *
     * untuk kristen / katolik / khonghucu / hindu
     *
     * @return \Illuminate\Http\Response
     */
    public function lembaga_pendidikan(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $raw = $this->lembagaPendidikan->public($request->agama, $request);

                $data = [];
                foreach ($raw as $k) {
                    array_push($data, [
                        'nama_lembaga' => $k->nama_lembaga,
                        'alamat' => $k->alamat,
                        'npsn' => $k->npsn,
                        'status_publish' => $k->status_publish,
                        'provinsi' => $k->provinsi->nama_provinsi ?? '',
                        'kabupaten' => $k->kabupaten->nama_kabupaten ?? '',
                        'thumbnail' => $k->path_thumbnail != '' || $k->path_thumbnail != null ? 'https://pusaka.s3.ap-southeast-3.amazonaws.com/public' . $k->path_thumbnail : '',
                        'agama' => strtolower($k->agama->nama_agama),
                    ]);
                }

                return $this->ok($data);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API Lembaga Pendidikan Buddha
     *
     *
     * @return \Illuminate\Http\Response
     */
    public function lembaga_pendidikan_buddha(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $raw = $this->lembagaPendidikanBuddha->public($request->jenis_lembaga, $request);

                $data = [];
                foreach ($raw as $k) {
                    array_push($data, [
                        'nama_lembaga' => $k->nama_lembaga,
                        'alamat' => $k->alamat,
                        'jenis_pendidikan' => $k->jenis_pendidikan,
                        'jenis_lembaga' => $k->jenis_lembaga,
                        'no_ijop' => $k->no_ijop,
                        'provinsi' => $k->provinsi->nama_provinsi ?? '',
                        'kabupaten' => $k->kabupaten->nama_kabupaten ?? '',
                    ]);
                }

                return $this->ok($data);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API Panduan
     *
     * @return \Illuminate\Http\Response
     */
    public function panduan(Request $request, $title)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $data = $this->panduan->getByTitle($title);

                $data['path_file'] = config('do.url') . $data->path_file;

                return $this->ok($data);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API Kalender
     *
     * @return \Illuminate\Http\Response
     */
    public function kalender(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $dataFix = [];
                $data = $this->kalenderAgama->all($request);

                foreach ($data as $key => $k) {
                    $color = '';
                    switch ($k->agama->nama_agama) {
                        case 'Islam':
                            $color = '0xFF7DC237';
                            break;
                        case 'Kristen':
                            $color = '0xFFF24822';
                            break;
                        case 'Katolik':
                            $color = '0xFF006BE4';
                            break;
                        case 'Hindu':
                            $color = '0xFFf4511e';
                            break;
                        case 'Buddha':
                            $color = '0xFF46c4f3';
                            break;
                        case 'Khonghucu':
                            $color = '0xFF7e56bd';
                            break;
                        default:
                            break;
                    }

                    array_push($dataFix, [
                        'id' => $k->id,
                        'name' => $k->event,
                        'description' => $k->keterangan,
                        'date' => $k->tanggal,
                        'agama' => $k->agama->nama_agama,
                        'color' => $color,
                    ]);
                }

                return $this->ok($dataFix);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API cek server simpeg by nip
     *
     * @return \Illuminate\Http\Response
     */
    public function cek_server_simpeg(Request $request, $nip)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                if ($this->checkCache('endpoint_' . $nip)) {
                    $endpoint = $this->getCache('endpoint_' . $nip);
                } else {
                    $endpoint = TMappingServer::where('nip', $nip)->first();

                    $this->cache('endpoint_' . $nip, $endpoint);
                }

                return $this->ok($endpoint);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API get pelatihan feeder
     *
     * @return \Illuminate\Http\Response
     */
    public function get_pelatihan_feeder(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $data = Pelatihan::query()
                    ->select(['id', 'penyelenggara', 'nama_pelatihan', 'jenis', 'target', 'tanggal_mulai_daftar', 'tanggal_akhir_daftar', 'tanggal_mulai_pelaksanaan', 'tanggal_akhir_pelaksanaan', 'kuota', 'deskripsi', 'tempat', 'file_url', 'registration_url', 'thumbnail', 'is_publish', 'created_at', 'updated_at'])
                    ->when($request->string('search'), function ($q) {
                        return $q->where(function ($q) {
                            return $q
                                ->whereRaw('LOWER(penyelenggara) like ?', '%' . Str::lower(request('search')) . '%')
                                ->orWhereRaw('LOWER(nama_pelatihan) like ?', '%' . Str::lower(request('search')) . '%')
                                ->orWhereRaw('LOWER(jenis) like ?', '%' . Str::lower(request('search')) . '%')
                                ->orWhereRaw('LOWER(tempat) like ?', '%' . Str::lower(request('search')) . '%')
                                ->orWhereRaw('LOWER(deskripsi) like ?', '%' . Str::lower(request('search')) . '%')
                                ->orWhereRaw('LOWER(target) like ?', '%' . Str::lower(request('search')) . '%');
                        });
                    })
                    ->where('is_publish', 1)
                    ->simplePaginate($request->integer('limit'));

                return $this->ok($data);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API get detail pelatihan feeder
     *
     * @return \Illuminate\Http\Response
     */
    public function get_pelatihan_feeder_detail(Request $request, $id)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $data = Pelatihan::query()
                    ->select(['id', 'penyelenggara', 'nama_pelatihan', 'jenis', 'target', 'tanggal_mulai_daftar', 'tanggal_akhir_daftar', 'tanggal_mulai_pelaksanaan', 'tanggal_akhir_pelaksanaan', 'kuota', 'deskripsi', 'tempat', 'file_url', 'registration_url', 'thumbnail', 'is_publish', 'created_at', 'updated_at'])
                    ->find($id);

                return $this->ok($data);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API get kategori layanan
     *
     * @return \Illuminate\Http\Response
     */
    public function kategori_layanan(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {
                $kategoriLayanan = KategoriLayanan::where('is_publish', 1)
                    // ->with('menuPublik')
                    ->orderBy('sequence', 'ASC')
                    ->get();
                return $this->ok($kategoriLayanan);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API send mail sk
     *
     * @return \Illuminate\Http\Response
     */
    public function send_mail_sk(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {

                $response = Http::get(Config::get('services.kemenag.file_decree.endpoint') . '/dokumen/' . $request->nip);

                if ($response->successful()) {
                    $data = $response->object();

                    $lampiran = "https://docu.kemenag.go.id:9000/sso/" . $data[0]->lampiran;

                    Mail::send('mobile.page.mail.sendSK', ['lampiran' => $lampiran], function ($message) use ($request) {
                        $message->to($request->email);
                        $message->subject('Surat Keterangan');
                    });

                    return $this->ok($data);
                } else if ($response->serverError()) {
                    return $this->oops('Terjadi kesalahan saat mengambil data surat.');
                }
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }


    /**
     * API send mail laporan kerja
     *
     * @return \Illuminate\Http\Response
     */
    public function send_mail_laporan_kerja(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {

                $pegawai = Pegawai::where('nip', $request->nip)->first();

                if ($this->checkCache('profile_user_' . $pegawai->id)) {
                    $dataProfile = $this->getCache('profile_user_' . $pegawai->id);
                } else {

                    $responseLoginSimpeg = Http::asForm()->post("https://api.kemenag.go.id/v1/auth/login", [
                        'email' => 'superapps@kemenag.go.id',
                        'password' => 'superapps'
                    ]);

                    if ($responseLoginSimpeg->getStatusCode() == 200) {

                        $data = json_decode($responseLoginSimpeg->getBody());
                        $nip = $request->nip;

                        $profile = Http::withToken($data->token)->get("https://api.kemenag.go.id/v1/pegawai/profil/" . $nip);

                        if ($profile->getStatusCode() == 200) {
                            $dataProfile = json_decode($profile->getBody())->data;
                        }
                    }

                    $this->cache('profile_user_' . $pegawai->id, $dataProfile);
                }

                $tokenPegawai = $request->token_pegawai;
                $nip = $request->nip;

                if ($this->checkCache('endpoint_' . $nip)) {
                    $endpoint = $this->getCache('endpoint_' . $nip);
                } else {
                    $endpoint = TMappingServer::where('nip', $nip)
                        ->first();

                    $this->cache('endpoint_' . $nip, $endpoint);
                }

                $endpoint = $endpoint->SERVER . '/mobile/lckh/index/' . (date("Y", strtotime($request->from)) != null ? date("Y", strtotime($request->from)) : date("Y")) . '/' . (date("m", strtotime($request->from)) != null ? date("m", strtotime($request->from)) : date("m"));

                $today = Carbon::now('Asia/Jakarta')->isoFormat('dddd, D MMMM Y');

                $response = Http::retry(5, 100)
                    ->timeout(20)->withToken($tokenPegawai)
                    ->get($endpoint);

                if ($response->clientError()) {
                    return $this->oops('Data tidak ditemukan');
                }

                $data = collect(json_decode($response));

                $filter = $data->where('nip', $nip)->whereBetween('tanggal', [$request->from, $request->to]);

                $pdf = Pdf::loadView('mobile.page.pegawai.cetak_laporan', compact('dataProfile', 'today', 'filter'));

                Mail::send('mobile.page.mail.sendCetakLaporanKerja', ['from' => $request->from, 'to' => $request->to], function ($message) use ($request, $pdf, $nip) {
                    $message->to($request->email);
                    $message->subject('Laporan Kerja');
                    $message->attachData($pdf->output(), "laporan-kerja-" . $nip . ".pdf");
                });

                return $this->ok($data, "");
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API Geocoder
     *
     * @return \Illuminate\Http\Response
     */
    public function geocoder(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {

                $geo = app('geocoder')->reverse($request->latitude, $request->longitude)->get()->first();

                if (is_null($geo)) {
                    return $this->oops('gagal mendapatkan alamat', 404);
                }
                return $this->ok($geo->getFormattedAddress());
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    /**
     * API send mail sk
     *
     * @return \Illuminate\Http\Response
     */
    public function send_mail(Request $request)
    {
        $header = $request->header('Authorization');

        try {
            if ($header != null && Crypt::decryptString($header) == 'Pusaka123!@#') {

                Mail::send('mobile.page.mail.sendEmail', ['pesan' => $request->pesan , 'subject' => $request->subject], function ($message) use ($request) {
                    $message->to($request->email);
                    $message->subject($request->subject);
                    $message->attach($request->file('file')->getRealPath(), [
                        'as' => $request->file('file')->getClientOriginalName(), 
                        'mime' => $request->file('file')->getMimeType()
                    ]);
                });

                return $this->ok(null);
            } else {
                return $this->oops('Unauthorized', 401);
            }
        } catch (\Exception $e) {
            return $this->oops($e->getMessage());
        }
    }

    public function getCacheValue(string $sessionId)
    {
        $decryptId = Crypt::decryptString($sessionId);

        if ($this->checkCache('user_' . $decryptId)) {
            return $this->ok($this->getCache('user_' . $decryptId), 'Data Berhasil Diambil.');
        }

        return $this->oops('Data Tidak Ditemukan', 404);
    }
}
