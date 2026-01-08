<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRekapBeasiswaRequest;
use App\Http\Requests\UpdateRekapBeasiswaRequest;
use App\Models\RekapBeasiswa;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class RekapBeasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = RekapBeasiswa::query()
            ->select([
                'beasiswa_id',
                'provinsi_id',
                'kabupaten_id',
                'satker_id',
                'agama_id',
                'nik',
                'nama',
                'jenis_kelamin',
                'asal_sekolah',
                'no_telp',
                'alamat',
                'jumlah',
                'tahun',
                'status_publish',
            ])
            ->has('beasiswa')
            ->with('beasiswa:id,nama_beasiswa')
            ->with('provinsi:id,nama_provinsi')
            ->with('kabupaten:id,nama_kabupaten')
            ->with('satker:id,nama_satker')
            ->with('agama:id,nama_agama')
            ->where('satker_id', auth()->user()->satker_id)
            ->when($request->integer('beasiswa_id'), function ($q) use ($request) {
                return $q->where('beasiswa_id', $request->integer('beasiswa_id'));
            })
            ->when($request->string('search'), function ($q) {
                return $q->where(function ($q) {
                    return $q
                        ->whereRaw('LOWER(nik) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereRaw('LOWER(nama) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereRaw('LOWER(jenis_kelamin) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereRaw('LOWER(asal_sekolah) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereRaw('LOWER(no_telp) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereRaw('LOWER(alamat) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereRaw('LOWER(tahun) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereHas('beasiswa', function ($q) {
                            return $q->whereRaw('LOWER(nama_beasiswa) like ?', '%' . Str::lower(request('search')) . '%');
                        })
                        ->orWhereHas('agama', function ($q) {
                            return $q->whereRaw('LOWER(nama_agama) like ?', '%' . Str::lower(request('search')) . '%');
                        })
                        ->orWhereHas('satker', function ($q) {
                            return $q->whereRaw('LOWER(nama_satker) like ?', '%' . Str::lower(request('search')) . '%');
                        })
                        ->orWhereHas('provinsi', function ($q) {
                            return $q->whereRaw('LOWER(nama_provinsi) like ?', '%' . Str::lower(request('search')) . '%');
                        })
                        ->orWhereHas('kabupaten', function ($q) {
                            return $q->whereRaw('LOWER(nama_kabupaten) like ?', '%' . Str::lower(request('search')) . '%');
                        });
                });
            })
            ->latest('updated_at')
            ->simplePaginate($request->integer('limit'));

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
    public function store(StoreRekapBeasiswaRequest $request)
    {
        DB::beginTransaction();

        try {

            $data = RekapBeasiswa::create($request->validated());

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
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            $idDecrypt = Crypt::decryptString($id);

            $data = RekapBeasiswa::query()
                ->select([
                    'id',
                    'beasiswa_id',
                    'provinsi_id',
                    'kabupaten_id',
                    'satker_id',
                    'agama_id',
                    'nik',
                    'nama',
                    'jenis_kelamin',
                    'asal_sekolah',
                    'no_telp',
                    'alamat',
                    'jumlah',
                    'tahun',
                    'status_publish',
                ])
                ->has('beasiswa')
                ->with('beasiswa:id,nama_beasiswa')
                ->with('provinsi:id,nama_provinsi')
                ->with('kabupaten:id,nama_kabupaten')
                ->with('satker:id,nama_satker')
                ->with('agama:id,nama_agama')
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
            Log::error($e->getMessage());

            return response()->json([
                'status' => false,
                'message' => __('The given data was invalid.')
            ], Response::HTTP_NOT_ACCEPTABLE);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRekapBeasiswaRequest $request, $id)
    {
        try {
            $idDecrypt = Crypt::decryptString($id);

            DB::beginTransaction();

            try {

                RekapBeasiswa::query()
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
            Log::error($e->getMessage());

            return response()->json([
                'status' => false,
                'message' => __('The given data was invalid.')
            ], Response::HTTP_NOT_ACCEPTABLE);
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
        try {
            $idDecrypt = Crypt::decryptString($id);

            DB::beginTransaction();

            try {

                RekapBeasiswa::query()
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
            Log::error($e->getMessage());

            return response()->json([
                'status' => false,
                'message' => __('The given data was invalid.')
            ], Response::HTTP_NOT_ACCEPTABLE);
        }
    }

    public function published($id)
    {
        try {
            $idDecrypt = Crypt::decryptString($id);

            DB::beginTransaction();

            try {

                RekapBeasiswa::query()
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
                    'message' => $e->getMessage(),
                ], Response::HTTP_INTERNAL_SERVER_ERROR);
            }
        } catch (DecryptException $e) {
            Log::error($e->getMessage());

            return response()->json([
                'status' => false,
                'message' => __('The given data was invalid.')
            ], Response::HTTP_NOT_ACCEPTABLE);
        }
    }

    public function unpublished($id)
    {
        try {
            $idDecrypt = Crypt::decryptString($id);

            DB::beginTransaction();

            try {

                RekapBeasiswa::query()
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
            Log::error($e->getMessage());

            return response()->json([
                'status' => false,
                'message' => __('The given data was invalid.')
            ], Response::HTTP_NOT_ACCEPTABLE);
        }
    }
}
