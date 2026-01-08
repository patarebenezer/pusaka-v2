<?php

namespace App\Http\Controllers\Registered;

use App\Http\Controllers\Controller;
use App\Models\HajiPintar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\t_history_pengajuan_layanan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;

class PendaftaranHajiController extends Controller
{
    private $endpoint;
    private $keyEndpoint;
    private $statusUploadFile;
    private $statusPengajuan;
    private $history_pengajuan_layanan;

    public function __construct(t_history_pengajuan_layanan $history_pengajuan_layanan)
    {
        $this->history_pengajuan_layanan = $history_pengajuan_layanan;
        $this->middleware(function ($request, $next) {

            $this->endpoint = config('services.haji_pintar_pusaka.endpoint');
            $this->keyEndpoint = config('services.haji_pintar_pusaka.key');

            $this->statusUploadFile = [
                138 => [
                    'name' => 'Belum Diupload',
                    'color' => '#FFE8E8',
                ],
                139 => [
                    'name' => 'Diajukan',
                    'color' => '#FFF3D0',
                ],
                140 => [
                    'name' => 'Dikembalikan',
                    'color' => '#DAEDFF',
                ],
                141 => [
                    'name' => 'Disetujui',
                    'color' => '#D7EEE7',
                ],
            ];

            $this->statusPengajuan = [
                144 => 'Draft',
                143 => 'Belum Mengajukan',
                147 => 'Disetujui',
                145 => 'Diproses',
                146 => 'Diperbaiki',
                148 => 'Ditolak',
                150 => 'Dikembalikan KASI',
            ];

            $afterLogin = [
                'public.pendaftaran_haji.list_menu',
                'public.pendaftaran_haji.cek_validasi',
                'public.pendaftaran_haji.post_cek_validasi',
                'public.pendaftaran_haji.dokumen_pendaftaran',
                'public.pendaftaran_haji.post_dokumen_pendaftaran',
                'public.pendaftaran_haji.upload_dokumen',
                'public.pendaftaran_haji.get_dokumen',
                'public.pendaftaran_haji.post_upload_dokumen',
                'public.pendaftaran_haji.post_ajukan_dokumen',
                'public.pendaftaran_haji.status_pendaftaran',
            ];

            if (in_array(request()->route()->getName(), $afterLogin)) {
                //cek session token login jika tidak ada redirect ke login
                if (!session()->has('pendaftaran_haji.token')) {
                    return redirect()->route('public.pendaftaran_haji.login');
                }
            }

            $register = [
                'public.pendaftaran_haji.registrasi_jamaah',
                'public.pendaftaran_haji.post_registrasi_jamaah',
            ];

            if (in_array(request()->route()->getName(), $register)) {
                //cek session pendaftaran haji jika tidak ada redirect ke cek registrasi
                if (!$request->session()->has('pendaftaran_haji')) {
                    return redirect()->route('public.pendaftaran_haji.cek_registrasi');
                }
            }

            return $next($request);
        });
    }

    /**
     * List Akun yang sudah pernah login
     *
     * @return  View
     */
    public function listAkun(Request $request)
    {
        $title = 'Hubungkan Akun Pendaftaran Haji';
        $request->session()->forget('pendaftaran_haji');
        $akun = HajiPintar::where('user_id', auth()->user()->id)->get();
        return view('mobile.page.keagamaan.islam.pendaftaran_haji.list_akun', compact('title', 'akun'));
    }

    public function hubungkan(Request $request)
    {
        $data = HajiPintar::find($request->id);
        if (isset($data)) {
            try {
                $decrypted = Crypt::decryptString($data->password);
                $request->merge([
                    'email' => $data->email,
                    'password' => $decrypted
                ]);
            } catch (DecryptException $e) {
                //
            }
            return $this->postLogin($request);
        }

        return $this->oops('Data Tidak Ditemukan');
    }

    /**
     * Login Akun Pendaftaran Haji
     *
     * @return  View
     */
    public function login(Request $request)
    {
        $title = 'Login Akun Pendaftaran Haji';
        return view('mobile.page.keagamaan.islam.pendaftaran_haji.login', compact('title'));
    }

    /**
     * submit Login akun pendaftaran haji
     *
     * @param   Request  $request
     *
     * @return  \Illuminate\Http\JsonResponse
     */
    public function postLogin(Request $request)
    {
        $response = Http::withHeaders([
            'x-key' => $this->keyEndpoint,
            'Content-Type' => 'application/json'
        ])->post("$this->endpoint/pusaka/login", [
            "userid" => $request->email,
            "password" => $request->password
        ]);

        $body = json_decode($response->body());

        if ($response->successful()) {
            if ($body->RC == '02') {
                return $this->oops($body);
            } else {
                //store session akun haji pintar
                $request->session()->put('pendaftaran_haji', [
                    'token' => $body->row->token,
                    'no_validasi' => $body->row->no_validasi,
                    'email' => $request->email
                ]);

                $hajiPintar = HajiPintar::where('user_id', auth()->user()->id)
                    ->where('no_validasi', $body->row->no_validasi)
                    ->first();
                if (isset($hajiPintar)) {
                    $hajiPintar->update([
                        'user_id' => auth()->user()->id,
                        'no_validasi' => $body->row->no_validasi,
                        'name' => $body->row->user_desc,
                        'kategori' => $body->row->kategori,
                        'email' => $request->email,
                        'password' => Crypt::encryptString($request->password),
                        // 'temp_password' => $request->password,
                        // 'token' => $body->row->token,
                    ]);
                } else {
                    HajiPintar::create([
                        'user_id' => auth()->user()->id,
                        'no_validasi' => $body->row->no_validasi,
                        'name' => $body->row->user_desc,
                        'kategori' => $body->row->kategori,
                        'email' => $request->email,
                        'password' => Crypt::encryptString($request->password),
                        // 'temp_password' => $request->password,
                        // 'token' => $body->row->token,
                    ]);
                }

                return $this->ok($body, '', $response->status());
            }
        } else {
            return $this->oops($body, $response->status());
        }
    }


    /**
     * Beranda Haji Pintar
     *
     * @return  View
     */
    public function listMenu()
    {
        $title = 'List Menu Haji Pintar';
        return view('mobile.page.keagamaan.islam.pendaftaran_haji.after_login.list_menu', compact('title'));
    }

    /**
     * Cek validasi (after login)
     *
     * @param   String  $next_route  [$next_route redirect route next]
     *
     * @return  View
     */
    public function cekValidasi($next_route)
    {
        $title = 'Cek Validasi';
        return view('mobile.page.keagamaan.islam.pendaftaran_haji.after_login.cek_validasi', compact('title', 'next_route'));
    }

    /**
     * Post Cek validasi (after login)
     *
     *  @param   Request  $request
     *
     * @return  \Illuminate\Http\JsonResponse
     */
    public function postCekValidasi(Request $request)
    {
        $response = Http::withHeaders([
            'x-access-key' => $request->session()->get('pendaftaran_haji.token'),
            'Content-Type' => 'application/json'
        ])->post("$this->endpoint/pusaka/get/list_va", [
            "no_validasi" => $request->no_validasi
        ]);

        $body = json_decode($response->body());

        if ($response->successful()) {
            return $this->ok($body, '', $response->status());
        } else {
            return $this->oops($body, $response->status());
        }
    }

    /**
     * List Dokumen Pendaftaran
     *
     * @return  View
     */
    public function dokumenPendaftaran()
    {
        $title = 'Dokumen Pendaftaran';
        $statusUploadFile = $this->statusUploadFile;
        $statusPengajuan = $this->statusPengajuan;
        return view('mobile.page.keagamaan.islam.pendaftaran_haji.after_login.dokumen.dokumen_pendaftaran', compact('title', 'statusUploadFile', 'statusPengajuan'));
    }

    /**
     * Get API List Dokumen Pendaftaran
     *
     * @return  \Illuminate\Http\JsonResponse
     */
    public function postDokumenPendaftaran(Request $request)
    {
        $response = Http::withHeaders([
            'x-access-key' => $request->session()->get('pendaftaran_haji.token'),
            'Content-Type' => 'application/json'
        ])->post("$this->endpoint/pusaka/upload/get/dokumen_pendaftaran", [
            "no_validasi" => $request->session()->get('pendaftaran_haji.no_validasi'),
            "username" => $request->session()->get('pendaftaran_haji.email'),
        ]);

        $body = json_decode($response->body());

        if ($response->successful()) {
            if (isset($body->Data)) {
                //push session pendaftaran haji
                $request->session()->push('pendaftaran_haji.status_haji', $body->Data[0]->S_HAJI);
            }
            return $this->ok($body, '', $response->status());
        } else {
            return $this->oops($body, $response->status());
        }
    }

    public function uploadDokumen($type, $statusUploadFile)
    {
        $title = $type;
        switch ($type) {
            case 'S_FOTO':
                $title = 'Pas Foto';
                break;

            case 'S_NIK':
                $title = 'KTP';
                break;

            case 'S_SELFIE':
                $title = 'Selfie/Verifikasi Wajah + KTP';
                break;

            case 'S_KK':
                $title = 'Kartu Keluarga';
                break;

            case 'S_IJAZAH_AKTA':
                $title = 'Ijazah Akta';
                break;

            case 'S_BUKTI_BAYAR':
                $title = 'Bukti Pembayaran';
                break;

            default:
                $title = 'tidak ditemukan';
                break;
        }

        if (!in_array($statusUploadFile, array_keys($this->statusUploadFile))) {
            return redirect()->back();
        }

        $type = str_replace('S_', '', $type);
        return view('mobile.page.keagamaan.islam.pendaftaran_haji.after_login.dokumen.upload_dokumen', compact('title', 'type', 'statusUploadFile'));
    }

    /**
     * Get Dokumen
     *
     * @param   Request  $request
     *
     * @return  [type]             [return description]
     */
    public function getDokumen(Request $request)
    {
        $tipeFile = $request->tipe_file;
        $noRegistrasi = $request->session()->get('pendaftaran_haji.no_validasi');

        $response = Http::withHeaders([
            'x-access-key' => $request->session()->get('pendaftaran_haji.token'),
        ])->get("$this->endpoint/pusaka/download/$tipeFile/$noRegistrasi");

        $body = json_decode($response->body());

        if ($response->successful()) {
            $data = $response->body();
            $base64 = 'data:image/*;base64,' . base64_encode($data);
            return $base64;
            // return $this->ok($body, '', $response->status());
        } else {
            return $this->oops($body, $response->status());
        }
    }

    /**
     * Upload Dokumen Pendaftaran
     *
     * @return  \Illuminate\Http\JsonResponse
     */
    public function postUploadDokumen(Request $request)
    {
        $response = Http::withHeaders([
            'x-access-key' => $request->session()->get('pendaftaran_haji.token')
        ])
            ->attach(
                'upload',
                file_get_contents($request->upload),
                "tipe_upload_" . $request->session()->get('pendaftaran_haji.no_validasi') . "." . $request->upload->getClientOriginalExtension()
            )
            ->post("$this->endpoint/pusaka/upload/dokumen_pendaftaran", [
                "no_validasi" => $request->session()->get('pendaftaran_haji.no_validasi'),
                "username" => $request->session()->get('pendaftaran_haji.email'),
                "tipe_upload" => $request->tipe_upload,

                // "no_validasi" => "45118122854803281411",
                // "username" => 'tes7@gmail.com'
            ]);

        $body = json_decode($response->body());

        if ($response->successful()) {
            return $this->ok($body, '', $response->status());
        } else {
            return $this->oops($body, $response->status());
        }
    }

    /**
     * Ajukan Pendaftaran Dokumen
     *
     * @return  \Illuminate\Http\JsonResponse
     */
    public function postAjukanDokumen(Request $request)
    {
        $response = Http::withHeaders([
            'x-access-key' => $request->session()->get('pendaftaran_haji.token'),
            'Content-Type' => 'application/json'
        ])->post("$this->endpoint/pusaka/upload/ajukan/dokumen_pendaftaran", [
            "no_validasi" => $request->session()->get('pendaftaran_haji.no_validasi'),
            "username" => $request->session()->get('pendaftaran_haji.email'),
            "s_haji" => $request->session()->get('pendaftaran_haji.status_haji'),

            // "no_validasi" => "45118122854803281411",
            // "username" => 'tes7@gmail.com'
        ]);

        $body = json_decode($response->body());

        if ($response->successful()) {
            // Tambah ke history
            $dataHistory = [
                'user_id' => Auth::user()->id,
                'no_referensi_pengajuan' => $request->session()->get('pendaftaran_haji.no_validasi'),
                'registered_app' => 'haji',
                'registered_at' => now()
            ];

            $this->history_pengajuan_layanan->create($dataHistory);

            return $this->ok($body, '', $response->status());
        } else {
            return $this->oops($body, $response->status());
        }
    }

    /**
     * Status Pendaftaran
     *
     * @return  View
     */
    public function statusPendaftaran()
    {
        $title = 'Status Pendaftaran';
        $statusUploadFile = $this->statusUploadFile;
        $statusPengajuan = $this->statusPengajuan;
        return view('mobile.page.keagamaan.islam.pendaftaran_haji.after_login.status_pendaftaran', compact('title', 'statusUploadFile', 'statusPengajuan'));
    }

    /**
     * Cek registrasi jamaah
     *
     * @return  View
     */
    public function cekRegistrasi(Request $request)
    {
        $request->session()->forget('pendaftaran_haji');
        $title = 'Cek Registrasi Jamaah';
        return view('mobile.page.keagamaan.islam.pendaftaran_haji.cek_registrasi', compact('title'));
    }

    /**
     * Post Cek regitrasi jamaah
     *
     * @param   Request  $request  [$request description]
     *
     * @return  \Illuminate\Http\JsonResponse
     */
    public function postCekRegistrasi(Request $request)
    {
        $response = Http::withHeaders([
            'x-key' => $this->keyEndpoint,
            'Content-Type' => 'application/json'
        ])->post("$this->endpoint/pusaka/cekRegistrasi", [
            "no_validasi" => $request->no_validasi,
            "nik" => $request->nik
        ]);

        $body = json_decode($response->body());

        if ($response->successful()) {
            if (isset($body->Data)) {
                //store session pendaftaran haji untuk value register jamaah
                $request->session()->put('pendaftaran_haji', [
                    'no_validasi' => $body->Data[0]->NO_REGISTRASI,
                    'nik' => $body->Data[0]->NO_KTP,
                    'kd_porsi' => $body->Data[0]->KD_PORSI,
                ]);
            }
            return $this->ok($body, '', $response->status());
        } else {
            return $this->oops($body, $response->status());
        }
    }

    /**
     * Registrasi Jamaah setelah cek registrasi
     *
     * @return  View
     */
    public function registrasiJamaah()
    {
        $title = 'Registrasi Jamaah';
        return view('mobile.page.keagamaan.islam.pendaftaran_haji.registrasi_jamaah', compact('title'));
    }

    /**
     * Post Registrasi Jamaah
     *
     * @param   Request  $request  [$request description]
     *
     * @return  \Illuminate\Http\JsonResponse
     */
    public function postRegistrasiJamaah(Request $request)
    {
        $response = Http::withHeaders([
            'x-key' => $this->keyEndpoint,
            'Content-Type' => 'application/json'
        ])->post("$this->endpoint/pusaka/registrasiJamaah", $request->all());

        $body = json_decode($response->body());

        if ($response->successful()) {
            return $this->ok($body, '', $response->status());
        } else {
            return $this->oops($body, $response->status());
        }
    }
}
