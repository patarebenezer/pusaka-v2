<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\JenisTokohAgamaRequest;
use App\Models\JenisTokohAgama;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class JenisTokohAgamaController extends Controller
{
    /**
     * Summary of index
     * @return \Illuminate\Contracts\View\View
     */
    public function index(): View
    {
        return view('admin.master.jenis_tokoh_agama.index');
    }

    /**
     * Summary of create
     * @return \Illuminate\Contracts\View\View
     */
    public function create(): View
    {
        return view('admin.master.jenis_tokoh_agama.create');
    }

    /**
     * Summary of store
     * @param \App\Http\Requests\JenisTokohAgamaRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(JenisTokohAgamaRequest $request): RedirectResponse
    {
        DB::beginTransaction();

        try {

            JenisTokohAgama::create($request->validated());

            DB::commit();

            return redirect()
                ->route('admin.master.jenis_tokoh_agama.index')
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
     * Summary of edit
     * @param int $id
     * @return \Illuminate\Contracts\View\View
     */
    public function edit($id): View
    {
        $data = JenisTokohAgama::findOrFail($id);

        return view('admin.master.jenis_tokoh_agama.edit', [
            'data' => $data
        ]);
    }

    /**
     * Summary of update
     * @param \App\Http\Requests\JenisTokohAgamaRequest $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(JenisTokohAgamaRequest $request, $id): RedirectResponse
    {
        DB::beginTransaction();

        try {

            JenisTokohAgama::query()
                ->findOrFail($id)
                ->update($request->validated());

            DB::commit();

            return redirect()
                ->route('admin.master.jenis_tokoh_agama.index')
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

            JenisTokohAgama::query()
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
