<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\UpdatePasswordRequest;
use App\Http\Requests\Auth\UpdateRegisteredRequest;
use App\Http\Requests\ProfileImageRequest;
use App\Models\Agama;
use App\Models\Employee;
use App\Models\Pegawai;
use App\Models\Registered;
use App\Models\User;
use App\Traits\Redis;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class ProfileController extends Controller
{
    use Redis;

    /**
     * Display a listing of the resource.
     *
     * @return  View
     */
    public function index(): View
    {
        Carbon::setLocale('id');

        $title = "Registered Profile";
        $currentDate = Carbon::now()->translatedFormat('l, d F Y');

        $level = User::findOrFail(auth()->id())->level;

        if ($level == 'pegawai') {
            $user = Pegawai::where('id', Auth::user()->pegawai_id)->first();

            if (!$user) {
                $user = Employee::select('id_employee as nip')->where('user_id', Auth::user()->id)->first();
            }
        } else {
            $user = Registered::query()
                ->where('id', Auth::user()->registered_id)
                ->first();
        }

        return view(
            'mobile.page.profile.index',
            compact('title', 'user', 'level', 'currentDate')
        );
    }

    /**
     * Diplay a user detail profile
     *
     * @return  View
     */
    public function profile_detail(): View
    {
        $title = "Profile";

        $level = User::findOrFail(auth()->id())->level;

        if ($level == 'pegawai') {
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

            return view('mobile.page.profile.identitas-diri-pegawai', compact('title', 'user', 'dataProfile', 'level'));
        } else {
            $user = Registered::query()
                ->where('id', Auth::user()->registered_id)
                ->with(['profesi', 'pendidikan', 'golongan', 'pangkat'])
                ->first();

            $listAgama = Agama::query()
                ->where('status_publish', 1)
                ->get();

            return view(
                'mobile.page.profile.identitas-diri',
                compact('title', 'user', 'listAgama', 'level')
            );
        }
    }

    /**
     * Display a change password
     *
     * @return  View
     */
    public function index_password(): View
    {
        $title = "Password";

        $user = Registered::query()
            ->where('id', Auth::user()->registered_id)
            ->first();

        return view(
            'mobile.page.profile.password',
            compact('title', 'user')
        );
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param   Request           $request
     * @param   integer            $id
     *
     * @return  RedirectResponse
     */
    public function update(UpdateRegisteredRequest $request): RedirectResponse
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

            return redirect()
                ->back()
                ->withSuccess('Perubahan Data Berhasil !');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::debug($e);

            return redirect()
                ->back()
                ->withError('Data gagal diubah!');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }


    /**
     * Update the password of a user
     *
     * @return  RedirectResponse
     */
    public function update_password(UpdatePasswordRequest $request): RedirectResponse
    {
        DB::beginTransaction();

        try {
            $request->validated();

            $user = User::query()
                ->findOrFail(auth()->id());

            if (Hash::check($request->password, $user->password)) {
                $user->update([
                    'password' => bcrypt($request->new_password)
                ]);

                DB::commit();

                return redirect()
                    ->back()
                    ->withSuccess('Password berhasil diubah!');
            } else {
                DB::rollBack();

                return redirect()
                    ->back()
                    ->withError('Password gagal diubah, Password lama anda tidak sesuai!');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            Log::debug($e);

            return redirect()
                ->back()
                ->withError('Password gagal diubah!');
        }
    }

    public function update_image_profile(ProfileImageRequest $request): JsonResponse
    {
        DB::beginTransaction();

        try {
            $request->validated();

            $user = User::query()
                ->findOrFail(auth()->id());

            if ($user->image_profile) {
                removeFile($user->image_profile);
            }

            if ($request->hasFile('image_profile')) {
                $data['image_profile'] = uploadFile('image_profile', $request->file('image_profile'), 'image_profile');

                $user->update($data);

                DB::commit();

                return $this->ok(null, 'Berhasil merubah foto profile');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            Log::debug($e);

            return $this->oops('Gagal merubah foto profile');
        }
    }
}
