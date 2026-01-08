<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Repositories\PegawaiRepository;
use App\Repositories\UserRepository;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class SSOController extends Controller
{
    private $user;
    private $pegawai;

    /**
     * Repository constructor.
     * define repository as variable
     * 
     * @param UserRepository $user
     * @param PegawaiRepository $pegawai
     * @return mixed
     */
    public function __construct(
        UserRepository $user,
        PegawaiRepository $pegawai
    ) {
        $this->user  = $user;
        $this->pegawai  = $pegawai;
    }

    public function login()
    {
        if (!Auth::guest()) {
            return redirect()->to(url('profile'));
        } else {
            $signUrl = config('services.sso.sign') . '/signin?appid=' . config('services.sso.key');
            return redirect()->to($signUrl);
        }
    }

    public function callback()
    {
        $verifyUrl  = config('services.sso.endpoint') . '/verify';
        $token      = request()->get('token');
        $response   = Http::withToken($token)->post($verifyUrl);
        $statusCode = $response->getStatusCode();
        $data       = json_decode($response, true);

        if ($statusCode !== 200) {
            throw new Exception("Coba beberapa saat lagi.", 1);
        }

        $pegawaiKemenag = $data['pegawai'];
        if ($pegawaiKemenag == null) {
            throw new Exception("Coba beberapa saat lagi.", 1);
        }

        DB::beginTransaction();
        try {

            // Create or Update new pegawai
            $pegawai = $this->pegawai->findBy('nip', $pegawaiKemenag['NIP']);
            if (is_null($pegawai)) {
                $pegawai = $this->pegawai->create([
                    'nip'   => $pegawaiKemenag['NIP'],
                    'nip_lama' => $pegawai['NIP_LAMA'] ?? null,
                    'nama' => $pegawaiKemenag['NAMA'],
                    'jabatan' => $pegawaiKemenag['JABATAN'] ?? null,
                    'full_jabatan' => $pegawaiKemenag['FULL_JABATAN'] ?? null,
                    'pangkat' => $pegawaiKemenag['PANGKAT'] ?? null,
                    'golongan' => $pegawaiKemenag['GOLONGAN'] ?? null,
                    'kode_satker_1' => $pegawaiKemenag['KODE_SATKER_1'] ?? null,
                    'satker_1' => $pegawaiKemenag['SATKER_1'] ?? null,
                    'kode_satker_2' => $pegawaiKemenag['KODE_SATKER_2'] ?? null,
                    'satker_2' => $pegawaiKemenag['SATKER_2'] ?? null,
                    'kode_satker_3' => $pegawaiKemenag['KODE_SATKER_3'] ?? null,
                    'satker_3' => $pegawaiKemenag['SATKER_3'] ?? null,
                    'kode_satker_4' => $pegawaiKemenag['KODE_SATKER_4'] ?? null,
                    'satker_4' => $pegawaiKemenag['SATKER_4'] ?? null,
                    'kode_satker_5' => $pegawaiKemenag['KODE_SATKER_5'] ?? null,
                    'satker_5' => $pegawaiKemenag['SATKER_5'] ?? null,
                    'no_hp' => $pegawaiKemenag['NO_HP'] ?? null,
                    'email' => $pegawaiKemenag['EMAIL'] ?? null,
                    'satket_kelola' => $pegawaiKemenag['SATKET_KELOLA'] ?? null,
                    'photo_url' => $pegawaiKemenag['PHOTO_LARGE'] ?? null,
                ]);
            } else {
                $this->pegawai->update([
                    'nip' => $pegawaiKemenag['NIP'],
                    'nip_lama' => $pegawai['NIP_LAMA'] ?? null,
                    'nama' => $pegawaiKemenag['NAMA'],
                    'jabatan' => $pegawaiKemenag['JABATAN'] ?? null,
                    'full_jabatan' => $pegawaiKemenag['FULL_JABATAN'] ?? null,
                    'pangkat' => $pegawaiKemenag['PANGKAT'] ?? null,
                    'golongan' => $pegawaiKemenag['GOLONGAN'] ?? null,
                    'kode_satker_1' => $pegawaiKemenag['KODE_SATKER_1'] ?? null,
                    'satker_1' => $pegawaiKemenag['SATKER_1'] ?? null,
                    'kode_satker_2' => $pegawaiKemenag['KODE_SATKER_2'] ?? null,
                    'satker_2' => $pegawaiKemenag['SATKER_2'] ?? null,
                    'kode_satker_3' => $pegawaiKemenag['KODE_SATKER_3'] ?? null,
                    'satker_3' => $pegawaiKemenag['SATKER_3'] ?? null,
                    'kode_satker_4' => $pegawaiKemenag['KODE_SATKER_4'] ?? null,
                    'satker_4' => $pegawaiKemenag['SATKER_4'] ?? null,
                    'kode_satker_5' => $pegawaiKemenag['KODE_SATKER_5'] ?? null,
                    'satker_5' => $pegawaiKemenag['SATKER_5'] ?? null,
                    'no_hp' => $pegawaiKemenag['NO_HP'] ?? null,
                    'email' => $pegawaiKemenag['EMAIL'] ?? null,
                    'satket_kelola' => $pegawaiKemenag['SATKET_KELOLA'] ?? null,
                    'photo_url' => $pegawaiKemenag['PHOTO_LARGE'] ?? null,
                ], $pegawai->id);
            }

            // Create or Update new user
            $user = $this->user->findBy('pegawai_id', $pegawai->id);
            if (is_null($user)) {
                $user = $this->user->create([
                    'akun' => $pegawai->nip,
                    'email' => $pegawai->nip,
                    'password' => bcrypt(rand(100000, 999999)),
                    'pegawai_id' => $pegawai->id,
                    'level' => 'pegawai',
                ]);
            } else {
                $user = $this->user->update([
                    'akun' => $pegawai->nip,
                    'email' => $pegawai->nip,
                ], $user->id);
            }

            Auth::loginUsingId($user->id);

            DB::commit();
            return redirect('/dashboard');
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            return redirect('/login')->withError('Coba beberapa saat lagi.');
        }
    }
}
