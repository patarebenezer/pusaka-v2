<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKategoriLayananRequest;
use App\Http\Requests\UpdateKategoriLayananRequest;
use App\Models\KategoriLayanan;
use App\Models\KelolaMenu;
use App\Models\MenuPublikMobile;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class KategoriLayananController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $kategoriLayanans = KategoriLayanan::query()
            ->where('is_publish', true)
            ->get();

        return view('pages.kategori_layanan.index', [
            'kategoriLayanans' => $kategoriLayanans
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreKategoriLayananRequest $request)
    {
        DB::beginTransaction();

        try {

            KategoriLayanan::create($request->validated());

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => '<div class="alert alert-success" role="alert">Data berhasil ditambahkan</div>',
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error($e);

            return response()->json([
                'status' => false,
                'message' => '<div class="alert alert-danger" role="alert">Data gagal ditambahkan</div>',
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show($id)
    {
        $data = KategoriLayanan::findOrFail($id);

        $kelolaMenu = KelolaMenu::get();

        $menuPublikMobile = MenuPublikMobile::query()
            ->where('kategori_layanan_id', $id)
            ->where('status_publish', 1)
            ->whereNull('parent_id')
            ->orderBy('nomor_urutan', 'ASC')
            ->get();

        return view('pages.kategori_layanan.show', [
            'data' => $data,
            'kelolaMenu' => $kelolaMenu,
            'menuPublikMobile' => $menuPublikMobile,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\KategoriLayanan  $kategoriLayanan
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        try {

            $data = KategoriLayanan::findOrFail($id);

            $view = view('pages.kategori_layanan.edit_body')
                ->with([
                    'data' => $data,
                ])->render();

            return response()->json([
                'code' => Response::HTTP_OK,
                'status' => true,
                'data' => $view,
                'message' => '<div class="alert alert-success">Data berhasil diambil</div>'
            ]);
        } catch (ModelNotFoundException $e) {
            DB::rollback();
            Log::error($e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], Response::HTTP_NOT_FOUND);
        } catch (\Exception $e) {
            DB::rollback();
            Log::debug($e->getMessage());

            return response()->json([
                'code' => Response::HTTP_UNPROCESSABLE_ENTITY,
                'status' => false,
                'message' => 'Data gagal diambil'
            ]);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\KategoriLayanan  $kategoriLayanan
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateKategoriLayananRequest $request, $id)
    {
        DB::beginTransaction();

        try {

            KategoriLayanan::query()
                ->findOrFail($id)
                ->update($request->validated());

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => '<div class="alert alert-success" role="alert">Data berhasil diperbarui</div>',
            ], Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            DB::rollback();
            Log::error($e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], Response::HTTP_NOT_FOUND);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error($e);

            return response()->json([
                'status' => false,
                'message' => '<div class="alert alert-danger" role="alert">Data gagal diperbarui</div>',
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\KategoriLayanan  $kategoriLayanan
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::beginTransaction();

        try {

            KategoriLayanan::query()
                ->doesntHave('menuPublik')
                ->findOrFail($id)
                ->delete();

            DB::commit();

            return response()->json([
                'code' => Response::HTTP_OK,
                'status' => true,
                'message' => 'Data berhasil dihapus'
            ]);
        } catch (ModelNotFoundException $e) {
            DB::rollback();
            Log::error($e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], Response::HTTP_NOT_FOUND);
        } catch (\Exception $e) {
            DB::rollback();
            Log::debug($e->getMessage());

            return response()->json([
                'code' => Response::HTTP_UNPROCESSABLE_ENTITY,
                'status' => false,
                'message' => 'Data gagal dihapus'
            ]);
        }
    }

    public function sort(Request $request)
    {
        $sequence = 1;

        $seq = $request->sequence;

        foreach ($seq as $key) {
            DB::beginTransaction();

            try {
                $id = $key['id'];

                $link =  KategoriLayanan::query()
                    ->where('user_id', auth()->id())
                    ->find($id);

                $link->sequence = $sequence++;

                $link->save();

                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                Log::error($e);
            }
        }
    }
}
