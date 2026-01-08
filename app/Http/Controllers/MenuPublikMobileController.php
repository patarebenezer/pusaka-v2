<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMenuPublikMobileRequest;
use App\Http\Requests\UpdateMenuPublikMobileRequest;
use App\Models\KategoriLayanan;
use App\Models\MenuPublikMobile;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MenuPublikMobileController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($kategoriLayananId)
    {
        $data = KategoriLayanan::findOrFail($kategoriLayananId);

        return view('pages.menu_publik_mobile.create', [
            'data' => $data
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreMenuPublikMobileRequest $request)
    {
        try {
            DB::beginTransaction();

            MenuPublikMobile::create($request->validated());

            DB::commit();

            return to_route('admin.kategori-layanan.show', ['kategori_layanan' => $request->kategori_layanan_id])
                ->with('success', 'Data berhasil disimpan');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e);

            return back()->with('error', 'Data gagal disimpan');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = MenuPublikMobile::findOrFail($id);

        return view('pages.menu_publik_mobile.edit', [
            'data' => $data
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateMenuPublikMobileRequest $request, $id)
    {
        try {
            DB::beginTransaction();

            $data = MenuPublikMobile::query()
                ->findOrFail($id);
            $data->update($request->validated());

            DB::commit();

            return to_route('admin.kategori-layanan.show', ['kategori_layanan' => $data->kategori_layanan_id])
                ->with('success', 'Data berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e);

            return back()->with('error', 'Data gagal diperbarui');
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
        DB::beginTransaction();

        try {

            $data = MenuPublikMobile::findOrFail($id);
            if ($data->icon) {
                removeFile($data->icon);
            }
            $data->delete();

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Data berhasil dihapus',
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e);

            return response()->json([
                'status' => false,
                'message' => 'Data gagal dihapus',
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Sorting Sequence
     *
     * @param Request $request
     * @return void
     */
    public function sort(Request $request)
    {
        $nomor_urutan = 1;

        $seq = $request->sequence;

        foreach ($seq as $key) {
            DB::beginTransaction();

            try {
                $id = $key['id'];

                $link = MenuPublikMobile::find($id);
                $link->nomor_urutan = $nomor_urutan++;

                $link->save();

                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
            }
        }
    }
}
