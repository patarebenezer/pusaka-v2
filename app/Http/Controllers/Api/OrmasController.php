<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrmasRequest;
use App\Http\Requests\UpdateOrmasRequest;
use App\Models\Ormas;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class OrmasController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = Ormas::query()
            ->with('jenis_ormas:id,jenis_ormas')
            ->with('agama:id,nama_agama')
            ->with('user:id,akun')
            ->with('satker:id,nama_satker')
            ->with('provinsi:id,nama_provinsi')
            ->with('kabupaten:id,nama_kabupaten')
            ->where('satker_id', auth()->user()->satker_id)
            ->when($request->string('search'), function ($q) {
                return $q->where(function ($q) {

                    return $q->whereRaw('LOWER(nama_ormas) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereRaw('LOWER(kode_pos) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereRaw('LOWER(telepon) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereRaw('LOWER(fax) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereRaw('LOWER(email) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereRaw('LOWER(alamat) like ?', '%' . Str::lower(request('search')) . '%')
                        ->orWhereHas('jenis_ormas', function ($q) {

                            return $q->whereRaw('LOWER(jenis_ormas) like ?', '%' . Str::lower(request('search')) . '%');
                        })
                        ->orWhereHas('agama', function ($q) {

                            return $q->whereRaw('LOWER(nama_agama) like ?', '%' . Str::lower(request('search')) . '%');
                        })
                        ->orWhereHas('provinsi', function ($q) {

                            return $q->whereRaw('LOWER(nama_provinsi) like ?', '%' . Str::lower(request('search')) . '%');
                        })
                        ->orWhereHas('kabupaten', function ($q) {

                            return $q->whereRaw('LOWER(nama_kabupaten) like ?', '%' . Str::lower(request('search')) . '%');
                        });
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
    public function store(StoreOrmasRequest $request)
    {
        DB::beginTransaction();

        try {
            $data = Ormas::create($request->validated());

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Data berhasil disimpan',
                'data' => Crypt::encryptString($data->id)
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error($e);

            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ]);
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

            $data = Ormas::query()
                ->with('jenis_ormas:id,jenis_ormas')
                ->with('agama:id,nama_agama')
                ->with('user:id,akun')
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
    public function update(UpdateOrmasRequest $request, $id)
    {
        try {
            $idDecrypt = Crypt::decryptString($id);

            DB::beginTransaction();

            try {

                Ormas::query()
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

                Ormas::query()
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
}
