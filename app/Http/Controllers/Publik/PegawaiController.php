<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\LogHitPresensi;
use App\Models\Pegawai;
use App\Models\TMappingServer;
use App\Repositories\LaporanKerjaPegawaiRepository;
use App\Repositories\LogPresensiRepository;
use App\Traits\Redis;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as BaseExcel;
use App\Exports\CetakLaporanExport;
use Symfony\Component\Mailer\Exception\TransportException;

class PegawaiController extends Controller
{
    use Redis;

    private $logPresensi;
    private $laporanKerjaPegawai;

    /**
     * Repository constructor.
     * define repository as variable
     *
     * @param LogPresensiRepository $logPresensi
     * @return
     */
    public function __construct(
        LogPresensiRepository $logPresensi,
        LaporanKerjaPegawaiRepository $laporanKerjaPegawai
    ) {
        $this->logPresensi  = $logPresensi;
        $this->laporanKerjaPegawai  = $laporanKerjaPegawai;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $title = "home_internal";
        $user = Pegawai::where('id', Auth::user()->pegawai_id)->first();
        Carbon::setLocale('id');
        $today = Carbon::now('Asia/Jakarta')->isoFormat('dddd, D MMMM Y');
        return view('mobile.page.pegawai.home', compact('title', 'user', 'today'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function presensi()
    {
        $title = "presensi_masuk";
        return view('mobile.page.pegawai.presensi', compact('title'));
    }

    /**
     * checkIPClient
     *
     * @return \Illuminate\Http\Response
     */
    public function checkIPClient()
    {
        dd(array(
            'HTTP_CLIENT_IP' => $_SERVER['HTTP_CLIENT_IP'] ?? '',
            'HTTP_PRAGMA' => $_SERVER['HTTP_PRAGMA'] ?? '',
            'HTTP_XONNECTION' => $_SERVER['HTTP_XONNECTION'] ?? '',
            'HTTP_CACHE_INFO' => $_SERVER['HTTP_CACHE_INFO'] ?? '',
            'HTTP_XPROXY' => $_SERVER['HTTP_XPROXY'] ?? '',
            'HTTP_PROXY' => $_SERVER['HTTP_PROXY'] ?? '',
            'HTTP_PROXY_CONNECTION' => $_SERVER['HTTP_PROXY_CONNECTION'] ?? '',
            'HTTP_VIA' => $_SERVER['HTTP_VIA'] ?? '',
            'HTTP_X_COMING_FROM' => $_SERVER['HTTP_X_COMING_FROM'] ?? '',
            'HTTP_X_FORWARDED_FOR' => $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '',
            'HTTP_CLIENT_IP' => $_SERVER['HTTP_CLIENT_IP'] ?? '',
            'HTTP_COMING_FROM' => $_SERVER['HTTP_COMING_FROM'] ?? '',
            'HTTP_X_FORWARDED_FOR' => $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '',
            'HTTP_X_FORWARDED' => $_SERVER['HTTP_X_FORWARDED'] ?? '',
            'HTTP_X_CLUSTER_CLIENT_IP' => $_SERVER['HTTP_X_CLUSTER_CLIENT_IP'] ?? '',
            'HTTP_FORWARDED' => $_SERVER['HTTP_FORWARDED'] ?? '',
            'ZHTTP_CACHE_CONTROL' => $_SERVER['ZHTTP_CACHE_CONTROL'] ?? '',
            'REMOTE_ADDR' => $_SERVER['REMOTE_ADDR'] ?? ''
        ));
    }

    /**
     * Action presensi masuk
     *
     * @return \Illuminate\Http\Response
     */
    public function presensi_action(Request $request)
    {
        try {

            $tokenPegawai = Session::get(
                'token_pegawai',
                Arr::get($this->getCache('user_' . auth()->id()), 'employee.token')
            );
            $nip = Session::get(
                'nip_pegawai',
                Arr::get($this->getCache('user_' . auth()->id()), 'employee.id')
            );

            date_default_timezone_set("Asia/Jakarta");

            $latitudeSatker = Session::get(
                'latitude_satker',
                Arr::get($this->getCache('user_' . auth()->id()), 'employee.lat')
            );
            $longitudeSatker = Session::get(
                'longitude_satker',
                Arr::get($this->getCache('user_' . auth()->id()), 'employee.lon')
            );

            if ($this->checkCache('endpoint_' . $nip)) {
                $endpoint = $this->getCache('endpoint_' . $nip);
            } else {
                $endpoint = TMappingServer::where('nip', $nip)
                    ->first();

                $this->cache('endpoint_' . $nip, $endpoint);
            }

            $hitAPI = Http::withToken($tokenPegawai)
                ->get($endpoint->SERVER . "/mobile/home/absen/{$request->ipWifi}?LAT={$request->latitude}&LON={$request->longitude}");

            if ($hitAPI->getStatusCode() == 500) {
                return redirect()
                    ->back()
                    ->withError("Mohon maaf, presensi sedang tidak dapat dilakukan. Silahkan coba lagi.");
            }

            $bodyData = $hitAPI->getBody();
            $msg = json_decode($bodyData, true)['message'];

            if ($hitAPI->getStatusCode() != 200) {
                if ($latitudeSatker == '0') {
                    return redirect()->back()->withError(
                        '<div style="width: 100%;overflow-y: scroll;"><div>' . $msg . '</div><br>' .
                            '<div>Lokasi Saat Ini :</div><div><iframe style="width:100%;" height="170"  frameborder="0"  scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?q=' . $request->latitude . ',' . $request->longitude . '&hl=id&z=14&amp;output=embed" allowfullscreen="1" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>'
                    );
                } else {
                    return redirect()->back()->withError(
                        '<div style="width: 100%;overflow-y: scroll;"><div>' . $msg . '</div><br>' .
                            '<div>Lokasi Saat Ini :</div><div><iframe style="width:100%;" height="170"  frameborder="0"  scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?q=' . $request->latitude . ',' . $request->longitude . '&hl=id&z=14&amp;output=embed" allowfullscreen="1" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>' .
                            '<br><div><p>Lokasi Kantor Anda :</p></div><div><iframe style="width:100%;" height="170"  frameborder="0"  scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?q=' . $latitudeSatker . ',' . $longitudeSatker . '&hl=id&z=14&amp;output=embed" allowfullscreen="1" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div><div>'
                    );
                }
            }

            $presensi = $this->logPresensi->masuk();

            if ($presensi) {

                if (strtotime(now()) >= strtotime(date('Y-m-d 16:00:00'))) {
                    $attributes = [
                        'keluar' => now()
                    ];
                } else {

                    return redirect()->back()->withInput()->withSuccess('Presensi sudah terekam');
                }
            } else {

                $attributes = [
                    'nip' => $nip,
                    'masuk' => now(),
                    'keluar' => null,
                    'keterangan' => $hitAPI['status'],
                    'latitude' => $request->latitude,
                    'longitude' => $request->longitude
                ];
                $this->logPresensi->create($attributes);
            }

            DB::commit();

            return redirect()->back()->withSuccess($msg);
        } catch (\Exception $e) {
            return redirect()->back()->withError('Ada kesalahan , silahkan dicoba kembali!');
        }
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function riwayat_presensi()
    {
        $title = "riwayat_presensi";
        return view('mobile.page.pegawai.riwayat_presensi', compact('title'));
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function profile()
    {
        $title = "profile";
        $user = Pegawai::where('id', Auth::user()->pegawai_id)->first();

        $responseLoginSimpeg = Http::asForm()->post("https://api.kemenag.go.id/v1/auth/login", [
            'email' => 'superapps@kemenag.go.id',
            'password' => 'superapps'
        ]);

        if ($responseLoginSimpeg->getStatusCode() == 200) {

            $data = json_decode($responseLoginSimpeg->getBody());
            $nip = Session::get(
                'nip_pegawai',
                Arr::get($this->getCache('user_' . auth()->id()), 'employee.id')
            );

            $profile = Http::withToken($data->token)->get("https://api.kemenag.go.id/v1/pegawai/profil/" . $nip);

            if ($profile->getStatusCode() == 200) {
                $dataProfile = json_decode($profile->getBody())->data;
            }
        }

        return view('mobile.page.pegawai.profile', compact('title', 'user', 'dataProfile'));
    }

    /**
     * Return a responses data for pagination scroll
     *
     * @return \Illuminate\Http\Response
     */
    public function data_riwayat_presensi()
    {
        $nip = Session::get(
            'nip_pegawai',
            Arr::get($this->getCache('user_' . auth()->id()), 'employee.id')
        );

        if ($this->checkCache('endpoint_' . $nip)) {
            $endpoint = $this->getCache('endpoint_' . $nip);
        } else {
            $endpoint = TMappingServer::where('nip', $nip)
                ->first();

            $this->cache('endpoint_' . $nip, $endpoint);
        }

        $endpointFinal = $endpoint->SERVER . '/mobile/home/absens/' . date("Y") . '/' . date("m");

        try {
            $tokenPegawai = Session::get(
                'token_pegawai',
                Arr::get($this->getCache('user_' . auth()->id()), 'employee.token')
            );
            $response = Http::withToken($tokenPegawai)
                ->get($endpointFinal);

            if ($response->clientError()) {
                $respError = json_decode($response->getBody());

                if (isset($respError->message)) {
                    return $this->oops("SIMPEG : {$respError->message}");
                } else {
                    return $this->oops("Gagal Medapatkan Riwayat Absensi dari SIMPEG");
                }
            }

            if ($response->serverError()) {
                return $this->oops("Mohon maaf, data riwayat presensi sedang tidak dapat diakses. Silahkan coba lagi.");
            }

            $data = json_decode($response->getBody());

            if (is_null($data)) {
                return $this->oops("Gagal medapatkan Riawayat Absensi dari SIMPEG, silahkan coba beberapa saat lagi");
            }

            rsort($data);
            $clength = count($data);

            $html = '';

            for ($x = 0; $x < $clength; $x++) {

                $jamMasuk = ($data[$x]->jam_msk != null) ? date('H:i', strtotime(explode(".", $data[$x]->jam_msk)[0])) : '-';
                $jamPulang = ($data[$x]->jam_plg != null) ? date('H:i', strtotime(explode(".", $data[$x]->jam_plg)[0])) : '-';

                if ($data[$x]->tgl <= date('d')) {

                    $html .= '<div class="section-gap-top-25">
                    <p style="font-size:12px;color:#4F4F4F;">
                        <b>Hari / Tgl : </b>' . Carbon::parse($data[$x]->dt)->translatedFormat('l / d F Y');

                    if ($data[$x]->tgl == date('d')) {
                        $html .= '<span style="color:#FFF;background:#34C1AA;padding:5px;margin-left:10px;font-size:9px;border-radius:20px;">Hari ini</span>';
                    }

                    $html .= '</p>
                    <p style="font-size:12px;color:#4F4F4F;">
                        <b>Jam Masuk : </b>' . $jamMasuk . '
                    </p>
                    <p style="font-size:12px;color:#4F4F4F;">
                        <b>Jam Pulang : </b>' . $jamPulang . '
                    </p>
                    ';


                    if ($data[$x]->tgl == date('d')) {
                        LogHitPresensi::where('nip', $nip)
                            ->whereDate('created_at', Carbon::today())
                            ->orderBy('id', 'DESC')
                            ->limit(1)
                            ->first();
                    }

                    $html .= '<hr></div>';
                }
            }

            return $html;
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return $this->oops('Coba beberapa saat lagi.');
        }
    }


    public function laporan_kerja()
    {
        $title = "Laporan Kerja Pegawai";
        return view('mobile.page.pegawai.laporan_kerja', compact('title'));
    }

    /**
     * Return a responses data for pagination scroll
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function data_laporan_kerja(Request $request)
    {
        // =========== Get Laporan Kerja From Simpeg ============
        $tokenPegawai = Session::get(
            'token_pegawai',
            Arr::get($this->getCache('user_' . auth()->id()), 'employee.token')
        );
        $nip = Session::get(
            'nip_pegawai',
            Arr::get($this->getCache('user_' . auth()->id()), 'employee.id')
        );

        if ($this->checkCache('endpoint_' . $nip)) {
            $endpoint = $this->getCache('endpoint_' . $nip);
        } else {
            $endpoint = TMappingServer::where('nip', $nip)
                ->first();

            $this->cache('endpoint_' . $nip, $endpoint);
        }

        $endpointFinal = $endpoint->SERVER . '/mobile/lckh/index/' . ($request->tahun != null ? $request->tahun : date("Y")) . '/' . ($request->bulan != null ? $request->bulan : date("m"));

        try {
            $response = Http::retry(5, 100)
                ->timeout(20)->withToken($tokenPegawai)
                ->get($endpointFinal);

            if ($response->clientError()) {
                return $this->oops('Data tidak ditemukan');
            }

            $responseLoginSimpeg = $response->getStatusCode();
            $data = json_decode($response->getBody());
            $convert = collect($data);
            $filterByNip = $convert->where('nip', $nip);
            $dataGroup = [];

            $html = '';

            if ($responseLoginSimpeg == 200) {

                foreach ($filterByNip as $d) {
                    $dataGroup[$d->tanggal][] = $d;
                };

                krsort($dataGroup);

                foreach ($dataGroup as $key => $value) {
                    $html .= '<div>' . date('d M Y', strtotime($key)) . '</div><hr>';

                    foreach ($value as $d) {
                        $html .= '<div style="background:#F4FAF9;padding:20px;border-radius:20px;  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);margin-bottom:20px;">
                                <div>
                                    <div style="float:right;">
                                        <a onclick="if(confirm(`Apakah kamu yakin ingin menghapus data ini?`)) window.location.href=`' . route('pegawai.delete_laporan_kerja', [$d->id]) . '`;" style="padding-left:10px;padding-right:10px;padding-top:5px;padding-bottom:5px;background:#CF1B38;color:#FFF;font-size:12px;border-radius:10px;">Hapus</a>
                                        <a href="' . route('pegawai.edit_laporan_kerja', ['id' => $d->id]) . '" style="padding-left:10px;padding-right:10px;padding-top:5px;padding-bottom:5px;background:#4271DB;color:#FFF;font-size:12px;border-radius:10px;margin-right:5px;">Edit</a>
                                    </div>
                                    <div style="15px;"><b>' . Carbon::parse($d->tanggal)->isoFormat('dddd, D MMMM Y') . '</b></div>
                                </div>
                            <p style="margin-top:15px;" align="justify">' . $d->kegiatan . '</p>
                        </div>';
                    }
                }
            }
        } catch (\Exception $e) {
            error_log($e);
            return $this->oops('Coba beberapa saat lagi.');
        }

        return array("html" => $html, "jumlah" => count($dataGroup));
    }

    public function tambah_laporan_kerja()
    {
        $title = "Tambah Laporan Kerja";
        return view('mobile.page.pegawai.form_laporan_kerja', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  Request $request
     * @return \Illuminate\Http\Response
     */
    public function store_laporan_kerja(Request $request)
    {
        // =========== Post Laporan Kerja To Simpeg ============
        $tokenPegawai = Session::get('token_pegawai');
        $nip = Session::get('nip_pegawai');

        if ($this->checkCache('endpoint_' . $nip)) {
            $endpoint = $this->getCache('endpoint_' . $nip);
        } else {
            $endpoint = TMappingServer::where('nip', $nip)
                ->first();

            $this->cache('endpoint_' . $nip, $endpoint);
        }

        $endpointFinal = $endpoint->SERVER . '/mobile/lckh/save';

        try {
            $request->validate([
                'tanggal' => 'required',
                'satuan' => 'required',
                'jumlah' => 'required',
                'judul_laporan' => 'required',
                'deskripsi' => 'required',
            ]);

            $data = [
                'tanggal' => $request->tanggal,
                'jumlah' => $request->jumlah,
                'satuan' => $request->satuan,
                'kegiatan' => $request->judul_laporan,
                'output' => $request->deskripsi,
            ];

            $response = Http::retry(5, 100)
                ->timeout(20)->withToken($tokenPegawai)
                ->post($endpointFinal, $data);

            if ($response->clientError()) {
                return redirect()->back()->withInput()->withError('Gagal menambahkan data!');
            }

            $responseLoginSimpeg = $response->getStatusCode();

            if ($responseLoginSimpeg == 200) {
                return redirect()->route('pegawai.laporan_kerja')->withSuccess('Data berhasil ditambah!');
            }
        } catch (\Exception $e) {

            return redirect()->back()->withInput()->withError('Gagal menambahkan data!');
        }
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit_laporan_kerja($id)
    {
        $title = "Ubah Laporan Kerja";

        // =========== Get Laporan Kerja From Simpeg By Id ============
        $tokenPegawai = Session::get('token_pegawai');
        $nip = Session::get('nip_pegawai');

        if ($this->checkCache('endpoint_' . $nip)) {
            $endpoint = $this->getCache('endpoint_' . $nip);
        } else {
            $endpoint = TMappingServer::where('nip', $nip)
                ->first();

            $this->cache('endpoint_' . $nip, $endpoint);
        }

        $endpointFinal = $endpoint->SERVER . '/mobile/lckh/view/' . $id;

        try {
            $response = Http::retry(5, 100)
                ->timeout(20)->withToken($tokenPegawai)
                ->get($endpointFinal);

            if ($response->clientError()) {
                return $this->oops('Data tidak ditemukan!');
            }

            $data = json_decode($response->getBody());

            return view('mobile.page.pegawai.form_laporan_kerja', compact('data', 'title'));
        } catch (\Exception $e) {
            return redirect()->back()->withError('Data tidak ditemukan!');
        }
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update_laporan_kerja(Request $request, $id)
    {
        // =========== Post Laporan Kerja To Simpeg ============
        $tokenPegawai = Session::get('token_pegawai');
        $nip = Session::get('nip_pegawai');

        if ($this->checkCache('endpoint_' . $nip)) {
            $endpoint = $this->getCache('endpoint_' . $nip);
        } else {
            $endpoint = TMappingServer::where('nip', $nip)
                ->first();

            $this->cache('endpoint_' . $nip, $endpoint);
        }

        $endpointFinal = $endpoint->SERVER . '/mobile/lckh/save';

        try {
            $request->validate([
                'tanggal' => 'required',
                'satuan' => 'required',
                'jumlah' => 'required',
                'judul_laporan' => 'required',
                'deskripsi' => 'required',
            ]);

            $data = [
                'tanggal' => $request->tanggal,
                'jumlah' => $request->jumlah,
                'satuan' => $request->satuan,
                'kegiatan' => $request->judul_laporan,
                'output' => $request->deskripsi,
                'id' => $id
            ];

            $response = Http::retry(5, 100)
                ->timeout(20)->withToken($tokenPegawai)
                ->post($endpointFinal, $data);

            if ($response->clientError()) {
                return redirect()->back()->withInput()->withError('Gagal mengubah data!');
            }

            $responseLoginSimpeg = $response->getStatusCode();

            if ($responseLoginSimpeg == 200) {
                return redirect()->route('pegawai.laporan_kerja')->withSuccess('Data berhasil di ubah!');
            }
        } catch (\Exception $e) {

            return redirect()->back()->withInput()->withError('Gagal mengubah data!');
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy_laporan_kerja($id)
    {
        // =========== Delete Laporan Kerja To Simpeg ============
        $tokenPegawai = Session::get('token_pegawai');
        $nip = Session::get('nip_pegawai');

        if ($this->checkCache('endpoint_' . $nip)) {
            $endpoint = $this->getCache('endpoint_' . $nip);
        } else {
            $endpoint = TMappingServer::where('nip', $nip)
                ->first();

            $this->cache('endpoint_' . $nip, $endpoint);
        }

        $endpointFinal = $endpoint->SERVER . '/mobile/lckh/delete/' . $id;

        try {
            $response = Http::retry(5, 100)
                ->timeout(20)->withToken($tokenPegawai)
                ->get($endpointFinal);

            if ($response->clientError()) {
                return $this->oops('Data tidak ditemukan');
            }

            $responseLoginSimpeg = $response->getStatusCode();

            if ($responseLoginSimpeg == 200) {
                return redirect()->route('pegawai.laporan_kerja')->withSuccess('Data berhasil dihapus!');
            }
        } catch (\Exception $e) {
            return redirect()->route('pegawai.laporan_kerja')->withSuccess($e->getMessage());
        }
    }


    /**
     * Cetak Laporan Kerja.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\Response
     */
    public function cetak_laporan_kerja(Request $request)
    {
        try {
            $responseLoginSimpeg = Http::asForm()->post("https://api.kemenag.go.id/v1/auth/login", [
                'email' => 'superapps@kemenag.go.id',
                'password' => 'superapps'
            ]);

            if ($responseLoginSimpeg->getStatusCode() == 200) {

                $data = json_decode($responseLoginSimpeg->getBody());
                $nip = Session::get(
                    'nip_pegawai',
                    Arr::get($this->getCache('user_' . auth()->id()), 'employee.id')
                );

                $profile = Http::withToken($data->token)->get("https://api.kemenag.go.id/v1/pegawai/profil/" . $nip);

                if ($profile->getStatusCode() != 200) {
                    $resp = json_decode($profile->getBody());
                    $statusCode = $profile->getStatusCode();

                    if ($statusCode >= 400 && $statusCode < 500) {
                        $errMsg = 'Gagal mendapatkan profil dari simpeg';

                        if (isset($resp->message)) {
                            $errMsg = $resp->message;
                            return $this->oops("SIMPEG: {$errMsg}", $profile->getStatusCode());
                        } else {
                            return $this->oops($errMsg, $profile->getStatusCode());
                        }
                    }

                    if ($statusCode >= 500) {
                        return $this->oops("Mohon maaf, cetak laporan kerja sedang tidak dapat dilakukan. Silahkan coba lagi.", $statusCode);
                    }
                }

                $dataProfile = json_decode($profile->getBody())->data;
            }

            $tokenPegawai = Session::get(
                'token_pegawai',
                Arr::get($this->getCache('user_' . auth()->id()), 'employee.token')
            );
            $nip = Session::get(
                'nip_pegawai',
                Arr::get($this->getCache('user_' . auth()->id()), 'employee.id')
            );

            if ($this->checkCache('endpoint_' . $nip)) {
                $endpoint = $this->getCache('endpoint_' . $nip);
            } else {
                $endpoint = TMappingServer::where('nip', $nip)
                    ->first();

                $this->cache('endpoint_' . $nip, $endpoint);
            }

            $endpoint = $endpoint->SERVER . '/mobile/lckh/index/' . $request->tahun . '/' . $request->bulan;

            $today = Carbon::now('Asia/Jakarta')->isoFormat('dddd, D MMMM Y');

            $response = Http::retry(5, 100)
                ->timeout(20)->withToken($tokenPegawai)
                ->get($endpoint);

            if ($response->clientError()) {
                return $this->oops('Gagal mendownload laporan dari simpeg');
            }

            $data = collect(json_decode($response));

            $filter = $data;

            $pdf = Pdf::loadView('mobile.page.pegawai.cetak_laporan', compact('dataProfile', 'today', 'filter'));

            $excel = Excel::raw(new CetakLaporanExport(json_decode($response)), BaseExcel::CSV);

            Mail::send('mobile.page.mail.sendCetakLaporanKerja', ['bulan' => $request->bulan, 'tahun' => $request->tahun], function ($message) use ($request, $pdf, $nip, $excel) {
                $message->to($request->email);
                $message->subject('Laporan Kerja');
                $message->attachData($pdf->output(), "laporan-kerja-" . $nip . ".pdf");
                $message->attachData($excel, "laporan-kerja-" . $nip . ".csv");
            });

            return $this->ok($data);
        } catch (TransportException $e) {
            Log::error($e->getMessage());
            return $this->oops("Gagal melakukan koneksi ke SMTP server", 500);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return $this->oops($e->getMessage(), 500);
        }
    }



    public function tag_lokasi()
    {
        $title = "Tag Lokasi";
        return view('mobile.page.pegawai.tag_location', compact('title'));
    }

    /**
     * Action tag lokasi
     *
     * @return \Illuminate\Http\Response
     */
    public function tag_lokasi_action(Request $request)
    {
        try {

            $tokenPegawai = Session::get(
                'token_pegawai',
                Arr::get($this->getCache('user_' . auth()->id()), 'employee.token')
            );
            $hitAPI = Http::withToken($tokenPegawai)->get(config('services.simpeg.endpoint_mobile') . "/home/setkoordinat/{$request->latitude}/{$request->longitude}");

            $bodyData = $hitAPI->getBody();
            $msg = json_decode($bodyData, true)['message'];


            if ($hitAPI->getStatusCode() != 200) {
                return redirect()->back()->withError($msg);
            }

            DB::commit();

            return redirect()->back()->withSuccess($msg);
        } catch (\Exception $e) {
            DB::rollBack();
            return $e;
        }
    }

    public function downloadDecree()
    {
        $nip = Session::get(
            'nip_pegawai',
            Arr::get($this->getCache('user_' . auth()->id()), 'employee.id')
        );

        $response = Http::get(Config::get('services.kemenag.file_decree.endpoint') . '/dokumen/' . $nip);

        if ($response->successful()) {
            $data = $response->object();

            return redirect('https://docu.kemenag.go.id:9000/sso/' . $data[0]->lampiran);
        } elseif ($response->serverError()) {
            return to_route('profile.profile')
                ->withError('Terdapat kesalahan pada internal SIMPEG, silahkan coba beberapa saat lagi');
        }
    }


    public function sendDecree(Request $request)
    {
        try {
            $nip = Session::get(
                'nip_pegawai',
                Arr::get($this->getCache('user_' . auth()->id()), 'employee.id')
            );

            $response = Http::get(Config::get('services.kemenag.file_decree.endpoint') . '/dokumen/' . $nip);
            $data = $response->object();

            if ($response->successful()) {
                Log::info(['data' => $data]);
                if (is_object($data) && isset($data->message)) {
                    Log::info('masuk error yang ada message');
                    return $this->oops($data->message, 400);
                } elseif (is_array($data) && empty($data)) {
                    $lampiran = "https://docu.kemenag.go.id:9000/sso/" . $data[0]->lampiran;

                    try {
                        Mail::send('mobile.page.mail.sendSK', ['lampiran' => $lampiran], function ($message) use ($request) {
                            $message->to($request->email);
                            $message->subject('Surat Keterangan');
                        });
                    } catch (\Exception $e) {
                        Log::error($e->getMessage());
                        return $this->oops('Gagal mengirimkan email', 500);
                    }
                    Log::info('berhasil kirim');
                    return $this->ok($data);
                } else {
                    return $this->oops('Unexpected data type received.', 500);
                }
            } elseif ($response->clientError()) {
                return $this->oops($data->message);
            }
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return $this->oops('Terjadi kesalahan saat mengambil data surat.', 500);
        }
    }
}
