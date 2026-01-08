<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePelatihanRequest;
use App\Http\Requests\UpdatePelatihanRequest;
use App\Models\Pelatihan;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PelatihanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = Pelatihan::query()
            ->select([
                'penyelenggara',
                'nama_pelatihan',
                'jenis',
                'target',
                'tanggal_mulai_daftar',
                'tanggal_akhir_daftar',
                'tanggal_mulai_pelaksanaan',
                'tanggal_akhir_pelaksanaan',
                'kuota',
                'deskripsi',
                'tempat',
                'file_url',
                'registration_url',
                'thumbnail',
                'is_publish',
                'created_at',
                'updated_at',
            ])
            ->when($request->string('search'), function ($q) {
                return $q->where(function ($q) {
                    return $q->whereRaw('LOWER(penyelenggara) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereRaw('LOWER(nama_pelatihan) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereRaw('LOWER(jenis) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereRaw('LOWER(tempat) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereRaw('LOWER(deskripsi) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereRaw('LOWER(target) like ?', '%' . Str::lower(request('search')) . '%');
                });
            })
            ->simplePaginate($request->integer('limit'));

        return response()->json([
            'status' => true,
            'data' => $data,
        ], Response::HTTP_OK);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StorePelatihanRequest $request)
    {
        DB::beginTransaction();

        try {

            $data = Pelatihan::create($request->validated());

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
     * @param  \App\Models\Pelatihan  $pelatihan
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            $idDecrypt = Crypt::decryptString($id);

            $data = Pelatihan::query()
                ->select([
                    'id',
                    'penyelenggara',
                    'nama_pelatihan',
                    'jenis',
                    'target',
                    'tanggal_mulai_daftar',
                    'tanggal_akhir_daftar',
                    'tanggal_mulai_pelaksanaan',
                    'tanggal_akhir_pelaksanaan',
                    'kuota',
                    'deskripsi',
                    'tempat',
                    'file_url',
                    'registration_url',
                    'thumbnail',
                    'is_publish',
                    'created_at',
                    'updated_at',
                ])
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
     * @param  \App\Models\Pelatihan  $pelatihan
     * @return \Illuminate\Http\Response
     */
    public function update(UpdatePelatihanRequest $request, $id)
    {
        try {
            $idDecrypt = Crypt::decryptString($id);

            DB::beginTransaction();

            try {

                Pelatihan::query()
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
                    'message' => $e->getMessage()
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
     * @param  \App\Models\Pelatihan  $pelatihan
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $idDecrypt = Crypt::decryptString($id);

            DB::beginTransaction();

            try {

                Pelatihan::query()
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
                Pelatihan::query()
                    ->findOrFail($idDecrypt)
                    ->update(['is_publish' => true]);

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
                Pelatihan::query()
                    ->findOrFail($idDecrypt)
                    ->update(['is_publish' => false]);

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
