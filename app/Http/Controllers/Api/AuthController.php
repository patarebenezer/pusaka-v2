<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\UpdateRegisteredRequest;
use App\Http\Requests\UpdateOauthRequest;
use App\Models\OauthToken;
use App\Models\Registered;
use App\Models\User;
use App\Traits\Redis;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    use Redis;
    /**
     * Summary of login
     *
     *  @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse|mixed
     */
    public function login(Request $request)
    {
        $rules = [
            'email' => ['required', 'string', 'max:50',],
            'password' => ['required', 'string', 'min:6', 'max:50'],
        ];

        $attributes = [
            'email' => __('Email / NIP'),
        ];

        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {

            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $user = User::query()
            ->where('email', $request->email)
            ->first();

        if ($user && $user->level == 'pegawai') {
            $response = Http::asForm()->post($user->mappingServer->SERVER . '/mobile/auth/login', [
                'nip' => $request->email,
                'password' => $request->password,
            ]);

            if ($response->successful()) {
                $data = json_decode($response->getBody());

                $userExists = User::firstOrCreate([
                    'akun' => $data->user->id,
                    'level' => 'pegawai'
                ], [
                    'name' => $data->user->name,
                    'email' => $data->user->id,
                    'password' => bcrypt($request->password),
                ]);

                $user->employee()->updateOrCreate([
                    'id_employee' => $data->user->id,
                ], [
                    'fullname' => $data->user->name,
                    'password' => Crypt::encrypt($request->password),
                ]);

                $userExists->update([
                    'name' => $data->user->name,
                    'password' => bcrypt($request->password)
                ]);

                $token = $user->createToken($request->email)->plainTextToken;

                $this->cache('user_' . $user->id, [
                    'email' => $request->email,
                    'password' => $request->password,
                    'token' => $token,
                    'employee' => [
                        'token' => $data->token,
                        'id' => $data->user->id,
                        'name' => $data->user->name,
                        'lat' => $data->user->lat,
                        'long' => $data->user->lon,
                    ]
                ]);

                return response()->json([
                    'status' => true,
                    'message' => 'Anda berhasil masuk',
                    'data' => [
                        'expires_at' => now()->addDays(1)->timestamp,
                        'token' => $token,
                        'level' => $user->level,
                        'user' => [
                            'id' => $user->id,
                            'sessionId' => Crypt::encryptString($user->id)
                        ],
                        'employee' => [
                            'token' => $data->token,
                            'id' => $data->user->id,
                            'name' => $data->user->name,
                            'lat' => $data->user->lat,
                            'long' => $data->user->lon,
                        ]
                    ]
                ], Response::HTTP_OK);
            } else {

                return response()->json([
                    'status' => false,
                    'message' => 'mohon maaf, terjadi kesalahan saat mengambil data dari simpeg , silahkan coba lagi.'
                ], $response->status());
            }
        } elseif (
            $user && (
                $user->level == 'registered' ||
                $user->level == 'satker' ||
                $user->level == 'admin'
            )
        ) {
            if (Hash::check($request->password, $user->password)) {

                $token = $user->createToken($request->email)->plainTextToken;

                $this->cache('user_' . $user->id, [
                    'email' => $request->email,
                    'password' => $request->password,
                    'token' => $token,
                ]);

                return response()->json([
                    'status' => true,
                    'message' => 'Anda berhasil masuk',
                    'data' => [
                        'expires_at' => now()->addDays(1)->timestamp,
                        'token' => $token,
                        'level' => $user->level,
                        'user' => [
                            'id' => $user->id,
                            'sessionId' => Crypt::encryptString($user->id)
                        ]
                    ]
                ], Response::HTTP_OK);
            } else {

                return response()->json([
                    'status' => false,
                    'message' => __('auth.failed')
                ], Response::HTTP_NOT_ACCEPTABLE);
            }
        } else {

            return response()->json([
                'status' => false,
                'message' => 'Akun anda tidak ada dalam catatan kami, silahkan untuk registrasikan akun terlebih dahulu'
            ], Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_lengkap' => ['required', 'string'],
            'email' => ['required', 'email', 'exists:users,email'],
            'password' => ['required', 'string'],
            'confirmpassword' => ['required', 'string']
        ]);

        if ($validator->fails()) {
            return $this->oops($validator->errors());
        }

        DB::beginTransaction();

        try {

            if ($request->password != $request->confirmpassword) {
                return $this->oops('Confirmasi Password Berbeda!');
            }

            $registered = Registered::create($request->except(['password', 'confirmpassword']));

            User::create([
                'akun' => $request->email,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'level' => 'registered',
                'registered_id' => $registered->id
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Berhasil Mendaftar Akun!'
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::debug($e);

            return response()->json([
                'message' => 'Registrasi Akun Baru gagal!'
            ], Response::HTTP_OK);
        }
    }

    /**
     * Summary of me
     *
     * @return \Illuminate\Http\JsonResponse|mixed
     */
    public function me()
    {
        $data = User::query()
            ->select([
                'id',
                'registered_id',
                'satker_id',
                'email',
                'level',
                'created_at',
                'updated_at',
            ])
            ->when(auth()->user()->level == 'satker', function ($q) {

                return $q->with('satker:id,nama_satker');
            })
            ->when(auth()->user()->level == 'registered', function ($q) {

                return $q
                    ->with([
                        'register' => function ($q) {
                            return $q->select([
                                'id',
                                'agama_id',
                                'pendidikan_id',
                                'golongan_id',
                                'pangkat_id',
                                'profesi_id',
                                'nik',
                                'nama_lengkap',
                                'jenis_kelamin',
                                'email',
                                'no_hp',
                                'tempat_lahir',
                                'tanggal_lahir',
                                'alamat',
                                'disabilitas',
                                'is_asn'
                            ]);
                        },
                        'register.agama:id,nama_agama',
                        'register.pendidikan:id,nama_pendidikan',
                        'register.golongan:id,nama_golongan',
                        'register.pangkat:id,nama_pangkat',
                        'register.profesi:id,nama_profesi',
                    ]);
            })
            ->find(auth()->id());

        return response()->json([
            'status' => true,
            'data' => $data,
        ], Response::HTTP_OK);
    }

    /**
     * Summary of logout
     *
     * @return \Illuminate\Http\JsonResponse|mixed
     */
    public function logout()
    {
        User::findOrFail(auth()->id())->tokens()->delete();
        $this->delCache('user_' . auth()->id());

        return response()->json([
            'status' => true,
            'message' => 'Anda berhasil keluar'
        ], Response::HTTP_OK);
    }

    /**
     * Summary of refreshToken
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse|mixed
     */
    public function refreshToken(Request $request)
    {
        $user = $request->user();
        $user->currentAccessToken()->delete();

        $tokenName = ($user == 'pegawai') ? $user->nip : $user->email;
        $token = $user->createToken($tokenName)->plainTextToken;

        return response()->json([
            'status' => true,
            'data' => [
                'expires_at' => now()->addDays(1)->timestamp,
                'token' => $token,
                'level' => $user->level,
            ]
        ], Response::HTTP_OK);
    }

    /**
     * Summary of update
     *
     * @param \App\Http\Requests\Auth\UpdateRegisteredRequest $request
     * @return \Illuminate\Http\JsonResponse|mixed
     */
    public function update(UpdateRegisteredRequest $request)
    {
        DB::beginTransaction();

        try {

            $registeredUser = Registered::query()
                ->findOrFail(auth()->user()->registered_id);

            $registeredUser->update($request->validated());

            // set the field to null, if the user is from asn to non asn and have fill the profesi id
            if ($request->is_asn == 1 && $registeredUser->profesi_id != null) {
                $registeredUser->update(['profesi_id' => null]);
            }

            // set the field to null, if the user is from asn to non asn
            if (
                $request->is_asn == 0 &&
                $registeredUser->nip != null &&
                $registeredUser->golongan_id != null &&
                $registeredUser->pangkat_id != null
            ) {
                $registeredUser->update(
                    [
                        'nip' => null,
                        'golongan_id' => null,
                        'pangkat_id' => null
                    ]
                );
            }

            User::query()
                ->findOrFail(auth()->id())
                ->update($request->safe()->only('email'));

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Profil berhasil diperbarui'
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            DB::rollback();
            Log::debug($e);

            return response()->json([
                'status' => false,
                'message' => 'Profil gagal diperbarui'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Summary of forgotPassword
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users',
        ]);

        if ($validator->fails()) {
            return $this->oops($validator->errors());
        }

        $token = Str::random(64);

        DB::table('password_resets')->insert([
            'email' => $request->email,
            'token' => $token,
            'created_at' => Carbon::now()
        ]);

        Mail::send('mobile.page.mail.forgetPassword', ['token' => $token], function ($message) use ($request) {
            $message->to($request->email);
            $message->subject('Reset Password');
        });

        return $this->ok(null, 'Kami telah mengirim email untuk tautan setel ulang kata sandi Anda!');
    }

    /**
     * Summary of updateOauth
     * @param \Illuminate\Http\Request $request
     * @return void
     */
    public function updateOauthToken(UpdateOauthRequest $request)
    {
        DB::beginTransaction();

        try {
            $registered = Registered::firstOrCreate(
                [
                    'email' => $request->email,
                ],
                [
                    'nama_lengkap' => $request->fullname,
                    'nik' => $request->id_number,
                    'no_hp' => $request->phone_number
                ]
            );

            $user = User::firstOrCreate(
                [
                    'registered_id' => $registered->id,
                    'email' => $request->email,
                ],
                [
                    'akun' => $request->fullname,
                    'level' => 'registered',
                    'password' => bcrypt($request->email),
                ]
            );

            OauthToken::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'uuid' => $request->uuid,
                ],
                [
                    'fullname' => $request->fullname,
                    'email' => $request->email,
                    'access_token' => $request->access_token,
                    'expires_in' => $request->expires_in,
                    'refresh_token' => $request->refresh_token,
                ]
            );

            DB::commit();

            return response()->json([
                'message' => 'Data berhasil diperbarui'
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            DB::rollback();
            Log::debug($e);

            return response()->json([
                'message' => 'Data gagal diperbarui'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
