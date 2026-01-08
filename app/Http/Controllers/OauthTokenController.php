<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\OauthToken;
use App\Models\Registered;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class OauthTokenController extends Controller
{
    /**
     * Direct to sso pusaka
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function redirect(Request $request)
    {
        $request->session()->put('state', $state = Str::random(40));

        $query = http_build_query([
            'client_id' => Config::get('services.sso_kemenag.client_id'),
            'redirect_uri' => Config::get('services.sso_kemenag.redirect'),
            'response_type' => 'code',
            'prompt' => 'login',
            'scope' => '*',
            'state' => $state,
        ]);

        return redirect(Config::get('services.sso_kemenag.uri') . '/oauth/authorize?' . $query);
    }

    /**
     * Callback from sso pusaka
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function callback(Request $request)
    {
        $state = $request->session()->pull('state');

        if (strlen($state) == 0 && $state !== $request->state) {
            return to_route('public.login')->withError(__('The given data was invalid.'));
        }

        $response = Http::acceptJson()
            ->contentType('application/json')
            ->post(Config::get('services.sso_kemenag.uri') . '/oauth/token', [
                'grant_type' => 'authorization_code',
                'client_id' => Config::get('services.sso_kemenag.client_id'),
                'client_secret' => Config::get('services.sso_kemenag.client_secret'),
                'redirect_uri' => Config::get('services.sso_kemenag.redirect'),
                'code' => $request->code,
            ]);

        if ($response->status() == 200) {
            $responseObject = $response->object();

            $registered = Registered::firstOrCreate(
                [
                    'email' => $responseObject->data->user->email,
                ],
                [
                    'nama_lengkap' => $responseObject->data->user->fullname,
                    'nik' => $responseObject->data->user->id_number,
                    'no_hp' => $responseObject->data->user->phone_number
                ],
            );

            $user = User::firstOrCreate(
                [
                    'registered_id' => $registered->id,
                ],
                [
                    'email' => $responseObject->data->user->email,
                    'akun' => $responseObject->data->user->fullname,
                    'level' => 'registered',
                    'password' => bcrypt($responseObject->data->user->email),
                ],
            );

            OauthToken::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'uuid' => $responseObject->data->user->uuid,
                ],
                [
                    'fullname' => $responseObject->data->user->fullname,
                    'email' => $responseObject->data->user->email,
                    'access_token' => $responseObject->access_token,
                    'expires_in' => $responseObject->expires_in,
                    'refresh_token' => $responseObject->refresh_token,
                ],
            );

            Auth::login($user);

            return to_route('profile.profile')->withSucces('Anda berhasil terhubung dengan SSO Pusaka');
        }

        Log::warning($response->json());

        return to_route('public.login')->withError('Terdapat kesalahan di SSO Pusaka');
    }
}
