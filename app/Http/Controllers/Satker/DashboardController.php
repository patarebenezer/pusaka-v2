<?php

namespace App\Http\Controllers\Satker;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use DB;
use Illuminate\Support\Facades\Validator;

class DashboardController extends Controller
{
    /**
     * Get dashboard view / contents.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('satker.dashboard');
    }


    /**
     * Change Password
     *
     * @return \Illuminate\View\View
    */
    public function ganti_password()
    {
        return view('satker.ganti_password');
    }


     /**
     * Action Change Password
     *
     * @param  Request $request
     * @return \Illuminate\Http\Response
     */
    public function action_ganti_password(Request $request)
    {

        DB::beginTransaction();
        try {

            $validator = Validator::make($request->all(), [
                'old_password' => [
                    'required', function ($attribute, $value, $fail) {
                        if(!Hash::check($value, Auth::user()->password)) {
                            $fail('Password lama tidak sama , harap masukkan password yang sesuai.');
                        }
                    },
                ],
                'new_password' => 'min:6',
                'confirm_new_password' => 'required_with:new_password|same:new_password|min:6'
            ]);


            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } 
            
            $user = Auth::user();

            $user->password = Hash::make($request->new_password);
            $user->save();

            DB::commit();
            return redirect('satker/ganti_password')->withSuccess('Berhasil ubah kata sandi!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->withError('Data gagal ditambah!');
        }
    }

}
