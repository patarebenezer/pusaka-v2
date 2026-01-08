<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\JenisTempatIbadahRequest;
use App\Models\JenisTempatIbadah;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class JenisTempatIbadahController extends Controller
{
    /**
     * Summary of index
     * @return \Illuminate\Contracts\View\View
     */
    public function index(): View
    {
        return view('admin.master.jenis_tempat_ibadah.index');
    }

    /**
     * Summary of create
     * @return \Illuminate\Contracts\View\View
     */
    public function create(): View
    {
        return view('admin.master.jenis_tempat_ibadah.create');
    }

    /**
     * Summary of store
     * @param \App\Http\Requests\JenisTempatIbadahRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(JenisTempatIbadahRequest $request): RedirectResponse
    {
        DB::beginTransaction();

        try {

            JenisTempatIbadah::create($request->validated());

            DB::commit();

            return redirect()
                ->route('admin.master.jenis_tempat_ibadah.index')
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
        $data = JenisTempatIbadah::findOrFail($id);

        return view('admin.master.jenis_tempat_ibadah.edit', [
            'data' => $data
        ]);
    }

    /**
     * Summary of update
     * @param \App\Http\Requests\JenisTempatIbadahRequest $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(JenisTempatIbadahRequest $request, $id): RedirectResponse
    {
        DB::beginTransaction();

        try {

            JenisTempatIbadah::query()
                ->findOrFail($id)
                ->update($request->validated());

            DB::commit();

            return redirect()
                ->route('admin.master.jenis_tempat_ibadah.index')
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

            JenisTempatIbadah::query()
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
