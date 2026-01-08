<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\JenisOrmasRequest;
use App\Models\JenisOrmas;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class JenisOrmasController extends Controller
{
    /**
     * Summary of index
     * @return \Illuminate\Contracts\View\View
     */
    public function index(): View
    {
        return view('admin.master.jenis_ormas.index');
    }

    /**
     * Summary of create
     * @return \Illuminate\Contracts\View\View
     */
    public function create(): View
    {
        return view('admin.master.jenis_ormas.create');
    }

    /**
     * Summary of store
     * @param \App\Http\Requests\JenisOrmasRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(JenisOrmasRequest $request): RedirectResponse
    {
        DB::beginTransaction();

        try {

            JenisOrmas::create($request->validated());

            DB::commit();

            return redirect()
                ->route('admin.master.jenis_ormas.index')
                ->withSuccess('Data berhasil ditambah!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e);

            return redirect()
                ->back()
                ->withErrors('Data gagal ditambah!');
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
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = JenisOrmas::findOrFail($id);

        return view('admin.master.jenis_ormas.edit', [
            'data' => $data
        ]);
    }

    /**
     * Summary of update
     * @param \App\Http\Requests\JenisOrmasRequest $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(JenisOrmasRequest $request, $id): RedirectResponse
    {
        DB::beginTransaction();

        try {

            JenisOrmas::query()
                ->findOrFail($id)
                ->update($request->validated());

            DB::commit();

            return redirect()
                ->route('admin.master.jenis_ormas.index')
                ->withSuccess('Data berhasil diubah!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e);

            return redirect()
                ->back()
                ->withErrors('Data gagal diubah!');
        }
    }

    /**
     * Summary of destroy
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        DB::beginTransaction();

        try {

            JenisOrmas::query()
                ->findOrFail($id)
                ->delete();

            DB::commit();

            return $this->ok(null, 'Data berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e);

            return $this->oops('Data gagal dihapus');
        }
    }
}
