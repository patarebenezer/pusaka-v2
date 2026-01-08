<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBeasiswaRequest;
use App\Http\Requests\UpdateBeasiswaRequest;
use App\Models\Beasiswa;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class BeasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = Beasiswa::query()
            ->select([
                'satker_id',
                'agama_id',
                'penyelenggara',
                'nama_beasiswa',
                'jenis_beasiswa',
                'tahun',
                'target_penerima_beasiswa',
                'tanggal_pembukaan',
                'tanggal_penutupan',
                'kuota_penerima',
                'deskripsi',
                'file_url',
                'registration_url',
                'thumbnail',
                'status_publish',
                'created_at',
                'updated_at',
            ])
            ->with('agama:id,nama_agama')
            ->with('satker:id,nama_satker')
            ->where('satker_id', auth()->user()->satker_id)
            ->when($request->string('search'), function ($q) {
                return $q->where(function ($q) {

                    return $q->whereRaw('LOWER(penyelenggara) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereRaw('LOWER(nama_beasiswa) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereRaw('LOWER(target_penerima_beasiswa) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereRaw('LOWER(jenis_beasiswa) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereRaw('LOWER(tahun) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereRaw('LOWER(deskripsi) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereHas('agama', function ($q) {

                            return $q->whereRaw('LOWER(nama_agama) like ?', '%' . Str::lower(request('search')) . '%');
                        });
                });
            })
            ->latest('updated_at')
            ->paginate($request->integer('limit'));

        return response()->json([
            'status' => true,
            'data' => $data
        ], Response::HTTP_OK);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreBeasiswaRequest $request)
    {
        DB::beginTransaction();

        try {

            $data = Beasiswa::create($request->validated());

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Data berhasil disimpan',
                'data' => [
                    'id' => Crypt::encryptString($data->id)
                ]
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error($e->getMessage());

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Beasiswa  $beasiswa
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            $idDecrypt = Crypt::decryptString($id);

            $data = Beasiswa::query()
                ->select([
                    'id',
                    'satker_id',
                    'agama_id',
                    'penyelenggara',
                    'nama_beasiswa',
                    'jenis_beasiswa',
                    'tahun',
                    'target_penerima_beasiswa',
                    'tanggal_pembukaan',
                    'tanggal_penutupan',
                    'kuota_penerima',
                    'deskripsi',
                    'file_url',
                    'registration_url',
                    'thumbnail',
                    'status_publish',
                    'created_at',
                    'updated_at',
                ])
                ->with('agama:id,nama_agama')
                ->with('satker:id,nama_satker')
                ->where('satker_id', auth()->user()->satker_id)
                ->find($idDecrypt);

            if ($data) {

                return response()->json([
                    'status' => true,
                    'data' => $data
                ], Response::HTTP_FOUND);
            } else {

                return response()->json([
                    'status' => false,
                    'message' => 'Data tidak ditemukan'
                ], Response::HTTP_NOT_FOUND);
            }
        } catch (DecryptException $e) {
            Log::alert($e->getMessage());

            return response()->json([
                'status' => false,
                'message' => __('The given data was invalid.'),
            ], Response::HTTP_NOT_ACCEPTABLE);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Beasiswa  $beasiswa
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateBeasiswaRequest $request, $id)
    {
        try {
            $idDecrypt = Crypt::decryptString($id);

            DB::beginTransaction();

            try {

                Beasiswa::query()
                    ->where('satker_id', auth()->user()->satker_id)
                    ->findOrFail($idDecrypt)
                    ->update($request->validated());

                DB::commit();

                return response()->json([
                    'status' => true,
                    'message' => 'Data berhasil diperbarui'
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
                Log::error($e->getMessage());

                return response()->json([
                    'status' => false,
                    'message' => 'Data gagal diperbarui'
                ], Response::HTTP_INTERNAL_SERVER_ERROR);
            }
        } catch (DecryptException $e) {
            Log::alert($e->getMessage());

            return response()->json([
                'status' => false,
                'message' => __('The given data was invalid.'),
            ], Response::HTTP_NOT_ACCEPTABLE);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Beasiswa  $beasiswa
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $idDecrypt = Crypt::decryptString($id);

            DB::beginTransaction();

            try {

                Beasiswa::query()
                    ->doesntHave('rekapBeasiswas')
                    ->where('satker_id', auth()->user()->satker_id)
                    ->findOrFail($idDecrypt)
                    ->delete();

                DB::commit();

                return response()->json([
                    'status' => true,
                    'message' => 'Data berhasil dihapus'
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
                Log::error($e->getMessage());

                return response()->json([
                    'status' => false,
                    'message' => 'Data gagal dihapus'
                ], Response::HTTP_INTERNAL_SERVER_ERROR);
            }
        } catch (DecryptException $e) {
            Log::alert($e->getMessage());

            return response()->json([
                'status' => false,
                'message' => __('The given data was invalid.'),
            ], Response::HTTP_NOT_ACCEPTABLE);
        }
    }

    public function published($id)
    {
        try {
            $idDecrypt = Crypt::decryptString($id);

            DB::beginTransaction();

            try {
                Beasiswa::query()
                    ->where('satker_id', auth()->user()->satker_id)
                    ->findOrFail($idDecrypt)
                    ->update(['status_publish' => true]);

                DB::commit();

                return response()->json([
                    'status' => true,
                    'message' => 'Data berhasil dipublikasikan',
                ], Response::HTTP_OK);
            } catch (ModelNotFoundException $e) {
                DB::rollback();
                Log::error($e->getMessage());

                return response()->json([
                    'status' => false,
                    'message' => 'Data tidak ditemukan'
                ], Response::HTTP_NOT_FOUND);
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error($e->getMessage());

                return response()->json([
                    'status' => false,
                    'message' => 'Data gagal dipublikasikan',
                ], Response::HTTP_INTERNAL_SERVER_ERROR);
            }
        } catch (DecryptException $e) {
            Log::alert($e->getMessage());

            return response()->json([
                'status' => false,
                'message' => __('The given data was invalid.'),
            ], Response::HTTP_NOT_ACCEPTABLE);
        }
    }

    public function unpublished($id)
    {
        try {
            $idDecrypt = Crypt::decryptString($id);

            DB::beginTransaction();

            try {
                Beasiswa::query()
                    ->where('satker_id', auth()->user()->satker_id)
                    ->findOrFail($idDecrypt)
                    ->update(['status_publish' => false]);

                DB::commit();

                return response()->json([
                    'status' => true,
                    'message' => 'Data berhasil dibatalkan publikasi',
                ], Response::HTTP_OK);
            } catch (ModelNotFoundException $e) {
                DB::rollback();
                Log::error($e->getMessage());

                return response()->json([
                    'status' => false,
                    'message' => 'Data tidak ditemukan'
                ], Response::HTTP_NOT_FOUND);
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error($e->getMessage());

                return response()->json([
                    'status' => false,
                    'message' => 'Data gagal dibatalkan publikasi',
                ], Response::HTTP_INTERNAL_SERVER_ERROR);
            }
        } catch (DecryptException $e) {
            Log::alert($e->getMessage());

            return response()->json([
                'status' => false,
                'message' => __('The given data was invalid.'),
            ], Response::HTTP_NOT_ACCEPTABLE);
        }
    }
}
