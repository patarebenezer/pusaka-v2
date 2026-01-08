<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Direktorat;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }
    /**
     * update profile password
     *
     * @param Request $request
     * @param String $id
     * @return mixed
     */
    public function updateProfile(Request $request,$id)
    {
        $user = auth()->user();
        $hashedPassword = $user->password;

       
 
        $this->validate($request, [
            'password' => 'required',
            'new_password' => 'required',
        ]);
        if ($request->hasFile('photo')) {
                
        }else{  
            if (!Hash::check($request->password, $hashedPassword)) {
                return Redirect::back()->withErrors('Password lama tidak cocok');
            } 
            if (Hash::check($request->new_password, $hashedPassword)) {
                return Redirect::back()->withErrors('Password baru tidak boleh sama dengan password lama');
            }   
            $user = User::find($id)->update([
                'password' => Hash::make($request->new_password)
            ]); 
            return redirect()->back()->withSuccess('Berhasil Ubah Profile!');
        }

        
        
        // event(new Registered($user));
        // Auth::login($user);
        
        // return redirect()->back();
    }
    /**
     * update photo profile
     *
     * @param Request $request
     * @return mixed
     */
    public function updateProfilePhoto(Request $request)
    {

        DB::beginTransaction();
        try {

            if ($request->file('photo')) {
                $path_old = Direktorat::where('id',auth()->user()->direktorat_id)->first()->images;
                if ($path_old != null)  {
                    if (Storage::disk('public')->exists($path_old)) {
                        Storage::disk('public')->delete($path_old);
                            $file_path =  uploadFile('photo_profile', $request->file('photo'), 'photo_profile');
                            Direktorat::where('id',auth()->user()->direktorat_id)->update([
                                'images' => $file_path
                            ]);
                    }
                }else{
                    $file_path =  uploadFile('photo_profile', $request->file('photo'), 'photo_profile');
                    Direktorat::where('id',auth()->user()->direktorat_id)->update([
                        'images' => $file_path
                    ]);
                }
                
                $res['title'] = 'Simpan Foto Profile Berhasil!'; 
                $res['text'] = 'Simpan foto profile telah berhasil dilakukan, klik Lanjutkan untuk kembali ke halaman sebelumnya'; 
                $res['success'] = 'success'; 
            }else{
                $res['title'] = 'Simpan Foto Profile Gagal!';
                $res['text'] = 'Terjadi Kesalahan dalam Simpan foto profile'; 
                $res['success'] = 'error'; 
            }
            
            DB::commit();
           return response()->json($res);
        } catch (\Exception $e) {
            DB::rollBack();
            $res['title'] = 'Simpan Foto Profile Gagal!';
            $res['text'] = 'Terjadi Kesalahan dalam Simpan foto profile'; 
            $res['success'] = 'error'; 
           return response()->json($res);

            // return redirect()->back()->withInput()->withSuccess('Data gagal ditambah!');
        }
    }

    /**
     * Delete photo by id
     *
     * @param Request $request
     * @return mixed
     */
    public function deleteProfilePhoto(Request $request)
    {
        DB::beginTransaction();
        try {
            $path_old = Direktorat::where('id',auth()->user()->direktorat_id)->first()->images;
            if (Storage::disk('public')->exists($path_old)) {
                Storage::disk('public')->delete($path_old);
                    Direktorat::where('id',auth()->user()->direktorat_id)->update([
                        'images' => null
                    ]);
                    $res['title'] = 'Menghapus Foto Profile Sukses !'; 
                    $res['text'] = 'Menghapus foto profile telah sukses dilakukan, klik Lanjutkan untuk kembali ke halaman sebelumnya'; 
                    $res['success'] = 'success'; 
            }else{
                   $res['title'] = 'Simpan Foto Profile Gagal!'; 
                    $res['text'] = 'Simpan foto profile Gagal!'; 
                    $res['success'] = 'error'; 
            }

            
                
           
            
            DB::commit();
           return response()->json($res);
        } catch (\Exception $e) {
            DB::rollBack();
                   $res['title'] = 'Simpan Foto Profile Gagal!'; 
                    $res['text'] = 'Simpan foto profile Gagal!'; 
                    $res['success'] = 'error'; 
           return response()->json($res);

            // return redirect()->back()->withInput()->withSuccess('Data gagal ditambah!');
        }
        # code...
    }
}
