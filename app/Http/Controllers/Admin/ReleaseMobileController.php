<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\AgamaRequest;
use App\Models\KelolaMenu;
use App\Models\ReleaseMobile;
use DB;

class ReleaseMobileController extends Controller
{
    public function __construct(){}

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $kelolaMenu = KelolaMenu::get();
        $data = ReleaseMobile::where('id',1)->first();
        return view('admin.master.release_mobile.index',compact('kelolaMenu','data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {

            ReleaseMobile::whereId($id)->update([
                'build_release_android' => $request->build_release_android,
                'build_release_ios' => $request->build_release_ios
            ]);
            DB::commit();
            return redirect()->route('admin.master.release_mobile.index')->withSuccess('Data berhasil diubah!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->withError('Data gagal diubah!');;
        }
    }
}
