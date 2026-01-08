<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisteredRequest;
use App\Models\TMappingServer;
use App\Models\User;
use App\Repositories\AgamaRepository;
use App\Repositories\PegawaiRepository;
use App\Repositories\RegisteredRepository;
use App\Repositories\UserRepository;
use App\Traits\Redis;
use App\Traits\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class AuthenticationController extends Controller
{
    use Response;
    use Redis;

    private $registered;
    private $user;
    private $agama;
    private $pegawai;

    /**
     * Repository constructor.
     * define repository as variable
     *
     * @param RegisteredRepository $registered
     * @param UserRepository $user
     * @param AgamaRepository $agama
     * @param PegawaiRepository $pegawai
     * @return mixed
     */
    public function __construct(
        RegisteredRepository $registered,
        UserRepository $user,
        AgamaRepository $agama,
        PegawaiRepository $pegawai
    ) {
        $this->registered = $registered;
        $this->user = $user;
        $this->agama = $agama;
        $this->pegawai = $pegawai;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $title = "login";
        if (!Auth::guest()) {
            return redirect()->to(url('profile'));
        } else {
            return view('mobile.page.login', compact("title"));
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index_pegawai()
    {
        $title = "login";
        if (!Auth::guest()) {
            return redirect()->to(url('profile'));
        } else {
            return view('mobile.page.login', compact("title"));
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse|mixed
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string', 'max:50'],
        ]);

        $userQuery = User::query();
        $getUser = $userQuery->where('email', $request->email)->first();

        if ($getUser && $getUser->level != 'pegawai') {
            return $this->handleRegularLogin($request->email, $request->password);
        } else {
            if (filter_var($request->email, FILTER_VALIDATE_EMAIL)) {
                return $this->responseJson(
                    false,
                    'Akun anda tidak ditemukan dalam catatan kami, silahkan untuk registrasikan akun terlebih dahulu',
                );
            } else {
                $endpoint = $this->getCachedEndpoint($request->email);

                if ($endpoint != null) {
                    return $this->handlePegawaiLogin($endpoint, $request->email, $request->password);
                } else {
                    return $this->responseJson(
                        false,
                        'Mohon maaf, NIP Anda tidak ditemukan dalam catatan kami. Harap periksa kembali informasi akun Anda atau hubungi admin untuk mendapatkan akses akun.'
                    );
                }
            }
        }
    }

    /**
     * Get Cached Endpoint From Redis
     *
     * @param   string $email
     *
     * @return  mixed
     */
    private function getCachedEndpoint($email)
    {
        if ($this->checkCache('endpoint_' . $email)) {
            $endpoint = $this->getCache('endpoint_' . $email);
        } else {
            $endpoint = TMappingServer::where('nip', $email)
                ->first();

            $this->cache('endpoint_' . $email, $endpoint);
        }

        return $endpoint;
    }

    /**
     * Handle Pegawai Login
     *
     * @param   string $endpoint
     * @param   string $email
     * @param   string $password
     *
     * @return  ResponseJson
     */
    private function handlePegawaiLogin($endpoint, $email, $password)
    {
        $responseSimpegMobile = Http::asForm()->post($endpoint->SERVER . "/mobile/auth/login", [
            'nip' => $email,
            'password' => $password,
        ]);

        $data = json_decode($responseSimpegMobile->getBody());

        if ($responseSimpegMobile->getStatusCode() == 200) {

            if (!isset($data->user)) {
                return $this->responseJson(
                    false,
                    'Mohon maaf, terjadi kesalahan saat mengambil data dari SIMPEG , silahkan coba lagi.'
                );
            }

            $user = User::firstOrCreate([
                'akun' => $data->user->id,
                'level' => 'pegawai'
            ], [
                'name' => $data->user->name,
                'email' => $data->user->id,
                'password' => bcrypt($password),
            ]);

            $user->employee()->updateOrCreate([
                'id_employee' => $data->user->id,
            ], [
                'fullname' => $data->user->name,
                'password' => Crypt::encrypt($password),
            ]);

            $user->update([
                'name' => $data->user->name,
                'password' => bcrypt($password)
            ]);

            Auth::login($user);

            Session::put('token_pegawai', $data->token);
            Session::put('nama_pegawai', $data->user->name);
            Session::put('nip_pegawai', $data->user->id);
            Session::put('latitude_satker', $data->user->lat);
            Session::put('longitude_satker', $data->user->lon);

            DB::commit();

            return $this->responseJson(
                true,
                'Berhasil Login',
                $data
            );
        } elseif ($responseSimpegMobile->getStatusCode() == 409) {
            return $this->responseJson(
                false,
                json_decode($responseSimpegMobile->body())->message
            );
        } else {
            return $this->responseJson(
                false,
                'Mohon maaf, terjadi kesalahan saat mengambil data dari simpeg , silahkan coba lagi.'
            );
        }
    }

    /**
     * Handle Regular Login
     *
     * @param   string $email
     * @param   string $password
     *
     * @return  ResponseJson
     */
    private function handleRegularLogin($email, $password)
    {
        $credentials = [
            'email' => $email,
            'password' => $password
        ];

        if (Auth::attempt($credentials)) {
            return $this->responseJson(
                true,
                'Berhasil Login',
            );
        }

        return $this->responseJson(
            false,
            'Email atau kata sandi yang Anda masukkan tidak cocok dengan catatan kami. silakan periksa dan coba lagi',
        );
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function register()
    {
        $title = "Register";
        $listAgama = $this->agama->list('nama_agama');
        if (!Auth::guest()) {
            return redirect()->to(url('profile'));
        } else {
            return view('mobile.page.daftar', compact("title", "listAgama"));
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  RegisteredRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store_register(RegisteredRequest $request)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated) {
            $registered = $this->registered->create($validated);

            $this->user->create([
                'akun' => $request->email,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'level' => 'registered',
                'registered_id' => $registered->id
            ]);
        });

        return redirect()->route('public.login')->withSuccess('Berhasil Mendaftar Akun!');
    }

    /**
     * Log the user out of the application.
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/home');
    }
}
