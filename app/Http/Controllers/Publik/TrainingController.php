<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TrainingController extends Controller
{
    /**
     * Summary of data
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function data(Request $request): JsonResponse
    {
        $response = Http::acceptJson()
            ->get(config('services.pintar.endpoint') . '/public/pelatihan', [
                'page' => $request->integer('page') ?? 1,
                'rows' => 10,
                'keyword' => $request->search
            ]);

        if ($response->successful()) {
            $objectData = $response->object()->data;

            $html = '<div class="cart-items-wrapper">';
            $html .= '<ul class="cart-item-list">';
            foreach ($objectData as $item) {
                $html .= '<li class="single-cart-item">';

                $html .= '<div class="image">';
                $html .= '<img width="90" height="90" src="' . $item->path_thumbnail . '"  alt="image"/>';
                $html .= '</div>';

                $html .= '<div class="content">';

                $html .= '<a href="' . route('public.training.show', ['id' => $item->id]) . '">';
                $html .= '<h5 class="title">' . $item->judul_pelatihan . '</h5>';
                $html .= '<h6 class="text-secondary">' . $item->penyelenggara . '</h6>';
                $html .= '<p>' . $item->tanggal_pendaftaran . '</p>';
                $html .= '</a>';

                $html .= '</div>';

                $html .= '</li>';
            }
            $html .= '</ul>';
            $html .= '</div>';

            return response()->json([
                'data' => $html
            ], Response::HTTP_OK);
        } elseif ($response->failed()) {
            Log::error($response->body());

            return response()->json([
                'message' => $response->body()
            ], Response::HTTP_BAD_REQUEST);
        } else {
            Log::error($response->body());

            return response()->json([
                'message' => $response->body()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Summary of index
     * @return \Illuminate\Contracts\View\View
     */
    public function index(): View
    {
        return view('pages.training.index', [
            'title' => '',
        ]);
    }

    /**
     * Summary of show
     * @param int $id
     * @return \Illuminate\Contracts\View\View
     */
    public function show($id): View
    {
        $response = Http::acceptJson()
            ->withUrlParameters([
                'endpoint' => config('services.pintar.endpoint') . '/public/pelatihan',
                'id' => $id,
            ])
            ->get('{+endpoint}/{id}');

        if ($response->successful()) {

            return view('pages.training.show', [
                'title' => '',
                'data' => $response->object()->data,
            ]);
        } else {

            return abort(Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * Summary of register
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register($id): RedirectResponse
    {
        $user = User::query()
            ->has('oauthToken')
            ->find(auth()->id());

        if (!$user) {
            $text = '<p style="text-align: left;">';
            $text .= 'Akun Anda belum terdaftar di SSO Pusaka. ';
            $text .= 'Jika akun Pusaka Anda belum dihubungkan ke SSO Pusaka. ';
            $text .= 'Silahkan ikuti langkah berikut: <br><br>';
            $text .= '</p>';
            $text .= '<ul style="list-style-position: inside; list-style-type: decimal; text-align: left;">';
            $text .= '<li style="margin-bottom: 10px;">Masuk ke profil Pusaka</li>';
            $text .= '<li style="margin-bottom: 10px;">Klik tombol <b>Hubungkan dengan SSO Pusaka</b></li>';
            $text .= '<li style="margin-bottom: 10px;">Buat akun dan masuk ke SSO Pusaka</li>';
            $text .= '<li style="margin-bottom: 10px;">Hubungkan akun SSO Anda ke aplikasi PUSAKA - KEMENAG SUPER APPS</li>';
            $text .= '<li style="margin-bottom: 10px;">Masuk kembali ke Pusaka dan akses <b>Menu Pelatihan</b></li>';
            $text .= '</ul>';

            $title = '<span class="text-danger">';
            $title .= '<i class="fas fa-circle-exclamation" style="padding-right: 10px"></i>Gagal Daftar';
            $title .= '</span>';

            alert($title, $text)->toHtml()->autoClose(0)->showConfirmButton('Oke');

            return back();
        }

        $response = Http::acceptJson()
            ->withBasicAuth(config('services.pintar.username'), config('services.pintar.password'))
            ->post(config('services.pintar.endpoint') . '/pusaka/pelatihan?pelatihan_id=' . $id . '&uuid=' . $user->oauthToken->uuid);

        if ($response->successful()) {
            alert()->success(
                'Sukses Daftar',
                $response->object()->message
            )->autoClose(0);

            return back();
        } elseif ($response->failed()) {
            alert()->warning(
                'Gagal Daftar',
                $response->object()->message
            )->autoClose(0);

            return back();
        } else {

            return abort(Response::HTTP_NOT_FOUND);
        }
    }
}
