<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRekapBantuanRequest;
use App\Http\Requests\UpdateRekapBantuanRequest;
use App\Models\RekapBantuan;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class RekapBantuanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = RekapBantuan::query()
            ->select([
                'bantuan_id',
                'agama_id',
                'satker_id',
                'provinsi_id',
                'kabupaten_id',
                'id_lembaga',
                'nama_lembaga',
                'tlp_lembaga',
                'email',
                'alamat',
                'jumlah',
                'tahun_anggaran',
                'thumbnail',
                'status_publish',
                'created_at',
                'updated_at',
            ])
            ->has('bantuan')
            ->with('bantuan:id,nama_bantuan')
            ->with('agama:id,nama_agama')
            ->with('satker:id,nama_satker')
            ->with('provinsi:id,nama_provinsi')
            ->with('kabupaten:id,nama_kabupaten')
            ->where('satker_id', auth()->user()->satker_id)
            ->when($request->integer('bantuan_id'), function ($q) use ($request) {
                return $q->where('bantuan_id', $request->integer('bantuan_id'));
            })
            ->when($request->string('search'), function ($q) {
                return $q->where(function ($q) {
                    return $q
                        ->whereRaw('LOWER(id_lembaga) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereRaw('LOWER(nama_lembaga) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereRaw('LOWER(tlp_lembaga) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereRaw('LOWER(email) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereRaw('LOWER(alamat) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereRaw('LOWER(tahun_anggaran) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereHas('bantuan', function ($q) {
                            return $q->whereRaw('LOWER(nama_bantuan) like ?', '%' . Str::lower(request('search')) . '%');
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
    public function store(StoreRekapBantuanRequest $request)
    {
        DB::beginTransaction();

        try {

            $data = RekapBantuan::create($request->validated());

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

            $data = RekapBantuan::query()
                ->select([
                    'id',
                    'bantuan_id',
                    'agama_id',
                    'satker_id',
                    'provinsi_id',
                    'kabupaten_id',
                    'id_lembaga',
                    'nama_lembaga',
                    'tlp_lembaga',
                    'email',
                    'alamat',
                    'jumlah',
                    'tahun_anggaran',
                    'thumbnail',
                    'status_publish',
                    'created_at',
                    'updated_at',
                ])
                ->has('bantuan')
                ->with('bantuan:id,nama_bantuan')
                ->with('agama:id,nama_agama')
                ->with('satker:id,nama_satker')
                ->with('provinsi:id,nama_provinsi')
                ->with('kabupaten:id,nama_kabupaten')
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
    public function update(UpdateRekapBantuanRequest $request, $id)
    {
        try {
            $idDecrypt = Crypt::decryptString($id);

            DB::beginTransaction();

            try {
                RekapBantuan::query()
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

                RekapBantuan::query()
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

                RekapBantuan::query()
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

                RekapBantuan::query()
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
