<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AgamaRequest;
use App\Models\Agama;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AgamaController extends Controller
{
    /**
     * Summary of index
     * @return \Illuminate\Contracts\View\View
     */
    public function index(): View
    {
        return view('admin.master.agama.index');
    }

    /**
     * Summary of create
     * @return \Illuminate\Contracts\View\View
     */
    public function create(): View
    {
        return view('admin.master.agama.create');
    }

    /**
     * Summary of store
     * @param \App\Http\Requests\AgamaRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(AgamaRequest $request): RedirectResponse
    {
        DB::beginTransaction();

        try {

            Agama::create($request->validated());

            DB::commit();

            return redirect()
                ->route('admin.master.agama.index')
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
     * @param mixed $id
     * @return \Illuminate\Contracts\View\View
     */
    public function edit($id): View
    {
        $data = Agama::findOrFail($id);

        return view('admin.master.agama.edit', [
            'data' => $data
        ]);
    }

    /**
     * Summary of update
     * @param \App\Http\Requests\AgamaRequest $request
     * @param mixed $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(AgamaRequest $request, $id): RedirectResponse
    {
        DB::beginTransaction();

        try {

            Agama::query()
                ->findOrFail($id)
                ->update($request->validated());

            DB::commit();

            return redirect()
                ->route('admin.master.agama.index')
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
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        DB::beginTransaction();

        try {

            Agama::query()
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
